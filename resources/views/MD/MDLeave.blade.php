<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Leave</title>
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">

</head>
<body>
    @include('MD.nav')
    <main class="main">
        {{-- Topbar --}}
        <div class="topbar">
            <div class="crumb">
                {{ auth()->user()->department->DepartmentName ?? 'Department' }}/ My Leave
            </div>
            <div class="user">
                {{ auth()->user()->Employee_Fname }}
                {{ auth()->user()->Employee_Lname }}
            </div>
        </div>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert leave-error">Please review the form and correct the errors.</div>
        @endif
        <div class="leave-layout">
            <section class="leave-card">
                <div class="leave-card-heading">
                    <div class="leave-icon">+</div>
                    <div>
                        <h2>My Leave</h2>
                        <p>Request leave and manage your leave history.</p>
                    </div>
                </div>
                <form class="form leave-form"
                    method="POST"
                    action="{{ route('MDLeaveStore') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <p class="section-title">Leave request details *</p>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="type_Leave_idtype_Leave">Leave Type</label>
                            <select id="type_Leave_idtype_Leave" name="type_Leave_idtype_Leave" required>
                                <option value="">Select a leave type</option>
                                @foreach ($leaveTypes as $leaveType)
                                    <option
                                        value="{{ $leaveType->idtype_Leave }}"
                                        @selected(old('type_Leave_idtype_Leave') == $leaveType->idtype_Leave)>
                                        {{ [
                                            'L04' => 'Maternity Leave',
                                            'L05' => 'Ordination Leave'
                                        ][$leaveType->idtype_Leave] ?? $leaveType->Type_Leave_Name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type_Leave_idtype_Leave')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="start_date">Start Date *</label>
                            <input id="start_date"
                                   type="date"
                                   name="start_date"
                                   min="{{ today()->toDateString() }}"
                                   value="{{ old('start_date') }}"
                                   required>
                            @error('start_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date *</label>
                            <input id="end_date"
                                   type="date"
                                   name="end_date"
                                   min="{{ today()->toDateString() }}"
                                   value="{{ old('end_date') }}"
                                   required>
                            @error('end_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label for="reason">Reason *</label>

                            <textarea id="reason"
                                      name="reason"
                                      maxlength="500"
                                      placeholder="Enter your reason for leave..."
                                      required>{{ old('reason') }}</textarea>
                            <span class="field-hint">
                                Maximum 500 characters
                            </span>
                            @error('reason')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group full">
                            <label for="attachment">Supporting Document (Optional)</label>
                            <div class="file-upload"><label for="attachment" class="upload-button">Choose File</label>
                                <input id="attachment" type="file" name="attachment"accept=".pdf">
                                <small>Accepted formats: PDF Maximum 20 MB.</small>
                            </div>
                                @error('attachment')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn" type="submit">Submit Leave Request</button>
                    </div>
                </form>
            </section>
            <section class="leave-history">
                <div class="history-heading">
                    <h2>My Leave History</h2>
                    <p>View the status of your submitted leave requests.</p>
                </div>
                <div class="table-box">
                    <table class="leave-table">
                        <thead>
                            <tr>
                                <th>Leave Type</th>
                                <th>Leave Dates</th>
                                <th>Reason</th>
                                <th>Document</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leaveRequests as $leaveRequest)
                                <tr>
                                    <td>
                                        {{ [
                                            'L04' => 'Maternity Leave',
                                            'L05' => 'Ordination Leave'
                                        ][$leaveRequest->typeLeave?->idtype_Leave]
                                        ?? $leaveRequest->typeLeave?->Type_Leave_Name
                                        ?? '—' }}
                                    </td>
                                    <td>{{ $leaveRequest->dates_display }}</td>
                                    <td>{{ $leaveRequest->reason ?? '—' }}</td>
                                    <td>
                                        @forelse ($leaveRequest->documents as $document)
                                            <a href="{{ route('leave.document', ['id' => $leaveRequest->idLeaveRequest, 'documentId' => $document->idLeaveDocument]) }}" target="_blank" rel="noopener">
                                                {{ $document->file_name }}
                                            </a>
                                        @empty
                                            —
                                        @endforelse
                                    </td>
                                    <td>
                                        <span class="Status {{
                                            $leaveRequest->Status === 'Approved'
                                                ? 'green'
                                                : ($leaveRequest->Status === 'Rejected'
                                                    ? 'red'
                                                    : 'yellow')
                                        }}">
                                            {{ $leaveRequest->Status }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $leaveRequest->reject_reason ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">
                                        No leave requests yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
