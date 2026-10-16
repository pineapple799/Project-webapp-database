<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Leave History</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/EmployeeLeaveRequest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
</head>
<body>
    @include('HR.nav')
    <main class="main-content">
        <header class="header-section">
            <h1>Employee Leave History</h1>
            <p>Overview and leave history data of all employees in the organization</p>
        </header>
        @php $user = Auth::user(); @endphp
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} {{ $user->role->Role_name }}</span>
            </div>
        </div>
        <form method="GET" action="{{ route('HrEmployeeLeaveHistory') }}">
            <div class="filter-card">

    <!-- Department -->
    <div class="filter-group">
        <label for="department">Department</label>

        <select name="department" id="department" class="filter-select">
            <option value="">All</option>

            <option value="D001"
                {{ request('department') == 'D001' ? 'selected' : '' }}>
                Human Resources Department
            </option>

            <option value="D002"
                {{ request('department') == 'D002' ? 'selected' : '' }}>
                Information Technology Department
            </option>

            <option value="D003"
                {{ request('department') == 'D003' ? 'selected' : '' }}>
                Marketing Department
            </option>

            <option value="D004"
                {{ request('department') == 'D004' ? 'selected' : '' }}>
                Finance Department
            </option>

            <option value="D005"
                {{ request('department') == 'D005' ? 'selected' : '' }}>
                Operations Department
            </option>
        </select>
    </div>


    <!-- Status -->
    <div class="filter-group">
        <label for="Status">Status</label>

        <select name="Status" id="Status" class="filter-select">
            <option value="">All</option>

            <option value="Pending"
                {{ request('Status') == 'Pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="Approved"
                {{ request('Status') == 'Approved' ? 'selected' : '' }}>
                Approved
            </option>

            <option value="Rejected"
                {{ request('Status') == 'Rejected' ? 'selected' : '' }}>
                Rejected
            </option>
        </select>
    </div>


    <!-- Date Range -->
    <div class="filter-group date-group">
        <label>Date Range</label>

        <div class="dateRange">
            <input
                type="date"
                name="start_date"
                id="start_date"
                value="{{ request('start_date') }}"
            >

            <span>-</span>

            <input
                type="date"
                name="end_date"
                id="end_date"
                value="{{ request('end_date') }}"
            >
        </div>
    </div>


    <!-- Search -->
    <button type="submit" class="search-btn">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>

</div>
            <!-- Table Card -->
            <div class="table-card">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Employee ID</th>
                            <th>Leave Type</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attendances as $row)
                            <tr>
                                <td>
                                    <div class="emp-profile">
                                        <div class="avatar-initials">
                                            {{ strtoupper(substr($row->Employee_Fname, 0, 1).substr($row->Employee_Lname, 0, 1)) }}
                                        </div>

                                        <div class="emp-details">
                                            <span class="emp-name">
                                                {{ $row->Employee_Fname }} {{ $row->Employee_Lname }}
                                            </span>

                                            <span class="emp-role">
                                                {{ $row->Role_name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted">
                                    {{ $row->idEmployee }}
                                </td>
                                <td class="text-muted">
                                    {{ $row->Type_Leave_Name }}
                                </td>
                                <td class="text-muted">
                                    {{ \Carbon\Carbon::parse($row->start_date)->format('d/m/Y') }}
                                </td>
                                <td>
                                    <span class="Status-badge Status-{{ strtolower($row->Status) }}">
                                        {{ $row->Status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Pagination Section -->
            <div class="pagination-container">
                <div class="pagination-info">
                    Showing 
                    {{ $attendances->firstItem() ?? 0 }}
                    to
                    {{ $attendances->lastItem() ?? 0 }}
                    of 
                    {{ $attendances->total() }}
                    entries
                </div>
                <div class="pagination-buttons">
                    @if($attendances->onFirstPage())
                        <button class="page-btn" disabled>
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                    @else
                        <a href="{{ $attendances->previousPageUrl() }}" class="page-btn">
                            <i class="fa-solid fa-angle-left"></i>
                        </a>
                    @endif
                    @foreach($attendances->getUrlRange(
                        max(1, $attendances->currentPage() - 2),
                        min($attendances->lastPage(),
                        $attendances->currentPage() + 2)
                        ) as $page => $url)
                        @if($page == $attendances->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($attendances->hasMorePages())
                        <a href="{{ $attendances->nextPageUrl() }}" class="page-btn">
                            <i class="fa-solid fa-angle-right"></i>
                        </a>
                    @else
                        <button class="page-btn" disabled>
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </main>
</body>
</html>