<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">
    <title>Employee Information</title>

</head>
<body>
    @include('MD.nav')
    <main class="main">
        <div class="topbar">
            <div class="crumb">
                Department Head / Employee Information
            </div>
            <div class="user">
                {{ auth()->user()->department->Department_name ?? '' }}
                {{ auth()->user()->Employee_Fname }}
                {{ auth()->user()->Employee_Lname }}
            </div>
        </div>
        <div class="employee-page">
            <div class="employee-header">
                <div class="employee-header-left">
                    <div class="employee-avatar">{{ strtoupper(substr($employee->Employee_Fname, 0, 1)) }}</div>
                    <div>
                        <h2>{{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}</h2>
                        <p>Employee Information</p>
                    </div>
                </div>
                <div class="employee-id">
                    ID: {{ $employee->idEmployee }}
                </div>
            </div>
            <div class="employee-content">
                <h3 class="info-title">Personal Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Employee ID</span>
                        <div class="info-value">{{ $employee->idEmployee }}</div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Role</span>
                        <div class="info-value">{{ $employee->role->Role_name ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">First Name</span>
                        <div class="info-value">{{ $employee->Employee_Fname }}</div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Last Name</span>
                        <div class="info-value">{{ $employee->Employee_Lname }}</div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <div class="info-value">{{ $employee->email ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone</span>
                        <div class="info-value">{{ $employee->phone ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Gender</span>
                        <div class="info-value">{{ $employee->Gender ?? '-' }}</div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Department</span>
                        <div class="info-value">{{ $employee->department->Department_name ?? '-' }}</div>
                    </div>
                    <div class="info-item full">
                        <span class="info-label">Address</span>
                        <div class="info-value address-box">{{ $employee->Address ?? '-' }}</div>
                    </div>
                </div>
                <div class="employee-actions">
                    <a href="{{ route('MDEmployee') }}"class="back-button">Back to Employees</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
