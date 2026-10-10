<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Project</title>
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>

<body>

@include('MD.nav')

<main class="main">

    <div class="topbar">
        <div class="crumb">{{ auth()->user()->department->Department_name ?? 'Department' }} / Dashboard</div>
        <div class="user">{{ auth()->user()->Employee_Fname ?? '' }}  {{ auth()->user()->Employee_Lname ?? '' }}</div>
    </div>

    <div class="page-title">
        <h2>Create New Project</h2>
        <p>Fill in the project information and assign a responsible person.</p>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert" style="background:#ffeded;color:#c54a4a;">
            Please check the form and try again.
        </div>
    @endif

    <form class="form-box form" method="POST" action="{{ route('MDProjectStore') }}">

        @csrf

        <p class="section-title">
            General Project Information
        </p>

        <div class="form-grid">

            <!-- Project Name -->
            <div class="form-group full">
                <label>PROJECT NAME</label>

                <input
                    type="text"
                    name="Project_name"
                    value="{{ old('Project_name') }}"
                    placeholder="e.g. Enterprise Card Information"
                    required
                >

                @error('Project_name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>


            <!-- Project Code -->
            <div class="form-group">
                <label>PROJECT CODE</label>

                <input
                    type="text"
                    value="Auto generated"
                    disabled
                >
            </div>


            <!-- Project Type -->
            <div class="form-group">
                <label>PROJECT TYPE</label>

                <input
                    type="text"
                    name="type_Project"
                    value="{{ old('type_Project') }}"
                    placeholder="Web Application, Data, AI..."
                >
            </div>


            <!-- Project Responsible -->
            <div class="form-group">
                <label>PROJECT RESPONSIBLE</label>

                <select name="ProjectleaderByEmployee" required>

                    <option value="">
                        Select Project Responsible
                    </option>

                    @foreach($employees as $employee)

                        <option
                            value="{{ $employee->idEmployee }}"
                            @selected(old('ProjectleaderByEmployee') == $employee->idEmployee)
                        >
                            {{ $employee->Employee_Fname }}
                            {{ $employee->Employee_Lname }}
                        </option>

                    @endforeach

                </select>

                @error('ProjectleaderByEmployee')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <!-- Team -->
            <div class="form-group">
                <label>TEAM</label>

                <select name="Team_idTeam" required>

                    <option value="">
                        Select Team
                    </option>

                    @foreach($teams as $team)

                        <option
                            value="{{ $team->idTeam }}"
                            @selected(old('Team_idTeam') == $team->idTeam)
                        >
                            {{ $team->TeamName }}
                        </option>

                    @endforeach

                </select>

                @error('Team_idTeam')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <!-- Deadline -->
            <div class="form-group">
                <label>DEADLINE</label>

                <input
                    type="date"
                    name="Deadline"
                    value="{{ old('Deadline') }}"
                    min="{{ today()->toDateString() }}"
                >

                @error('Deadline')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>


            <!-- Status -->
            <div class="form-group">
                <label>STATUS</label>

                <select name="Status">

                    <option
                        value="In Progress"
                        @selected(old('Status', 'In Progress') === 'In Progress')
                    >
                        In Progress
                    </option>

                    <option
                        value="Review"
                        @selected(old('Status') === 'Review')
                    >
                        Review
                    </option>

                    <option
                        value="Completed"
                        @selected(old('Status') === 'Completed')
                    >
                        Completed
                    </option>

                </select>

                @error('Status')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <!-- Description -->
            <div class="form-group full">
                <label>DESCRIPTION</label>

                <textarea
                    name="Description"
                    placeholder="Project description"
                >{{ old('Description') }}</textarea>

                @error('Description')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>

        </div>


        <!-- Buttons -->
        <div class="form-actions">

            <a
                class="btn gray"
                href="{{ route('MDProject') }}"
            >
                Cancel
            </a>

            <button
                class="btn"
                type="submit"
            >
                Save & Create Project
            </button>

        </div>

    </form>

</main>

</body>
</html>
