<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Overview</title>
    <link rel="stylesheet" href="{{ asset('css/Hrdashboard.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    @include('HR.nav')
    <main class="main-content">
        
        <div class="header-section">
            <h1 style="color: #153594;">Profile Overview</h1>
        <p>Manage your organizational information and personal details.</p>

        </div>

        @php $user = Auth::user(); @endphp
        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · {{ $user->role->Role_name }}</span>
            </div>
        </div>
        {{-- Profile Header --}}
        <div class="card-box profile-header">
            <div class="profile-header-left">
                <div class="avatar-initials avatar-lg">{{ $initials }}</div>

                <div>
                    <h2 class="profile-header-name">{{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}</h2>
                    <p class="profile-header-id"><i class="fa-solid fa-briefcase"></i> {{ $employee->idEmployee }}</p>
                </div>
            </div>

            <a href="{{ route('HrEdit', ['Employee' => $employee->idEmployee]) }}" class="btn-outline"><i class="fa-solid fa-pen"></i> Edit</a>
        </div>

        <div class="profile-grid">

            <div class="card-box profile-card personal-info">
                <h3><span class="icon-badge icon-badge-blue"><i class="fa-solid fa-user"></i></span> Personal Information</h3>
                <hr>
                <div class="info-grid">
                    <div>
                        <span class="info-label">FULL NAME</span>
                        <p class="info-value">{{ $employee->Employee_Fname }} {{ $employee->Employee_Lname }}</p>
                    </div>
                    <div>
                        <span class="info-label">GENDER</span>
                        <p class="info-value">{{ $employee->Gender }}</p>
                    </div>
                    <div>
                        <span class="info-label">NATIONAL ID NUMBER</span>
                        <p class="info-value">{{ $employee->card_id ?? 'Not Provided' }}</p>
                    </div>
                    <div>
                        <span class="info-label">PHONE NUMBER</span>
                        <p class="info-value">{{ $employee->phone }}</p>
                    </div>
                    <div class="info-full">
                        <span class="info-label">EMAIL ADDRESS</span>
                        <p class="info-value">{{ $employee->email }}</p>
                    </div>
                    <div class="info-full">
                        <span class="info-label">RESIDENTIAL ADDRESS</span>
                        <p class="info-value">{{ $employee->address }}</p>
                    </div>
                </div>
            </div>

            
            <div class="profile-right-col">
                <div class="card-box profile-card employment-card">
                    <h3>
                        <span class="icon-badge icon-badge-purple">
                            <i class="fa-solid fa-building"></i>
                        </span>
                        Employment Details
                    </h3>
                    <hr>

                    <div class="info-grid">
                        <div>
                            <span class="info-label">DEPARTMENT</span>
                            <p class="info-value">
                                {{ $employee->department?->DepartmentName ?? 'No Department' }}
                            </p>
                        </div>

                        <div>
                            <span class="info-label">POSITION</span>
                            <p class="info-value">
                                {{ $employee->role?->Role_name ?? 'No Position' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
</body>
</html>