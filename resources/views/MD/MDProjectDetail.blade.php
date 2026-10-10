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


        <!-- SUCCESS -->

        @if (session('success'))

            <div class="alert">

                {{ session('success') }}

            </div>

        @endif


        <!-- PAGE TITLE -->

        <div class="page-title">

            <h2>
                {{ $project->Project_name }}
            </h2>

            <p>
                Project details
            </p>

        </div>


        <!-- PROJECT SUMMARY -->

        <div class="cards">

            <div class="card">

                <div class="label">
                    PROJECT ID
                </div>

                <div class="value">
                    {{ $project->idProject }}
                </div>

            </div>


            <div class="card">

                <div class="label">
                    STATUS
                </div>

                <div class="value">
                    {{ $project->Status ?? 'In Progress' }}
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

            </div>


            <div class="card">

                <div class="label">
                    DEADLINE
                </div>

                <div class="value">

                    {{ $deadlineDisplay }}

                </div>

            </div>

        </div>


        <!-- PROJECT INFORMATION -->

        <div class="form-box">

    <p class="section-title">
        Project Information
    </p>

    <div class="form-grid">

        <!-- Project Name -->
        <div class="form-group">

            <label>
                PROJECT NAME
            </label>

            <div class="info-value">

                {{ $project->Project_name }}

            </div>

        </div>


        <!-- Project Type -->
        <div class="form-group">

            <label>
                PROJECT TYPE
            </label>

            <div class="info-value">

                {{ $project->type_Project ?? '-' }}

            </div>

        </div>


        <!-- Status -->
        <div class="form-group">

            <label>
                STATUS
            </label>

            <div class="info-value">

                {{ $project->Status ?? '-' }}

            </div>

        </div>


        <!-- Deadline -->
        <div class="form-group">

            <label>
                DEADLINE
            </label>

            <div class="info-value">

                {{ $project->Deadline ?? '-' }}

            </div>

        </div>


        <!-- Description -->
        <div class="form-group full">

            <label>
                DESCRIPTION
            </label>

            <div class="info-value">

                {{ $project->Description ?? '-' }}

            </div>

        </div>

    </div>

</div>


        <!-- UPDATE PROJECT -->

        <details>

            <summary class="btn">
                Update Project
            </summary>


            <br>


            <div class="form-box" id="edit-project">

    <p class="section-title">
        Update Project
    </p>

    <form
        action="{{ route('MDProjectUpdate', $project->idProject) }}"
        method="POST"
    >

        @csrf

        <div class="form-grid">

            <!-- Project Name -->
            <div class="form-group">

                <label>
                    PROJECT NAME
                </label>

                <input
                    type="text"
                    name="Project_name"
                    value="{{ old('Project_name', $project->Project_name) }}"
                    class="info-value"
                >

            </div>


            <!-- Project Type -->
            <div class="form-group">

                <label>
                    PROJECT TYPE
                </label>

                <input
                    type="text"
                    name="type_Project"
                    value="{{ old('type_Project', $project->type_Project) }}"
                    class="info-value"
                >

            </div>


            <!-- Status -->
            <div class="form-group">

                <label>
                    STATUS
                </label>

                <select
                    name="Status"
                    class="info-value"
                >

                    <option
                        value="In Progress"
                        {{ old('Status', $project->Status) == 'In Progress' ? 'selected' : '' }}
                    >
                        In Progress
                    </option>

                    <option
                        value="Review"
                        {{ old('Status', $project->Status) == 'Review' ? 'selected' : '' }}
                    >
                        Review
                    </option>

                    <option
                        value="Completed"
                        {{ old('Status', $project->Status) == 'Completed' ? 'selected' : '' }}
                    >
                        Completed
                    </option>

                </select>

            </div>


            <!-- Deadline -->
            <div class="form-group">

                <label>
                    DEADLINE
                </label>

                <input
                    type="date"
                    name="Deadline"
                    value="{{ old('Deadline', $project->Deadline) }}"
                    min="{{ $project->Deadline && $project->Deadline->lt(today()) ? $project->Deadline->toDateString() : today()->toDateString() }}"
                    class="info-value"
                >

                @error('Deadline')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <!-- Responsible -->
            <div class="form-group">

                <label>
                    RESPONSIBLE
                </label>

                <select
                    name="ProjectleaderByEmployee"
                    class="info-value"
                >

                    @foreach ($employees as $employee)

                        <option
                            value="{{ $employee->idEmployee }}"
                            {{ old('ProjectleaderByEmployee', $project->ProjectleaderByEmployee_idEmployee) == $employee->idEmployee ? 'selected' : '' }}
                        >

                            {{ $employee->Employee_Fname }}
                            {{ $employee->Employee_Lname }}

                        </option>

                    @endforeach

                </select>

            </div>


            <!-- Main Team -->
            <div class="form-group">

                <label>
                    MAIN TEAM
                </label>

                <select
                    name="Team_idTeam"
                    class="info-value"
                >

                    @foreach ($teams as $team)

                        <option
                            value="{{ $team->idTeam }}"
                            {{ old('Team_idTeam', $currentTeam->Team_idTeam ?? '') == $team->idTeam ? 'selected' : '' }}
                        >

                            {{ $team->TeamName }}

                        </option>

                    @endforeach

                </select>

            </div>


            <!-- Description -->
            <div class="form-group full">

                <label>
                    DESCRIPTION
                </label>

                <textarea
                    name="Description"
                    class="info-value"
                >{{ old('Description', $project->Description) }}</textarea>

            </div>

        </div>


        <!-- Update Button -->
        <div class="form-actions">

            <button
                type="submit"
                class="btn"
            >
                Update Project
            </button>

        </div>

    </form>

</div>

                </form>

            </div>

        </details>


        <br>


        <!-- TEAMS -->

         <!-- PROJECT TEAMS -->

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



        <!-- PROJECT TASKS -->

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

            <form method="POST" action="{{ route('MDProjectDelete', $project->idProject) }}" onsubmit="return confirm('Delete this project and its related team and task records?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn" style="background:#c54a4a;border-color:#c54a4a;">Delete Project</button>
            </form>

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
