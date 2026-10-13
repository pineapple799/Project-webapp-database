<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Management</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/HR.css') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Page Header */
        .edit-dashboard-header {
            margin-bottom: 28px;
        }

        .edit-dashboard-header h1 {
            margin-bottom: 8px;
            font-size: 36px;
            font-weight: 700;
            color: #153594;
        }

        .edit-dashboard-header p {
            font-size: 15px;
            color: #64748b;
        }

        /* Employee Statistics */
        .edit-dashboard-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .edit-dashboard-stats .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            min-height: 120px;
            padding: 24px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }

        .edit-dashboard-stats .icon-bg {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 14px;
            font-size: 22px;
        }

        .edit-dashboard-stats .bg-blue {
            background: #e8eeff;
            color: #153594;
        }

        .edit-dashboard-stats .bg-green {
            background: #dcfce7;
            color: #15803d;
        }

        .edit-dashboard-stats .bg-orange {
            background: #ffedd5;
            color: #c2410c;
        }

        .edit-dashboard-stats .bg-purple {
            background: #ede9fe;
            color: #6d28d9;
        }

        .edit-dashboard-stats .stat-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .edit-dashboard-stats .stat-title {
            font-size: 14px;
            color: #64748b;
        }

        .edit-dashboard-stats .stat-value {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            color: #153594;
        }

        /* Employee Table Section */
        .employee-section {
            width: 100%;
            margin-bottom: 24px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }

        .employee-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 22px 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .employee-section-header h2 {
            font-size: 20px;
            font-weight: 700;
            color: #153594;
        }

        .employee-section-header p {
            margin-top: 5px;
            font-size: 13px;
            color: #64748b;
        }

        /* Header actions */
        .employee-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* Add Employee Button */
        .add-employee-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            background: #4055bd;
            border: none;
            border-radius: 8px;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.2s ease;
        }

        .add-employee-btn:hover {
            background: #30449f;
        }

        /* Filter */
        .filter-card {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter-select {
            min-width: 150px;
            padding: 11px 32px 11px 12px;
            border: 1px solid #dbe2ef;
            border-radius: 8px;
            background-color: #ffffff;
            color: #334155;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
            outline: none;
        }

        .filter-select:focus {
            border-color: #4055bd;
        }

        /* Table Wrapper */
        .employee-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .employee-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        .employee-table thead {
            background: #f1f5f9;
        }

        .employee-table th {
            padding: 16px 20px;
            color: #334155;
            font-weight: 600;
            white-space: nowrap;
            border-bottom: 1px solid #e2e8f0;
        }

        .employee-table td {
            padding: 16px 20px;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .employee-table tbody tr:last-child td {
            border-bottom: none;
        }

        .employee-table tbody tr:hover {
            background: #f8faff;
        }

        .employee-name {
            font-weight: 600;
            color: #0f172a !important;
            white-space: nowrap;
        }

        /* Role Badge */
        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            background: #eef2ff;
            border-radius: 20px;
            color: #4338ca;
            font-size: 12px;
            font-weight: 600;
        }

        /* Edit Button */
        .edit-employee-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 7px;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .edit-employee-btn:hover {
            background: #dbeafe;
        }

        .empty-row {
            padding: 32px !important;
            text-align: center;
            color: #94a3b8 !important;
        }

        /* User Box */
        .user-box {
            display: flex;
            align-items: center;
            width: fit-content;
            margin: 0 0 24px auto;
            padding: 10px 16px;
            background: #ffffff;
            border: 1px solid #dedce7;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(30, 41, 80, 0.05);
        }

        .user-info {
            display: flex;
            flex-direction: column;
            line-height: 1.4;
        }

        .user-info strong {
            font-size: 14px;
            color: #173675;
        }

        .user-info span {
            font-size: 12px;
            color: #6b7080;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .edit-dashboard-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }

            .employee-section-header {
                align-items: flex-start;
            }

            .employee-header-actions {
                justify-content: flex-start;
                width: 100%;
            }
        }

        @media (max-width: 600px) {
            .main-content {
                padding: 20px 14px;
            }

            .edit-dashboard-header h1 {
                font-size: 28px;
            }

            .edit-dashboard-stats {
                grid-template-columns: 1fr;
            }

            .edit-dashboard-stats .stat-card {
                min-height: 100px;
                padding: 18px;
            }

            .employee-section-header {
                padding: 18px;
            }

            .employee-header-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-card {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
            }

            .filter-select,
            .add-employee-btn {
                width: 100%;
            }

            .employee-table th,
            .employee-table td {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

    @include('HR.nav')

    <main class="main-content">

        {{-- Page Header --}}
        <header class="edit-dashboard-header">
            <h1>Edit Dashboard</h1>
            <p>Manage employee information, roles, and departments.</p>
        </header>

        {{-- Current User --}}
        @php
            $user = Auth::user();
        @endphp

        @if ($user)
            <div class="user-box">
                <div class="user-info">
                    <strong>
                        {{ $user->Employee_Fname }} {{ $user->Employee_Lname }}
                    </strong>
                    <span>
                        {{ $user->idEmployee }} {{ $user->role->Role_name ?? 'No Role' }}
                    </span>
                </div>
            </div>
        @endif

        {{-- Employee Statistics --}}
        <section class="edit-dashboard-stats">

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total Employees</span>
                    <h2 class="stat-value">{{ $emps->count() }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-green">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Manager Department</span>
                    <h2 class="stat-value">{{ $emps->where('idRole', 'R003')->count() }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-orange">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Team Leaders</span>
                    <h2 class="stat-value">{{ $emps->where('idRole', 'R002')->count() }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-purple">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Employees</span>
                    <h2 class="stat-value">{{ $emps->where('idRole', 'R004')->count() }}</h2>
                </div>
            </div>

        </section>

        {{-- Employee Table Section --}}
        <section class="employee-section">

            <div class="employee-section-header">
                <div>
                    <h2>Employee Management</h2>
                    <p>View and update employee details.</p>
                </div>

                <div class="employee-header-actions">

                    {{-- Role and Department Filters --}}
                    <form method="GET" class="">

                        <select
                            class="filter-select"
                            name="idRole"
                            onchange="this.form.submit()"
                        >
                            <option value="">All Roles</option>
                            <option value="R001" @selected(request('idRole') == 'R001')>HR</option>
                            <option value="R002" @selected(request('idRole') == 'R002')>TL</option>
                            <option value="R003" @selected(request('idRole') == 'R003')>MD</option>
                            <option value="R004" @selected(request('idRole') == 'R004')>EMP</option>
                        </select>

                        <select
                            class="filter-select"
                            name="Primary_Department_id"
                            onchange="this.form.submit()"
                        >
                            <option value="">All Departments</option>
                            <option value="D001" @selected(request('Primary_Department_id') == 'D001')>Human Resources</option>
                            <option value="D002" @selected(request('Primary_Department_id') == 'D002')>IT</option>
                            <option value="D003" @selected(request('Primary_Department_id') == 'D003')>Marketing</option>
                            <option value="D004" @selected(request('Primary_Department_id') == 'D004')>Finance</option>
                            <option value="D005" @selected(request('Primary_Department_id') == 'D005')>Operations</option>
                        </select>

                    </form>

                    {{-- Add Employee --}}
                    <a href="{{ route('addEmp') }}" class="add-employee-btn">
                        <i class="fa-solid fa-user-plus"></i>
                        Add Employee
                    </a>

                </div>
            </div>

            {{-- Employee Table --}}
            <div class="employee-table-wrapper">
                <table class="employee-table">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Department</th>
                            <th>Manager</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($emps as $emp)
                            <tr>

                                {{-- Name --}}
                                <td class="employee-name">
                                    {{ $emp->Employee_Fname }} {{ $emp->Employee_Lname }}
                                </td>

                                {{-- Email --}}
                                <td>{{ $emp->email ?? '-' }}</td>

                                {{-- Role --}}
                                <td>
                                    @if ($emp->idRole == 'R001')
                                        <span class="role-badge">HR</span>
                                    @elseif ($emp->idRole == 'R002')
                                        <span class="role-badge">TL</span>
                                    @elseif ($emp->idRole == 'R003')
                                        <span class="role-badge">MD</span>
                                    @elseif ($emp->idRole == 'R004')
                                        <span class="role-badge">EMP</span>
                                    @else
                                        <span class="role-badge">Other</span>
                                    @endif
                                </td>

                                {{-- Department --}}
                                <td>
                                    @if ($emp->Primary_Department_id == 'D001')
                                        Human Resources
                                    @elseif ($emp->Primary_Department_id == 'D002')
                                        IT
                                    @elseif ($emp->Primary_Department_id == 'D003')
                                        Marketing
                                    @elseif ($emp->Primary_Department_id == 'D004')
                                        Finance
                                    @elseif ($emp->Primary_Department_id == 'D005')
                                        Operations
                                    @else
                                        {{ $emp->Primary_Department_id ?? 'No Department' }}
                                    @endif
                                </td>

                                {{-- Manager --}}
                                <td>
                                    @if ($emp->manager_Fname || $emp->manager_Lname)
                                        {{ $emp->manager_Fname }} {{ $emp->manager_Lname }}
                                    @else
                                        -
                                    @endif
                                </td>

                                {{-- Edit --}}
                                <td>
                                    <a
                                        href="{{ route('HrEdit', ['Employee' => $emp->idEmployee]) }}"
                                        class="edit-employee-btn"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty-row">
                                    <i class="fa-solid fa-users"></i>
                                    No employee records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>

    </main>

</body>
</html>