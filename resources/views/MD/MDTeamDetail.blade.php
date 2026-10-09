<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Team Details</title>

    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">

</head>


<body>

    @include('MD.nav')


    <main class="main">


        <!-- =========================
             TOP BAR
        ========================== -->

        <div class="topbar">

            <div class="crumb">

                {{ auth()->user()->department->Department_name ?? 'Department' }}

                / Teams / Details

            </div>


            <div class="user">

                {{ auth()->user()->Employee_Fname ?? '' }}

                {{ auth()->user()->Employee_Lname ?? '' }}

            </div>

        </div>



        <!-- =========================
             PAGE TITLE
        ========================== -->

        <div class="page-title">

            <h2>
                {{ $team->TeamName }}
            </h2>

            <p>
                Team details and team members.
            </p>

        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="team-detail-actions">
            <a class="btn" href="{{ route('MDTeamEdit', $team->idTeam) }}">Edit Team</a>
            <form method="POST" action="{{ route('MDTeamDelete', $team->idTeam) }}" onsubmit="return confirm('Delete this team? Its member and project links will also be removed from active lists.')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Delete Team</button>
            </form>
        </div>



        <!-- =========================
             TEAM INFORMATION
        ========================== -->

        <div class="cards">


            <!-- Team ID -->

            <div class="card">

                <div class="label">
                    TEAM ID
                </div>

                <div class="value">
                    {{ $team->idTeam }}
                </div>

                <div class="small">
                    Team identifier
                </div>

            </div>



            <!-- Team Leader -->

            <div class="card">

                <div class="label">
                    TEAM LEADER
                </div>

                <div class="value">

                    {{ $team->leader->Employee_Fname ?? '-' }}

                    {{ $team->leader->Employee_Lname ?? '' }}

                </div>

                <div class="small">
                    Team leader
                </div>

            </div>



            <!-- Members -->

            <div class="card">

                <div class="label">
                    MEMBERS
                </div>

                <div class="value">
                    {{ $team->members->count() }}
                </div>

                <div class="small">
                    Team members
                </div>

            </div>



            <!-- Projects -->

            <div class="card">

                <div class="label">
                    PROJECTS
                </div>

                <div class="value">
                    {{ $team->projectTeams->count() }}
                </div>

                <div class="small">
                    Assigned projects
                </div>

            </div>


        </div>



        <!-- =========================
             TEAM MEMBERS
        ========================== -->

        <div class="table-box">


            <div style="padding: 17px;">

                <div class="section-title">

                    Team Members

                </div>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            EMPLOYEE
                        </th>

                        <th>
                            EMPLOYEE ID
                        </th>

                        <th>
                            EMAIL
                        </th>

                        <th>
                            PHONE
                        </th>

                        <th>
                            ROLE
                        </th>

                    </tr>

                </thead>


                <tbody>


                    @forelse ($team->members as $member)


                        <tr>

                            <td>

                                {{ $member->employee->Employee_Fname ?? '-' }}

                                {{ $member->employee->Employee_Lname ?? '' }}

                            </td>


                            <td>

                                {{ $member->employee->idEmployee ?? '-' }}

                            </td>


                            <td>

                                {{ $member->employee->email ?? '-' }}

                            </td>


                            <td>

                                {{ $member->employee->phone ?? '-' }}

                            </td>


                            <td>

                                @if ($member->Is_primary)

                                    <span class="status blue">
                                        Team Leader
                                    </span>

                                @else

                                    <span class="status green">
                                        Member
                                    </span>

                                @endif

                            </td>

                        </tr>


                    @empty


                        <tr>

                            <td colspan="5">

                                <div class="empty">

                                    No team members found.

                                </div>

                            </td>

                        </tr>


                    @endforelse


                </tbody>

            </table>

        </div>



        <!-- =========================
             PROJECTS
        ========================== -->

        <br>


        <div class="table-box">


            <div style="padding: 17px;">

                <div class="section-title">

                    Team Projects

                </div>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            PROJECT
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            TYPE
                        </th>

                        <th>
                            DEADLINE
                        </th>

                        <th>
                            RESPONSIBILITY
                        </th>

                    </tr>

                </thead>


                <tbody>


                    @forelse ($team->projectTeams as $projectTeam)


                        <tr>


                            <td>

                                {{ $projectTeam->project->Project_name ?? '-' }}

                            </td>


                            <td>

                                @php

                                    $projectStatus =
                                        $projectTeam->project->Status ?? '';

                                @endphp


                                @if ($projectStatus == 'Completed')

                                    <span class="status green">
                                        Completed
                                    </span>

                                @elseif ($projectStatus == 'Review')

                                    <span class="status yellow">
                                        Review
                                    </span>

                                @else

                                    <span class="status blue">
                                        {{ $projectStatus ?: 'In Progress' }}
                                    </span>

                                @endif

                            </td>


                            <td>

                                {{ $projectTeam->project->type_Project ?? '-' }}

                            </td>


                            <td>

                                @if ($projectTeam->project?->Deadline)

                                    {{ \Carbon\Carbon::parse(
                                        $projectTeam->project->Deadline
                                    )->format('d/m/Y') }}

                                @else

                                    -

                                @endif

                            </td>


                            <td>

                                {{ $projectTeam->Responsibility_type ?? '-' }}

                            </td>


                        </tr>


                    @empty


                        <tr>

                            <td colspan="5">

                                <div class="empty">

                                    No projects assigned to this team.

                                </div>

                            </td>

                        </tr>


                    @endforelse


                </tbody>

            </table>

        </div>



        <!-- =========================
             BACK BUTTON
        ========================== -->

        <div class="form-actions">

            <a
                href="{{ route('MDTeam') }}"
                class="btn gray"
            >
                Back to Teams
            </a>

        </div>


    </main>

</body>

</html>
