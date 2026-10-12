<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/HR.css') }}">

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
            <h1>Edit Dashboard</h1>
            <p>Update the information below to edit the employee's details.</p>
        </header>
        @php $user = Auth::user(); @endphp
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · {{ $user->role->Role_name }}</span>
            </div>
        </div>

        {{-- Statistics --}}
        <section class="stats-container">

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">All Employee</span>
                    <h2 class="stat-value">{{$emps->count()}}lists</h2>
                </div>
            </div>

        </section>

        {{-- Table --}}
        <div class="table-card">

            <div class="table-header">
                <h2>Request</h2>

                <form method="GET" class="filter-card">
                    <select class="filter-select" name="idRole" onchange="this.form.submit()">
                        <option value="">All Roles</option>
                        <option value="R001" @selected(request('idRole') == 'R001')>HR</option>
                        <option value="R002" @selected(request('idRole') == 'R002')>TL</option>
                        <option value="R003" @selected(request('idRole') == 'R003')>MD</option>
                        <option value="R004" @selected(request('idRole') == 'R004')>EMP</option>
                    </select>

                    <select class="filter-select" name="Primary_Department_id" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        <option value="D001" @selected(request('Primary_Department_id') == 'D001')>Human Resources</option>
                        <option value="D002" @selected(request('Primary_Department_id') == 'D002')>IT</option>
                        <option value="D003" @selected(request('Primary_Department_id') == 'D003')>Marketing</option>
                        <option value="D004" @selected(request('Primary_Department_id') == 'D004')>Finance</option>
                        <option value="D005" @selected(request('Primary_Department_id') == 'D005')>Operations</option>
                    </select>
                </form>
            </div>
        </div>
        <div class="table-card">
            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Manager</th>
                        <th>Edit</th>
                    </tr>
                </thead>


                <tbody>
                    @forelse ($emps as $emp)
                        <tr>
                            <td class="emp-profile">
                                {{ $emp->Employee_Fname }} {{ $emp->Employee_Lname }}
                            </td>
                            <td class="text-muted">{{$emp->email}}</td>
                            @if ($emp->idRole == "R001")
                                <td class="text-muted">HR</td>
                            @elseif($emp->idRole == "R002")
                                <td class="text-muted">TL</td>
                            @elseif($emp->idRole == "R003")
                                <td class="text-muted">MD</td>
                            @else
                                <td class="text-muted">EMP</td>
                            @endif


                            @if ($emp->Primary_Department_id == "D001")
                                <td class="text-muted">Human Resources</td>
                            @elseif($emp->Primary_Department_id == "D002")
                                <td class="text-muted">IT</td>
                            @elseif($emp->Primary_Department_id == "D003")
                                <td class="text-muted">Marketing</td>
                            @elseif($emp->Primary_Department_id == "D004")
                                <td class="text-muted">Finance</td>
                            @else
                                <td class="text-muted">Operations</td>
                            @endif


                            <td class="text-muted">{{$emp->manager_Fname}} {{ $emp->manager_Lname }}</td>

                            <td>
                                <a href="{{ route('HrEdit', ['Employee' => $emp->idEmployee]) }}">
                                    <button type="button">Edit</button>
                                </a>
                            </td>



                        </tr>




                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">ไม่มีข้อมูล</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
        </div>
    </main>

</body>

</html>