<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <!-- <link rel="stylesheet" href="{{ asset('css/Hrdashboard.css') }}"> -->
</head>
<body>
    @include('HR.nav')
    <h1 class="header">Add Employee</h1>
    <hr>
    <div class="form">
        <form method="POST" action="{{ route('employees.store') }}">
            @csrf
            @if (session('error'))
                {{ session('error') }}
            @endif

            <h2>Personal Information</h2>
            <div class="form-row1">
                <label>First Name</label>
                <input type="text" name="employee_Fname" value="{{ old('employee_Fname') }}">
            </div>
            <div class="form-row1">
                <label>Last Name</label>
                <input type="text" name="employee_Lname" value="{{ old('employee_Lname') }}">
            </div>
            <div class="form-row1">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}">
            </div>
            <div class="form-row1">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>
            <div class="form-row">
                <label>Gender</label><br>
                <input type="radio" name="gender" value="Male" {{ old('gender') == 'Male' ? 'checked' : '' }}>Male
                <input type="radio" name="gender" value="Female" {{ old('gender') == 'Female' ? 'checked' : '' }}>Female
                <input type="radio" name="gender" value="Other" {{ old('gender') == 'Other' ? 'checked' : '' }}>Other
            </div>
            <div class="form-row2">
                <label>Address</label>
                <textarea name="address">{{ old('address') }}</textarea>
            </div>
            <div class="form-row2">
                <label>Card ID</label>
                <input type="text" name="card_id" value="{{ old('card_id') }}">
            </div>

            <h2>Organization Information</h2>
            <div class="form-row2">
                <label>Role</label>
                <select name="idRole">
                    <option value="">--- Select ---</option>
                    <option value="R001" {{ old('idRole') == 'R001' ? 'selected' : '' }}>Human Resources</option>
                    <option value="R002" {{ old('idRole') == 'R002' ? 'selected' : '' }}>TeamLeader</option>
                    <option value="R003" {{ old('idRole') == 'R003' ? 'selected' : '' }}>Managing Director</option>
                    <option value="R004" {{ old('idRole') == 'R004' ? 'selected' : '' }}>Employee</option>
                </select>
            </div>
            <div class="form-row2">
                <label>Department</label>
                <input type="text" name="primary_department" value="{{ old('primary_department') }}">
            </div>
            <div class="form-row2">
                <label>Team</label>
                <select name="idTeam">
                    <option value="">--- Select ---</option>
                    <option value="TEM001" {{ old('idTeam') == 'TEM001' ? 'selected' : '' }}>IT Development Team</option>
                    <option value="TEM002" {{ old('idTeam') == 'TEM002' ? 'selected' : '' }}>Marketing Team</option>
                    <option value="TEM003" {{ old('idTeam') == 'TEM003' ? 'selected' : '' }}>Finance Team</option>
                    <option value="TEM004" {{ old('idTeam') == 'TEM004' ? 'selected' : '' }}>Operations Team</option>
                    <option value="TEM005" {{ old('idTeam') == 'TEM005' ? 'selected' : '' }}>HR Support Team</option>
                </select>
            </div>
            <div class="form-row1">
                <label>Manager</label>
                <select name="manager">
                    <option value="">--- Select Manager ---</option>
                    @foreach ($managers as $manager)
                        <option value="{{ $manager->idEmployee }}" {{ old('manager') == $manager->idEmployee ? 'selected' : '' }}>
                            {{ $manager->Employee_Fname }} {{ $manager->Employee_Lname }}
                        </option>
                    @endforeach
                </select>
            </div>

            <h2>Account</h2>
            <div class="form-row1">
                <label>Password</label>
                <input type="password" name="password">
            </div>
            <div>
                <input type="submit" value="Add Employee">
            </div>
        </form>
    </div>
</body>
</html>