<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Team</title>
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>
<body>
    @include('MD.nav')

    <main class="main">
        <div class="topbar">
            <div class="crumb">
                {{ auth()->user()->department->Department_name ?? 'Department' }} / Teams / Edit
            </div>
            <div class="user">
                {{ auth()->user()->Employee_Fname ?? '' }} {{ auth()->user()->Employee_Lname ?? '' }}
            </div>
        </div>

        <div class="page-title">
            <h2>Edit Team</h2>
            <p>Update the team name, team leader, or team members.</p>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert" style="background:#ffeded;color:#c54a4a;">
                <strong>Please review the form and correct these errors:</strong>
                <ul style="margin:8px 0 0;padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="form-box form" method="POST" action="{{ route('MDTeamUpdate', $team->idTeam) }}">
            @csrf
            @method('PUT')

            <p class="section-title">{{ $team->idTeam }}</p>
            <div class="form-grid">
                <div class="form-group full">
                    <label for="team-name">Team name</label>
                    <input id="team-name" data-team-name type="text" name="TeamName" value="{{ old('TeamName', $team->TeamName) }}" maxlength="45" required>
                    <small>Use letters, numbers, spaces, and &amp; only.</small>
                    @error('TeamName') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="team-leader">Team leader (TL role only)</label>
                    <select id="team-leader" data-team-leader name="Employee_idLeader" required>
                        <option value="">Select Team Leader</option>
                        @foreach ($teamLeaders as $employee)
                            <option value="{{ $employee->idEmployee }}" @selected(old('Employee_idLeader', $team->Employee_idLeader) == $employee->idEmployee)>
                                {{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}
                            </option>
                        @endforeach
                    </select>
                    @error('Employee_idLeader') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <p class="section-title" style="margin-top:20px;">Team members</p>
            <div class="check-list">
                @foreach ($employees as $employee)
                    <label class="check-item">
                        <input data-team-member type="checkbox" name="members[]" value="{{ $employee->idEmployee }}"
                            @checked(in_array($employee->idEmployee, old('members', $team->members->pluck('Employee_idEmployee')->all())))>
                        {{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}
                    </label>
                @endforeach
            </div>
            @error('members') <span class="error">{{ $message }}</span> @enderror

            <div class="form-actions">
                <button class="btn" type="submit">Save Changes</button>
                <a class="btn gray" href="{{ route('MDTeam', $team->idTeam) }}">Back to Team</a>
            </div>
        </form>
    </main>

    <script>
        const teamNameInput = document.querySelector('[data-team-name]');
        const teamNameAllowed = /^[\p{L}\p{N}\s&]*$/u;
        teamNameInput.addEventListener('input', () => {
            teamNameInput.setCustomValidity(teamNameAllowed.test(teamNameInput.value)
                ? ''
                : 'Use letters, numbers, spaces, and & only.');
        });

        const teamLeaderSelect = document.querySelector('[data-team-leader]');
        const updateMemberOptions = () => {
            document.querySelectorAll('[data-team-member]').forEach((checkbox) => {
                const isLeader = checkbox.value === teamLeaderSelect.value;
                if (isLeader) checkbox.checked = false;
                checkbox.disabled = isLeader;
            });
        };
        teamLeaderSelect.addEventListener('change', updateMemberOptions);
        updateMemberOptions();
    </script>
</body>
</html>
