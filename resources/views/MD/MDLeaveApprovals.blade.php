<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave approvals</title>
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
    <style>
        .approval-actions {
            display: flex;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 8px;
        }

        .reject-panel {
            flex-basis: 100%;
            margin-top: 4px;
            padding: 14px;
            border: 1px solid #f0d7d7;
            border-radius: 10px;
            background: #fff8f8;
        }

        .reject-panel[hidden] {
            display: none;
        }

        .reject-panel__title {
            margin: 0 0 4px;
            color: #26364a;
            font-size: 13px;
            font-weight: 700;
        }

        .reject-panel__hint {
            margin: 0 0 10px;
            color: #718096;
            font-size: 12px;
        }

        .reject-panel textarea {
            box-sizing: border-box;
            width: 100%;
            min-height: 82px;
            padding: 10px 11px;
            border: 1px solid #dce2ea;
            border-radius: 7px;
            background: #fff;
            color: #26364a;
            resize: vertical;
        }

        .reject-panel__actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 10px;
        }

        .btn.reject-confirm {
            background: #c94c4c;
        }
    </style>
</head>
<body>
    @include('MD.nav')
    <main class="main">
        <div class="topbar">
            <div class="crumb">{{ auth()->user()->department->DepartmentName ?? 'Department' }} / Leave approvals</div>
            <div class="user">{{ auth()->user()->Employee_Fname }} {{ auth()->user()->Employee_Lname }}</div>
        </div>

        <div class="page-title">
            <h2>Leave approvals</h2>
            <p>Pending requests from employees in your department.</p>
        </div>

        @if (session('success')) <div class="alert">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="alert" style="background:#ffeded;color:#c54a4a">{{ session('error') }}</div> @endif

        <section class="table-box">
            <table>
                <thead><tr><th>Employee</th><th>Type</th><th>Leave dates</th><th>Reason</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($leaveRequests as $leaveRequest)
                        <tr>
                            <td>{{ $leaveRequest->employee?->Employee_Fname }} {{ $leaveRequest->employee?->Employee_Lname }}<br><span class="link">{{ $leaveRequest->employee?->idEmployee }}</span></td>
                            <td>{{ ['L04' => 'Maternity Leave', 'L05' => 'Ordination Leave'][$leaveRequest->typeLeave?->idtype_Leave] ?? $leaveRequest->typeLeave?->Type_Leave_Name ?? '—' }}</td>
                            <td>{{ $leaveRequest->start_date?->format('d/m/Y') }} – {{ $leaveRequest->end_date?->format('d/m/Y') }}</td>
                            <td>{{ $leaveRequest->reason ?? '—' }}</td>
                            <td>
                                <div class="approval-actions">
                                    <form method="POST" action="{{ route('MDLeaveApprove', $leaveRequest->idLeaveRequest) }}" onsubmit="return confirm('Approve this leave request?')">
                                        @csrf <button class="btn green" type="submit">Approve</button>
                                    </form>
                                    <button class="btn gray" type="button" data-reject-toggle>Reject</button>
                                    <form class="reject-panel" method="POST" action="{{ route('MDLeaveReject', $leaveRequest->idLeaveRequest) }}" data-reject-form hidden>
                                        @csrf
                                        <p class="reject-panel__title">Reason for rejection</p>
                                        <p class="reject-panel__hint">Please provide a reason. You can enter up to 500 characters.</p>
                                        <textarea name="reject_reason" maxlength="500" placeholder="Write the reason for rejecting this request..." aria-label="Reason for rejection" required></textarea>
                                        <div class="reject-panel__actions">
                                            <button class="btn gray" type="button" data-reject-cancel>Cancel</button>
                                            <button class="btn reject-confirm" type="submit">Submit rejection</button>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center">No leave requests are awaiting review.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
        <div class="pagination">{{ $leaveRequests->links() }}</div>
    </main>
    <script>
        document.querySelectorAll('[data-reject-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const form = button.parentElement.querySelector('[data-reject-form]');
                button.hidden = true;
                form.hidden = false;
                form.querySelector('[name="reject_reason"]').focus();
            });
        });

        document.querySelectorAll('[data-reject-cancel]').forEach((button) => {
            button.addEventListener('click', () => {
                const form = button.closest('[data-reject-form]');
                form.reset();
                form.hidden = true;
                form.parentElement.querySelector('[data-reject-toggle]').hidden = false;
            });
        });
    </script>
</body>
</html>
