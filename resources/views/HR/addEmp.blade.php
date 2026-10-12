<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/HR.css') }}">

</head>
<body>
    @include('HR.nav')

    <div class="main-content">
        <header class="header-section">
            <h1>Add Employee</h1>
            <p>Fill in the information below to register a new employee in the system.</p>
        </header>
        @php $user = Auth::user(); @endphp
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · {{ $user->role->Role_name }}</span>
            </div>
        </div>

        <div class="form">
        <form method="POST" action="{{ route('employees.store') }}">
            @csrf

            @if (session('error'))
                <div class="error-box">{{ session('error') }}</div>
            @endif

            <h2>Personal Information</h2>
            <div class="">
                <label>First Name</label>
                <input type="text" name="employee_Fname" value="{{ old('employee_Fname') }}">
            </div>
            <div class="">
                <label>Last Name</label>
                <input type="text" name="employee_Lname" value="{{ old('employee_Lname') }}">
            </div>
            <div class="">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}">
            </div>
            <div class="">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>
            <div class="">
                <label>Gender</label>
                <div>
                    <input type="radio" name="gender" value="Male" {{ old('gender') == 'Male' ? 'checked' : '' }}>Male
                    <input type="radio" name="gender" value="Female" {{ old('gender') == 'Female' ? 'checked' : '' }}>Female
                    <input type="radio" name="gender" value="Other" {{ old('gender') == 'Other' ? 'checked' : '' }}>Other
                </div>
            </div>
            <div class="">
                <label>Address</label>
                <textarea name="address">{{ old('address') }}</textarea>
            </div>
            <div class="">
                <label>Card ID</label>
                <input type="text" name="card_id" value="{{ old('card_id') }}">
            </div>

            <h2>Organization Information</h2>
            <div class="">
                <label>Role</label>
                <select name="idRole" required>
                    <option value="">--- Select Role ---</option>

                    @foreach ($roles as $role)
                        <option value="{{ $role->idRole }}"
                            {{ old('idRole') == $role->idRole ? 'selected' : '' }}>
                            {{ $role->Role_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="">
                <label>Department</label>
                <select name="Primary_Department_id">
                    <option value="">--- Select Department ---</option>

                    @foreach ($departments as $department)
                        <option value="{{ $department->idDepartment }}"
                            {{ old('Primary_Department_id') == $department->idDepartment ? 'selected' : '' }}>
                            {{ $department->DepartmentName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="">
                <label>Team</label>
                <select name="idTeam">
                    <option value="">--- Select Team---</option>

                    @foreach ($teams as $team)
                        <option value="{{ $team->idTeam }}"
                            {{ old('idTeam') == $team->idTeam ? 'selected' : '' }}>
                            {{ $team->TeamName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="">
                <label>Manager</label>
                <select name="manager_id">
                    <option value="">--- Select Manager ---</option>

                    @foreach ($managers as $manager)
                        <option value="{{ $manager->idEmployee }}"
                            {{ old('manager_id') == $manager->idEmployee ? 'selected' : '' }}>
                            {{ $manager->Employee_Fname }} {{ $manager->Employee_Lname }}
                        </option>
                    @endforeach
                </select>
            </div>

            <h2>Account</h2>
            <div class="">
                <label>Password</label>
                <input type="password" name="password">
            </div>
            <div>
                <input type="submit" value="Add Employee">
            </div>
        </form>
        </div>
    </div>
</body>
</html>