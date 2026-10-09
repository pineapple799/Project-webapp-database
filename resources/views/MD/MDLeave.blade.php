<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My leave</title>
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>
<body>
    @include('MD.nav')
    <main class="main">
        <div class="topbar">
            <div class="crumb">{{ auth()->user()->department->DepartmentName ?? 'Department' }} / My leave</div>
            <div class="user">{{ auth()->user()->Employee_Fname }} {{ auth()->user()->Employee_Lname }}</div>
        </div>

        <div class="page-title">
            <h2>Request leave</h2>
            <p>Your request will be reviewed by the manager in your department.</p>
        </div>

        @if (session('success')) <div class="alert">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="alert" style="background:#ffeded;color:#c54a4a">Please review the form and correct the errors.</div> @endif

        <form class="form-box form" method="POST" action="{{ route('MDLeaveStore') }}">
            @csrf
            <p class="section-title">Leave request details</p>
            <div class="form-grid">
                <div class="form-group">
                    <label for="type_Leave_idtype_Leave">Leave type</label>
                    <select id="type_Leave_idtype_Leave" name="type_Leave_idtype_Leave" required>
                        <option value="">Select a leave type</option>
                        @foreach ($leaveTypes as $leaveType)
                            <option value="{{ $leaveType->idtype_Leave }}" @selected(old('type_Leave_idtype_Leave') === $leaveType->idtype_Leave)>{{ ['L04' => 'Maternity Leave', 'L05' => 'Ordination Leave'][$leaveType->idtype_Leave] ?? $leaveType->Type_Leave_Name }}</option>
                        @endforeach
                    </select>
                    @error('type_Leave_idtype_Leave') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="start_date">Start date</label>
                    <input id="start_date" type="date" name="start_date" min="{{ today()->toDateString() }}" value="{{ old('start_date') }}" required>
                    @error('start_date') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="end_date">End date</label>
                    <input id="end_date" type="date" name="end_date" min="{{ today()->toDateString() }}" value="{{ old('end_date') }}" required>
                    @error('end_date') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group full">
                    <label for="reason">Reason (500 characters)</label>
                    <textarea id="reason" name="reason" maxlength="500" required>{{ old('reason') }}</textarea>
                    @error('reason') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="form-actions"><button class="btn" type="submit">Submit leave request</button></div>
        </form>

        <div class="page-title"><h2>My leave history</h2><p>Only requests submitted from this account are shown.</p></div>
        <section class="table-box">
            <table>
                <thead><tr><th>Type</th><th>Leave dates</th><th>Reason</th><th>Status</th><th>Notes</th></tr></thead>
                <tbody>
                    @forelse ($leaveRequests as $leaveRequest)
                        <tr>
                            <td>{{ ['L04' => 'Maternity Leave', 'L05' => 'Ordination Leave'][$leaveRequest->typeLeave?->idtype_Leave] ?? $leaveRequest->typeLeave?->Type_Leave_Name ?? '—' }}</td>
                            <td>{{ $leaveRequest->start_date?->format('d/m/Y') }} – {{ $leaveRequest->end_date?->format('d/m/Y') }}</td>
                            <td>{{ $leaveRequest->reason ?? '—' }}</td>
                            <td><span class="status {{ $leaveRequest->Status === 'Approved' ? 'green' : ($leaveRequest->Status === 'Rejected' ? 'red' : 'yellow') }}">{{ $leaveRequest->Status }}</span></td>
                            <td>{{ $leaveRequest->reject_reason ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center">No leave requests yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
        <div class="pagination">{{ $leaveRequests->links() }}</div>
    </main>
</body>
</html>
