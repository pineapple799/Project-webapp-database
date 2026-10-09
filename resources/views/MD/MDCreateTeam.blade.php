<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Team</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
</head>
<body>
@include('MD.nav')
<main class="main">
    <div class="topbar">
        <div class="crumb">{{ auth()->user()->department->Department_name ?? 'Department' }} / Dashboard</div>
        <div class="user">{{ auth()->user()->Employee_Fname ?? '' }}  {{ auth()->user()->Employee_Lname ?? '' }}</div>
    </div>
    <div class="page-title"><h2>Create New Team</h2><p>Add a new team and assign members under your department.</p></div>

    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert" style="background:#ffeded;color:#c54a4a;">Please check the form and try again.</div>@endif

    <form class="form-box form" method="POST" action="{{ route('MDTeamStore') }}">
        @csrf
        <p class="section-title">General Team Information</p>
        <div class="form-grid">
            <div class="form-group full"><label>TEAM NAME</label><input type="text" name="TeamName" value="{{ old('TeamName') }}" placeholder="e.g. A.I. & Data Platform" required>@error('TeamName')<span class="error">{{ $message }}</span>@enderror</div>
            <div class="form-group"><label>TEAM LEADER</label><select name="Employee_idLeader" required><option value="">Select Team Leader</option>@foreach($employees as $employee)<option value="{{ $employee->idEmployee }}" @selected(old('Employee_idLeader') == $employee->idEmployee)>{{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}</option>@endforeach</select>@error('Employee_idLeader')<span class="error">{{ $message }}</span>@enderror</div>
        </div>

        <p class="section-title" style="margin-top:24px;">Assign Initial Members</p>
        <div class="check-list">
            @foreach($employees as $employee)
                <label class="check-item"><input type="checkbox" name="members[]" value="{{ $employee->idEmployee }}" @checked(in_array($employee->idEmployee, old('members', [])))> {{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}</label>
            @endforeach
        </div>

        <div class="form-actions"><a class="btn gray" href="{{ route('MDTeam') }}">Cancel</a><button class="btn" type="submit">Save & Create Team</button></div>
    </form>
</main>
</body>
</html>
