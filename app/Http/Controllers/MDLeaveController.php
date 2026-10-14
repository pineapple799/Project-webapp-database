<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveDocument;
use App\Models\TypeLeave;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MDLeaveController
{
    public function MDLeave()
    {
        $employeeId = Auth::user()->idEmployee;
        $leaveRequests = LeaveRequest::with(['typeLeave', 'documents'])
            ->where('idEmployee', $employeeId)
            ->orderByDesc('start_date')
            ->get();
        $leaveRequests->each(function (LeaveRequest $leaveRequest): void {
            $leaveRequest->dates_display = sprintf('%s – %s',Carbon::parse($leaveRequest->start_date)->format('d/m/Y'),Carbon::parse($leaveRequest->end_date)->format('d/m/Y')
            );
        });
        $leaveTypes = TypeLeave::orderBy('Type_Leave_Name')->get();
        return view('MD.MDLeave', compact('leaveRequests', 'leaveTypes'));
    }

    public function MDLeaveStore(Request $request)
    {
        $data = $request->validate([
            'type_Leave_idtype_Leave' => 'required|exists:type_Leave,idtype_Leave',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|mimes:pdf|max:20480',
        ]);
        $employeeId = Auth::user()->idEmployee;
        $file = $request->file('attachment');
        $path = $file?->store('leave-documents', 'local');
        try {
        $created = DB::transaction(function () use ($employeeId, $data, $file, $path): bool {
            Employee::where('idEmployee', $employeeId)->lockForUpdate()->firstOrFail();
            $overlappingRequest = LeaveRequest::where('idEmployee', $employeeId)->whereIn('Status', ['Pending', 'Approved'])->whereDate('start_date', '<=', $data['end_date'])->whereDate('end_date', '>=', $data['start_date'])->exists();
            if ($overlappingRequest) {
                return false;
            }
            $leaveRequest = LeaveRequest::create([
                'idEmployee' => $employeeId,
                'type_Leave_idtype_Leave' => $data['type_Leave_idtype_Leave'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'reason' => $data['reason'],
                'Status' => 'Pending',
            ]);
            if ($file && $path) {
                $leaveRequest->documents()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
            return true;
        });
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }
        if (! $created) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            return back()->withInput()->withErrors(['start_date' => 'These dates overlap with a pending or approved leave request.']);
        }
        return redirect()->route('MDLeave')->with('success', 'Leave request submitted successfully.');
    }

    public function MDLeaveApprovals()
    {
        $employee = Auth::user();
        $leaveRequests = LeaveRequest::with(['employee', 'typeLeave', 'documents'])
            ->where('Status', 'Pending')
            ->where('idEmployee', '!=', $employee->idEmployee)
            ->whereHas('employee', fn ($query) => $query->where(
                'Primary_Department_id',
                $employee->Primary_Department_id
            ))
            ->orderBy('start_date')
            ->get();
        $leaveRequests->each(function (LeaveRequest $leaveRequest): void {
            $leaveRequest->dates_display = sprintf('%s – %s',Carbon::parse($leaveRequest->start_date)->format('d/m/Y'),Carbon::parse($leaveRequest->end_date)->format('d/m/Y'));
        });
        return view('MD.MDLeaveApprovals', compact('leaveRequests'));
    }

    public function MDLeaveDocument(string $id, string $documentId)
    {
        $leaveRequest = $this->pendingDepartmentLeave($id);
        $document = LeaveDocument::where('idLeaveDocument', $documentId)
            ->where('LeaveRequest_idLeaveRequest', $leaveRequest->idLeaveRequest)
            ->firstOrFail();

        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->file_path), 404);

        return $disk->response(
            $document->file_path,
            basename($document->file_name),
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function myLeaveDocument(string $id, string $documentId)
    {
        $document = LeaveDocument::where('idLeaveDocument', $documentId)
            ->where('LeaveRequest_idLeaveRequest', $id)
            ->whereHas('leaveRequest', fn ($query) => $query->where('idEmployee', Auth::user()->idEmployee))
            ->firstOrFail();
        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->file_path), 404);

        return $disk->response($document->file_path, basename($document->file_name), [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function MDLeaveApprove(string $id)
    {
        DB::transaction(function () use ($id): void {
            $leaveRequest = $this->pendingDepartmentLeave($id, true);
            $leaveRequest->Status = 'Approved';
            $leaveRequest->hr_received_by = Auth::user()->idEmployee;
            $leaveRequest->hr_received_at = now();
            $leaveRequest->reject_reason = null;
            $leaveRequest->save();
        });
        return back()->with('success', 'Leave request approved successfully.');
    }

    public function MDLeaveReject(Request $request, string $id)
    {
        $data = $request->validate(['reject_reason' => 'required|string|max:500',]);
        DB::transaction(function () use ($id, $data): void {
            $leaveRequest = $this->pendingDepartmentLeave($id, true);
            $leaveRequest->Status = 'Rejected';
            $leaveRequest->hr_received_by = Auth::user()->idEmployee;
            $leaveRequest->hr_received_at = now();
            $leaveRequest->reject_reason = $data['reject_reason'];
            $leaveRequest->save();
        });
        return back()->with('success', 'Leave request rejected successfully.');
    }
    private function pendingDepartmentLeave(string $id, bool $lock = false): LeaveRequest
    {
        $employee = Auth::user();
        $query = LeaveRequest::where('idLeaveRequest', $id)
            ->where('Status', 'Pending')
            ->where('idEmployee', '!=', $employee->idEmployee)
            ->whereHas('employee', fn ($query) => $query->where(
                'Primary_Department_id',
                $employee->Primary_Department_id
            ));
        if ($lock) {
            $query->lockForUpdate();
        }
        return $query->firstOrFail();
    }
}
