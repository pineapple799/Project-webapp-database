<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/HR.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    @include('HR.nav')

    @if (session("success"))    
            <div class="flash-success">
                {{session("success")}}
            </div>
        @elseif (session("error"))
            <div class="flash-error">
                {{session("error")}}
            </div>
        @endif

    <main class="main-content">
        <header class="header-section">
            <h1>HR Dashboard</h1>
            <p>Overview and detailed employee attendence history.</p>
        </header>
        @php $user = Auth::user(); @endphp
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} {{ $user->role->Role_name }}</span>
            </div>
        </div>
        <section class="stats-container">

            {{-- Total Employees --}}
            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total Employees</span>
                    <h2 class="stat-value">{{ $totalEmployee }}</h2>
                </div>
            </div>

            {{-- On Time Today --}}
            <div class="stat-card">
                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">On Time Today</span>
                    <h2 class="stat-value">{{ $onTimeToday }}</h2>
                </div>
            </div>

            {{-- Total Late --}}
            <div class="stat-card">
                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total Late</span>
                    <h2 class="stat-value">{{ $totalLate }}</h2>
                </div>
            </div>

            {{-- Absent / Leave --}}
            <div class="stat-card">
                <div class="icon-bg bg-orange">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Absent/Leave</span>
                    <h2 class="stat-value">{{ $leave }}</h2>
                </div>
            </div>

        </section>


        {{-- Filter Bar --}}
        <form method="GET" class="filter-card">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" id="search-input" value="{{ request('search') }}" placeholder="Search Employee ID or Name">
            </div>
            <select class="filter-select" name="department" onchange="this.form.submit()">
                <option value="">All Departments</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->idDepartment }}" @selected(request('department') == $dept->idDepartment)>
                        {{ $dept->DepartmentName }}
                    </option>
                @endforeach
            </select>
            <select class="filter-select" name="date_filter" onchange="this.form.submit()">
                <option value="today" @selected(request('date_filter', 'today') == 'today')>Today</option>
                <option value="yesterday" @selected(request('date_filter') == 'yesterday')>Yesterday</option>
            </select>
            <select class="filter-select" name="Status" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="On-time" @selected(request('Status') == 'On-time')>On-time</option>
                <option value="Late" @selected(request('Status') == 'Late')>Late</option>
                <option value="Leave" @selected(request('Status') == 'Leave')>Leave</option>
                <option value="Absent" @selected(request('Status') == 'Absent')>Absent</option>
            </select>
        </form>

        {{-- Table Card --}}
        <div class="table-card">
            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendances as $row)
                    <tr>
                        <td class="emp-profile">
                            <div class="avatar-initials">{{ $row['initials'] }}</div>
                            <span class="emp-name">{{ $row['name'] }}</span>
                        </td>
                        <td class="text-muted">{{ $row['emp_id'] }}</td>
                        <td class="text-muted">{{ $row['date'] }}</td>
                        <td><strong class="time-text">{{ $row['clock_in'] }}</strong></td>
                        <td class="text-muted">{{ $row['clock_out'] }}</td>
                        <td>
                            <span class="Status-badge {{ $row['Status_class'] }}">
                                {{ $row['Status'] }}
                            </span>
                        </td>
                        <td><a href="{{ route('Profile_Overview', ['id' => $row['emp_id']]) }}" class="action-link">View profile</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination Section --}}
        <div class="pagination-container">
            <div class="pagination-info">
                Showing {{ $employeesPage->firstItem() ?? 0 }} to {{ $employeesPage->lastItem() ?? 0 }}
                of {{ $employeesPage->total() }} entries
            </div>
            <div class="pagination-buttons">

                {{-- Previous button --}}
                @if ($employeesPage->onFirstPage())
                    <button class="page-btn" disabled><i class="fa-solid fa-angle-left"></i></button>
                @else
                    <a href="{{ $employeesPage->previousPageUrl() }}" class="page-btn">
                        <i class="fa-solid fa-angle-left"></i>
                    </a>
                @endif

                {{-- One link per page number, simple loop, no dots --}}
                @for ($page = 1; $page <= $employeesPage->lastPage(); $page++)
                    @if ($page == $employeesPage->currentPage())
                        <button class="page-btn active">{{ $page }}</button>
                    @else
                        <a href="{{ $employeesPage->url($page) }}" class="page-btn">{{ $page }}</a>
                    @endif
                @endfor

                {{-- Next button --}}
                @if ($employeesPage->hasMorePages())
                    <a href="{{ $employeesPage->nextPageUrl() }}" class="page-btn">
                        <i class="fa-solid fa-angle-right"></i>
                    </a>
                @else
                    <button class="page-btn" disabled><i class="fa-solid fa-angle-right"></i></button>
                @endif

            </div>
        </div>
    </main>

    <script>
        // Wait until the user stops typing for 500ms, then auto-submit the search
        const searchInput = document.getElementById('search-input');
        let debounceTimer;

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer); // cancel the previous "wait and submit" if still typing
            debounceTimer = setTimeout(function () {
                searchInput.form.submit();
            }, 500); // 500ms = half a second pause before submitting
        });
    </script>
</body>
</html>