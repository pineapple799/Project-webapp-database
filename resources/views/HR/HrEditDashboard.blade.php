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

                <button class="filter-btn" type="button" onclick="toggleFilter()">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button>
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


                            @if ($emp->Primary_Department_id == "DM0001")
                                <td class="text-muted">Human Resources</td>
                            @elseif($emp->Primary_Department_id == "DM0002")
                                <td class="text-muted">IT</td>
                            @elseif($emp->Primary_Department_id == "DM0003")
                                <td class="text-muted">Marketing</td>
                            @elseif($emp->Primary_Department_id == "DM0004")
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