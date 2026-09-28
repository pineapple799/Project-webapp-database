<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project Details</title>

    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">

</head>


<body>

    @include('MD.nav')


    <main class="main">


        <!-- TOP BAR -->

        <div class="topbar">

            <div class="crumb">

                {{ auth()->user()->department->Department_name ?? 'Department' }}

                / Projects / Details

            </div>


            <div class="user">

                {{ auth()->user()->Employee_Fname ?? '' }}

                {{ auth()->user()->Employee_Lname ?? '' }}

            </div>

        </div>



        <!-- PAGE TITLE -->

        <div class="page-title">

            <h2>
                {{ $project->Project_name }}
            </h2>

            <p>
                Project details and project information.
            </p>

        </div>



        <!-- PROJECT INFORMATION -->

        <div class="cards">


            <div class="card">

                <div class="label">
                    PROJECT ID
                </div>

                <div class="value">
                    {{ $project->idProject }}
                </div>

                <div class="small">
                    Project identifier
                </div>

            </div>



            <div class="card">

                <div class="label">
                    STATUS
                </div>

                <div class="value">

                    {{ $project->Status ?? 'In Progress' }}

                </div>

                <div class="small">
                    Current project status
                </div>

            </div>



            <div class="card">

                <div class="label">
                    RESPONSIBLE
                </div>

                <div class="value">

                    {{ $project->projectLeader->Employee_Fname ?? '-' }}

                    {{ $project->projectLeader->Employee_Lname ?? '' }}

                </div>

                <div class="small">
                    Project responsible
                </div>

            </div>



            <div class="card">

                <div class="label">
                    DEADLINE
                </div>

                <div class="value">

                    @if ($project->Deadline)

                        {{ \Carbon\Carbon::parse($project->Deadline)->format('d/m/Y') }}

                    @else

                        -

                    @endif

                </div>

                <div class="small">
                    Project deadline
                </div>

            </div>


        </div>



        <!-- PROJECT INFORMATION -->

        <div class="form-box">

            <div class="section-title">
                Project Information
            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label>
                        Project Name
                    </label>

                    <input
                        type="text"
                        value="{{ $project->Project_name }}"
                        readonly
                    >

                </div>



                <div class="form-group">

                    <label>
                        Project Type
                    </label>

                    <input
                        type="text"
                        value="{{ $project->type_Project ?? '-' }}"
                        readonly
                    >

                </div>



                <div class="form-group full">

                    <label>
                        Description
                    </label>

                    <textarea readonly>{{ $project->Description ?? '-' }}</textarea>

                </div>


            </div>

        </div>



        <br>



        <!-- TEAMS -->

        <div class="table-box">

            <div style="padding: 17px;">

                <div class="section-title">
                    Project Teams
                </div>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            TEAM
                        </th>

                        <th>
                            TEAM LEADER
                        </th>

                        <th>
                            RESPONSIBILITY
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($project->projectTeams as $projectTeam)

                        <tr>

                            <td>

                                {{ $projectTeam->team->TeamName ?? '-' }}

                            </td>


                            <td>

                                {{ $projectTeam->team->leader->Employee_Fname ?? '-' }}

                                {{ $projectTeam->team->leader->Employee_Lname ?? '' }}

                            </td>


                            <td>

                                {{ $projectTeam->Responsibility_type ?? '-' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3">

                                <div class="empty">
                                    No teams assigned to this project.
                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>



        <br>



        <!-- TASKS -->

        <div class="table-box">

            <div style="padding: 17px;">

                <div class="section-title">
                    Project Tasks
                </div>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            TASK
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            WEIGHT
                        </th>

                        <th>
                            DESCRIPTION
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($project->tasks as $task)

                        <tr>

                            <td>
                                {{ $task->Task_name ?? '-' }}
                            </td>

                            <td>

                                <span class="status blue">

                                    {{ $task->Status ?? 'In Progress' }}

                                </span>

                            </td>

                            <td>
                                {{ $task->Weight ?? '-' }}
                            </td>

                            <td>
                                {{ $task->Description ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4">

                                <div class="empty">
                                    No tasks found.
                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>



        <!-- BACK -->

        <div class="form-actions">

            <a
                href="{{ route('MDProject') }}"
                class="btn gray"
            >
                Back to Projects
            </a>

        </div>


    </main>


</body>

</html>