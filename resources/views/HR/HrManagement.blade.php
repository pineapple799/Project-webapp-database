<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/HR.css') }}">

</head>

<body>

    @include('HR.nav')

    <main class="main-content">

        <header class="header-section">
            <h1>Leave Management</h1>
            <p>Review and manage your team's leave requests to ensure smooth operations and maintain productivity.</p>
        </header>
        
        @php $user = Auth::user(); @endphp
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} {{ $user->role->Role_name }}</span>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Statistics --}}
        <section class="stats-container">

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Request</span>
                    <h2 class="stat-value">{{$LEQ_count}}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Approval</span>
                    <h2 class="stat-value">{{$LEQ_approved}}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Reject</span>
                    <h2 class="stat-value">{{$LEQ_reject}}</h2>
                </div>
            </div>

        </section>

        
        <div class="table-card">
            <form method="GET" action="{{ route('HrManagement') }}" class="filter-card">
                <h2>Request</h2>
                <select class="filter-select" name="Status" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="Pending"  @selected(request('Status') == 'Pending')>Pending</option>
                    <option value="Approved" @selected(request('Status') == 'Approved')>Approved</option>
                    <option value="Rejected" @selected(request('Status') == 'Rejected')>Rejected</option>
                </select>

                <select class="filter-select" name="type_Leave_idtype_Leave" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    @foreach ($leaveType as $type)
                        <option value="{{ $type->idtype_Leave }}"
                            @selected(request('type_Leave_idtype_Leave') == $type->idtype_Leave)>
                            {{ $type->Type_Leave_Name }}
                        </option>
                    @endforeach
                </select>
            </form>
        

            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>File</th>
                        <th>Management</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($leaveRequests as $leq)
                        <tr>
                            <td class="emp-profile">
                                {{ $leq->employee->Employee_Fname }} {{ $leq->employee->Employee_Lname }}
                            </td>

                            <td class="text-muted">
                                {{ \Carbon\Carbon::parse($leq->start_date)->format('d') }}
                                -
                                {{ \Carbon\Carbon::parse($leq->end_date)->format('d M') }}
                            </td>

                            <td class="text-muted">
                                {{ $leq->typeLeave->Type_Leave_Name }}
                            </td>

                            <td class="text-muted">{{ $leq->reason }}</td>
                            
                            <td>{{ $leq->Status }}</td>

                            <td class="text-muted">
                                @forelse ($leq->documents as $doc)
                                    <a href="{{ route('HRleave.file', $doc->idLeaveDocument) }}" target="_blank">Open {{ $loop->iteration }}</a><br>
                                @empty
                                    -
                                @endforelse
                            </td>
                                @if ($leq->Status === 'Pending' && $leq->employee->idRole === 'R003')
                            <td class="management-buttons">
                                <form action="{{ route('leave.approved', $leq->idLeaveRequest) }}" method="POST" 
                                        onsubmit="return confirm('Are you sure you want to approve this leave request?')">
                                        @csrf
                                        <button type="submit" class="btn-approved">Approved</button>
                                    </form>

                                    <button type="button" class="btn-reject"
                                        onclick="document.getElementById('rejectModal{{ $leq->idLeaveRequest }}').showModal()">
                                        Reject
                                    </button>

                                    <dialog id="rejectModal{{ $leq->idLeaveRequest }}"
                                        style="border-radius:8px; border:none; padding:20px; width:320px;">
                                        <form action="{{ route('leave.reject', $leq) }}" method="POST">
                                            @csrf
                                            <p style="margin-top:0;"><strong>Reason for rejection</strong></p>
                                            <textarea name="reject_reason" rows="4" required
                                                style="width:100%; box-sizing:border-box;"
                                                placeholder="Enter reason..."></textarea>

                                            <div style="margin-top:12px; text-align:right;">
                                                <button type="button" onclick="this.closest('dialog').close()">Cancel</button>
                                                <button type="submit" class="btn-reject">Confirm Reject</button>
                                            </div>
                                        </form>
                                    </dialog>
                                </td>
                                @elseif ($leq->Status === 'Pending')
                                <td>-</td>
                            @elseif ($leq->Status === 'Rejected')
                                <td>{{ $leq->reject_reason }}</td>
                            @else
                                <td>-</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">No Data</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        <a class="history-link" href="{{ route('HrEmployeeLeaveHistory') }}">
            View All History →
        </a>
        </div>

    </main>

</body>

</html>