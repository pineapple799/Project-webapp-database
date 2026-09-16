<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Management</title>

    <link rel="stylesheet" href="{{ asset('css/Hrdashboard.css') }}">

    <script>
        function toggleFilter() {
            const filterBox = document.getElementById('filterBox');

            if (filterBox.style.display === 'none' || filterBox.style.display === '') {
                filterBox.style.display = 'block';
            } else {
                filterBox.style.display = 'none';
            }
        }
    </script>

</head>

<body>

    @include('HR.nav')

    <main class="main-content">

        <header class="header-section">
            <h1>HR Management</h1>
            <p>Efficiently review and manage leave requests from your teamto ensure workflow continuity.</p>
        </header>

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
                    <h2 class="stat-value">{{$LEQ_count}}lists</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Approval</span>
                    <h2 class="stat-value">{{$LEQ_approved}}lists</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Reject</span>
                    <h2 class="stat-value">{{$LEQ_reject}} list</h2>
                </div>
            </div>

        </section>

        {{-- Table --}}
        <div class="table-card">

            <div class="table-header">
                <h2>Request</h2>

                <button class="filter-btn" type="button" onclick="toggleFilter()">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button>
            </div>

            <div class="filter-box" id="filterBox">
                <form method="GET" action="{{ route('HrManagement') }}">
                    @csrf
                    <div class="filter-item">
                        <label>Status</label>
                        <select name="status">
                            <option value="">All</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved
                            </option>
                            <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected
                            </option>
                        </select>
                    </div>

                    <div class="filter-item">
                        <label>Type Leave</label>
                        <select name="type_Leave_idtype_Leave">
                            <option value="">All</option>
                            <option value="TL1" {{ request('type_Leave_idtype_Leave') == 'ลาป่วย' ? 'selected' : '' }}>
                                ลาป่วย</option>
                            <option value="TL2" {{ request('type_Leave_idtype_Leave') == 'ลาพักร้อน' ? 'selected' : '' }}>
                                ลาพักร้อน</option>
                            <option value="TL3" {{ request('type_Leave_idtype_Leave') == 'ลากิจ' ? 'selected' : '' }}>
                                ลากิจ</option>
                            <option value="TL4" {{ request('type_Leave_idtype_Leave') == 'ลาคลอด' ? 'selected' : '' }}>
                                ลาคลอด</option>
                            <option value="TL5" {{ request('type_Leave_idtype_Leave') == 'ลาบวช' ? 'selected' : '' }}>
                                ลาบวช</option>
                        </select>
                    </div>

                    <button type="submit" class="apply-filter">Apply</button>

                </form>
            </div>

            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Reason</th>
                        <th>Status</th>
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
                            @if ($leq->Status === 'Pending')

                                <td class="management-buttons">
                                    <form action="{{ route('leave.approved', $leq->idLeaveRequest)}}" method="POST"
                                        style="display:inline;" onsubmit="return confirm('ยืนยันการอนุมัติใบลานี้หรือไม่?')">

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
                                            <p style="margin-top:0;"><strong>เหตุผลในการปฏิเสธ</strong></p>
                                            <textarea name="reject_reason" rows="4" required
                                                style="width:100%; box-sizing:border-box;"
                                                placeholder="ระบุเหตุผล..."></textarea>

                                            <div style="margin-top:12px; text-align:right;">
                                                <button type="button" onclick="this.closest('dialog').close()">ยกเลิก</button>
                                                <button type="submit" class="btn-reject">ยืนยันปฏิเสธ</button>
                                            </div>
                                        </form>
                                    </dialog>
                                </td>

                            @elseif($leq->Status === 'Rejected')
                                <td>
                                    <form action="">
                                        @csrf
                                        <button type="submit">View More</a></button>
                                    </form>
                                </td>

                            @else
                                <td>-</td>

                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">ไม่มีข้อมูล</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </main>

</body>

</html>