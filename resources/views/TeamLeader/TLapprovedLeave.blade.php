<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TL Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/TL.css') }}">

</head>

<body>

    @include('TeamLeader.nav')

    <main class="main-content">
        
        <header class="header-section">
            <h1>TL Management</h1>
            <p>Efficiently review and manage leave requests from your teamto ensure workflow continuity.</p>
        </header>
        
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }}  {{ $user->role->Role_name }}</span>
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
                <div class="stat-info">
                    <span class="stat-title">Request</span>
                    <h2 class="stat-value">{{$LEQ_count}}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Approval</span>
                    <h2 class="stat-value">{{$LEQ_approved}}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Reject</span>
                    <h2 class="stat-value">{{$LEQ_reject}} </h2>
                </div>
            </div>

        </section>

        {{-- Table --}}
        <div class="table-card">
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
                                {{$leq->typeLeave->Type_Leave_Name }}
                            </td>
                            <td class="text-muted">{{ $leq->reason }}</td>

                            <td>{{ $leq->Status }}</td>
                            
                            <td>
                                @forelse ($leq->documents as $doc)
                                    <a href="{{ route('TLleave.file', $doc->idLeaveDocument) }}" target="_blank">Open {{ $loop->iteration }}</a><br>
                                @empty
                                    -
                                @endforelse
                            </td>
                        
                            @if ($leq->Status === 'Pending')

                                <td class="management-buttons">
                                    <form action="{{ route('TLleave.approved', $leq->idLeaveRequest)}}" method="POST"
                                        style="display:inline;" onsubmit="return confirm('Are you sure you want to approve this leave request??')">

                                        @csrf
                                        <button type="submit" class="btn-approved">Approved</button>
                                    </form>

                                    <button type="button" class="btn-reject"
                                        onclick="document.getElementById('rejectModal{{ $leq->idLeaveRequest }}').showModal()">
                                        Reject
                                    </button>

                                    <dialog id="rejectModal{{ $leq->idLeaveRequest }}"
                                        style="border-radius:8px; border:none; padding:20px; width:320px;">
                                        <form action="{{ route('TLleave.reject', $leq->idLeaveRequest) }}" method="POST">
                                            @csrf
                                            <p style="margin-top:0;"><strong>Reason for rejection</strong></p>
                                            <textarea name="reject_reason" rows="4" required
                                                style="width:100%; box-sizing:border-box;"
                                                placeholder="Enter reason......"></textarea>

                                            <div style="margin-top:12px; text-align:right;">
                                                <button type="button" onclick="this.closest('dialog').close()">Cancel</button>
                                                <button type="submit" class="btn-reject">Confirm Reject</button>
                                            </div>
                                        </form>
                                    </dialog>
                                </td>

                            @elseif($leq->Status === 'Rejected')
                                <td>{{ $leq->reject_reason }}</td>
                            @else
                                <td>-</td>

                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">Not Found</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </main>

</body>

</html>