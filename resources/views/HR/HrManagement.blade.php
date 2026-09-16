<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Management</title>

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> -->
</head>

<body>

    @include('HR.nav')

    <main class="main-content">

        <header class="header-section">
            <h1>HR Management</h1>
            <p>
                Efficiently review and manage leave requests from your team
                to ensure workflow continuity.
            </p>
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
                    <h2 class="stat-value">lists</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Approval</span>
                    <h2 class="stat-value">lists</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">On Leave</span>
                    <h2 class="stat-value">people</h2>
                </div>
            </div>

        </section>

        {{-- Table --}}
        <div class="table-card">

            <div class="table-header">
                <h2>Request</h2>
                <button class="filter-btn" type="button">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button>
            </div>

            <table class="attendance-table" border="2">

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Management</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($Emps as $emp)

                        @forelse ($emp->leaveRequests as $leq)
                            @if ($leq->Status !== "Approved")
                                <tr>
                                    {{-- Employee --}}
                                    <td class="emp-profile">
                                        {{ $emp->Employee_Fname }} {{ $emp->Employee_Lname }}
                                    </td>

                                    {{-- Date --}}
                                    <td class="text-muted">
                                        {{ $leq->start_date }}
                                    </td>

                                    {{-- Reason --}}
                                    <td class="text-muted">
                                        {{ $leq->reason }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        {{ $leq->Status }}
                                    </td>

                                    {{-- Management --}}
                                    <td class="management-buttons">
                                        <form action="" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-approved">
                                                Approved
                                            </button>
                                        </form>

                                        <form action="" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-reject">
                                                Reject
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @endif    
                        @empty
                            {{-- พนักงานคนนี้ไม่มีใบลา --}}
                        
                        @endforelse

                    @empty

                        <tr>
                            <td colspan="5" class="text-muted">
                                ไม่มีพนักงาน
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </main>

</body>

</html>