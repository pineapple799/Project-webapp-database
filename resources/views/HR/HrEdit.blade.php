<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    @include('HR.nav')
    
    <h2>Personal Information</h2>
    <form action="{{ route('HrUpdate', ['Employee' => $emp->idEmployee]) }}" method="post">
        @csrf
        @method('PUT')

        <div>
            <label for="">First Name</label>
            <input type="text" name="employee_Fname" value="{{ $emp->Employee_Fname }}">
        </div>

        <div>
            <label for="">Last Name</label>
            <input type="text" name="employee_Lname" value="{{ $emp->Employee_Lname }}">
        </div>

        <div>
            <label for="">Phone</label>
            <input type="text" name="phone" value="{{ $emp->phone }}">
        </div>

        <div>
            <label for="">Email</label>
            <input type="text" name="email" value="{{ $emp->email }}">
        </div>

        <div>
            <label>Gender</label>
            <input type="radio" name="gender" value="Male" {{ $emp->gender == 'Male' ? 'checked' : '' }}>Male
            <input type="radio" name="gender" value="Female" {{ $emp->gender == 'Female' ? 'checked' : '' }}>Female
        </div>

        <div>
            <label for="">Address</label>
            <textarea name="address" id="">{{$emp->address}}</textarea>
        </div>

        <input type="submit" value="Apply">

    </form>



    <h2>Important Information</h2>
    <form action="" method="post">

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
                <option value="D001" {{ $emp->Primary_Department_id == 'DM0001' ? 'selected' : '' }}>Human Resources
                </option>
                <option value="D002" {{ $emp->Primary_Department_id == 'DM0002' ? 'selected' : '' }}>IT</option>
                <option value="D003" {{ $emp->Primary_Department_id == 'DM0003' ? 'selected' : '' }}>Marketing</option>
                <option value="D003" {{ $emp->Primary_Department_id == 'DM0004' ? 'selected' : '' }}>Finance</option>
                <option value="D003" {{ $emp->Primary_Department_id == 'DM0005' ? 'selected' : '' }}>Operations</option>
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

        <input type="submit" value="Send Request">

    </form>
</body>

</html>