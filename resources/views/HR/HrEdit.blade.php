<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/HR.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        .edit-page {
            width: 100%;
            min-width: 0;
        }

        .edit-page .header-section {
            margin-bottom: 30px;
        }

        .edit-page .header-section h1 {
            margin-bottom: 8px;
            font-size: 36px;
            font-weight: 800;
            color: #153594;
        }

        .edit-page .header-section p {
            color: #64748b;
            font-size: 15px;
            line-height: 1.6;
        }

        /* Employee form card */
        .edit-page .form {
            width: 100%;
            max-width: 900px;
            margin: 24px auto 40px;
            padding: 32px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .edit-page .form h2 {
            margin-bottom: 26px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
            color: #153594;
            font-size: 21px;
            font-weight: 700;
        }

        .edit-page .form form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .edit-page .form h2,
        .edit-page .form .full-width,
        .edit-page .form .form-actions {
            grid-column: 1 / -1;
        }

        .edit-page .form label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .edit-page .form input[type="text"],
        .edit-page .form input[type="email"],
        .edit-page .form select,
        .edit-page .form textarea {
            display: block;
            width: 100%;
            min-width: 0;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: #1e293b;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .edit-page .form input[type="text"]:focus,
        .edit-page .form input[type="email"]:focus,
        .edit-page .form select:focus,
        .edit-page .form textarea:focus {
            border-color: #4055bd;
            box-shadow: 0 0 0 3px rgba(64, 85, 189, 0.10);
        }

        .edit-page .form textarea {
            min-height: 100px;
            resize: vertical;
        }

        .edit-page .gender-options {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
            min-height: 44px;
        }

        .edit-page .gender-options label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            font-weight: 500;
            cursor: pointer;
        }

        .edit-page .gender-options input {
            accent-color: #4055bd;
        }

        .edit-page .form-actions {
            display: flex;
            justify-content: flex-end;
            padding-top: 8px;
        }

        .edit-page .submit-btn {
            min-width: 140px;
            padding: 12px 24px;
            border: none;
            border-radius: 9px;
            background: #4055bd;
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        .edit-page .submit-btn:hover {
            background: #30449f;
        }

        @media (max-width: 700px) {
            .edit-page .header-section h1 {
                font-size: 28px;
            }

            .edit-page .form {
                margin-top: 20px;
                padding: 22px 18px;
            }

            .edit-page .form form {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .edit-page .form h2,
            .edit-page .form .full-width,
            .edit-page .form .form-actions {
                grid-column: 1;
            }

            .edit-page .form-actions,
            .edit-page .submit-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    @include('HR.nav')

    <main class="main-content edit-page">

        <header class="header-section">
            <h1>Edit Employee</h1>
            <p>Update employee information and submit important changes for approval.</p>
        </header>

        @php $user = Auth::user(); @endphp

        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} {{ $user->role->Role_name }}</span>
            </div>
        </div>

        <section class="form">
            <form action="{{ route('HrUpdate', ['Employee' => $emp->idEmployee]) }}" method="POST">
                @csrf
                @method('PUT')

                <h2>Personal Information</h2>

                <div>
                    <label for="employee_Fname">Employee ID</label>
                    <input id="EmployeeId" type="text" name="EmployeeId"
                        value="{{  $emp->idEmployee }}" disabled>
                </div>

                <div>
                    <label for="employee_Fname">First Name</label>
                    <input id="employee_Fname" type="text" name="employee_Fname"
                        value="{{ old('employee_Fname', $emp->Employee_Fname) }}">
                </div>

                <div>
                    <label for="employee_Lname">Last Name</label>
                    <input id="employee_Lname" type="text" name="employee_Lname"
                        value="{{ old('employee_Lname', $emp->Employee_Lname) }}">
                </div>

                <div>
                    <label for="phone">Phone</label>
                    <input id="phone" type="text" name="phone"
                        value="{{ old('phone', $emp->phone) }}">
                </div>

                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email"
                        value="{{ old('email', $emp->email) }}">
                </div>

                <div>
                    <label>Gender</label>
                    <div class="gender-options">
                        <label>
                            <input type="radio" name="gender" value="Male"
                                {{ old('gender', $emp->Gender) == 'Male' ? 'checked' : '' }}>
                            Male
                        </label>

                        <label>
                            <input type="radio" name="gender" value="Female"
                                {{ old('gender', $emp->Gender) == 'Female' ? 'checked' : '' }}>
                            Female
                        </label>

                        <label>
                            <input type="radio" name="gender" value="Other"
                                {{ old('gender', $emp->Gender) == 'Other' ? 'checked' : '' }}>
                            Other
                        </label>
                    </div>
                </div>

                <div>
                    <label for="role">Role</label>
                    <select id="role" name="role">
                        <option value="">-- Select --</option>
                        <option value="R001" {{ old('role', $emp->idRole) == 'R001' ? 'selected' : '' }}>HR</option>
                        <option value="R002" {{ old('role', $emp->idRole) == 'R002' ? 'selected' : '' }}>TL</option>
                        <option value="R003" {{ old('role', $emp->idRole) == 'R003' ? 'selected' : '' }}>MD</option>
                        <option value="R004" {{ old('role', $emp->idRole) == 'R004' ? 'selected' : '' }}>EMP</option>
                    </select>
                </div>

                <div class="full-width">
                    <label for="address">Address</label>
                    <textarea id="address" name="address">{{ old('address', $emp->address) }}</textarea>
                </div>

                <div>
                    <label for="department">Department</label>
                    <select id="department" name="department">
                        <option value="">-- Select --</option>
                        <option value="DM0001" {{ old('department', $emp->Primary_Department_id) == 'DM0001' ? 'selected' : '' }}>Human Resources</option>
                        <option value="DM0002" {{ old('department', $emp->Primary_Department_id) == 'DM0002' ? 'selected' : '' }}>IT</option>
                        <option value="DM0003" {{ old('department', $emp->Primary_Department_id) == 'DM0003' ? 'selected' : '' }}>Marketing</option>
                        <option value="DM0004" {{ old('department', $emp->Primary_Department_id) == 'DM0004' ? 'selected' : '' }}>Finance</option>
                        <option value="DM0005" {{ old('department', $emp->Primary_Department_id) == 'DM0005' ? 'selected' : '' }}>Operations</option>
                    </select>
                </div>

                <div>
                    <label for="manager">Manager</label>
                    <select id="manager" name="manager">
                        <option value="">-- Select --</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->idEmployee }}"
                                {{ old('manager', $emp->manager_id) == $manager->idEmployee ? 'selected' : '' }}>
                                {{ $manager->Employee_Fname }} {{ $manager->Employee_Lname }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-btn">
                        <i class="fa-solid fa-check"></i> Apply Changes
                    </button>
                </div>
            </form>
        </section>

    </main>
</body>
</html>
