<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/HR.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    @include('HR.nav')

    <div class="main-content">
        <header class="header-section">
            <h1 style="color: #153594;">Edit Employee</h1>
            <p>Update employee information and submit important changes for approval.</p>
<<<<<<< HEAD
        </header>

=======
        </div>

        @php $user = Auth::user(); @endphp
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · {{ $user->role->Role_name }}</span>
            </div>
        </div>
>>>>>>> 61c4b9d5c5aed513983a63e5df74cd190ae7bbd9
        <div class="form">
            <form action="{{ route('HrUpdate', ['Employee' => $emp->idEmployee]) }}" method="post">
                @csrf
                @method('PUT')

                <h2>Personal Information</h2>

                <div>
                    <label>First Name</label>
                    <input type="text" name="employee_Fname" value="{{ $emp->Employee_Fname }}">
                </div>

                <div>
                    <label>Last Name</label>
                    <input type="text" name="employee_Lname" value="{{ $emp->Employee_Lname }}">
                </div>

                <div>
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ $emp->phone }}">
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $emp->email }}">
                </div>

                <div>
                    <label>Gender</label>
                    <div>
                        <input type="radio" name="gender" value="Male" {{ $emp->gender == 'Male' ? 'checked' : '' }}> Male
                        <input type="radio" name="gender" value="Female" {{ $emp->gender == 'Female' ? 'checked' : '' }}> Female
                        <input type="radio" name="gender" value="Other" {{ $emp->gender == 'Other' ? 'checked' : '' }}> Other
                    </div>
                </div>

                <div>
                    <label>Address</label>
                    <textarea name="address">{{ $emp->address }}</textarea>
                </div>
            
                <div>
                <label>Role</label>
                <select name="role">
                        <option value="">-- Select --</option>
                        <option value="R001" {{ $emp->idRole == 'R001' ? 'selected' : '' }}>IT</option>
                        <option value="R002" {{ $emp->idRole == 'R002' ? 'selected' : '' }}>TL</option>
                        <option value="R003" {{ $emp->idRole == 'R003' ? 'selected' : '' }}>MD</option>
                        <option value="R004" {{ $emp->idRole == 'R004' ? 'selected' : '' }}>EMP</option>
                    </select>
                </div>
                
                <div>
                    <label>Department</label>
                    <select name="department">
                        <option value="">-- Select --</option>
                        <option value="DM0001" {{ $emp->Primary_Department_id == 'DM0001' ? 'selected' : '' }}>Human Resources</option>
                        <option value="DM0002" {{ $emp->Primary_Department_id == 'DM0002' ? 'selected' : '' }}>IT</option>
                        <option value="DM0003" {{ $emp->Primary_Department_id == 'DM0003' ? 'selected' : '' }}>Marketing</option>
                        <option value="DM0004" {{ $emp->Primary_Department_id == 'DM0004' ? 'selected' : '' }}>Finance</option>
                        <option value="DM0005" {{ $emp->Primary_Department_id == 'DM0005' ? 'selected' : '' }}>Operations</option>
                    </select>
                </div>

                <div>
                    <label>Manager</label>
                    <select name="manager">
                        <option value="">-- Select --</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->idEmployee }}" {{ $emp->manager_id == $manager->idEmployee ? 'selected' : '' }}>
                                {{ $manager->Employee_Fname }} {{ $manager->Employee_Lname }}
                            </option>
                            @endforeach
                    </select>
                </div>

                <div>
                    <input type="submit" value="Apply">
                </div>
            </div>

        </form>
</body>
</html>