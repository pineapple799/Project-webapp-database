<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Overview</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/Hrdashboard.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php echo $__env->make('HR.HRnav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="main-content">
        <h1>Profile Overview</h1>
        <p>Manage your organizational information and personal details.</p>

        
        <div class="card-box profile-header">
            <div class="profile-header-left">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($avatar)): ?>
                    <img src="<?php echo e($avatar); ?>" alt="Avatar" class="avatar-img avatar-lg">
                <?php else: ?>
                    <div class="avatar-initials avatar-lg"><?php echo e($initials); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div>
                    <h2 class="profile-header-name"><?php echo e($employee->Employee_Fname); ?> <?php echo e($employee->Employee_Lname); ?></h2>
                    <p class="profile-header-id"><i class="fa-solid fa-briefcase"></i> <?php echo e($employee->idEmployee); ?></p>
                </div>
            </div>

            <a href="<?php echo e(route('HrEdit', ['Employee' => $employee->idEmployee])); ?>" class="btn-outline"><i class="fa-solid fa-pen"></i> Edit</a>
        </div>

        <div class="profile-grid">

            <div class="card-box profile-card personal-info">
                <h3><span class="icon-badge icon-badge-blue"><i class="fa-solid fa-user"></i></span> Personal Information</h3>
                <hr>
                <div class="info-grid">
                    <div>
                        <span class="info-label">FULL NAME</span>
                        <p class="info-value"><?php echo e($employee->Employee_Fname); ?> <?php echo e($employee->Employee_Lname); ?></p>
                    </div>
                    <div>
                        <span class="info-label">GENDER</span>
                        <p class="info-value"><?php echo e($employee->gender); ?></p>
                    </div>
                    <div>
                        <span class="info-label">NATIONAL ID NUMBER</span>
                        <p class="info-value"><?php echo e($employee->card_id ?? 'Not Provided'); ?></p>
                    </div>
                    <div>
                        <span class="info-label">PHONE NUMBER</span>
                        <p class="info-value"><?php echo e($employee->phone); ?></p>
                    </div>
                    <div class="info-full">
                        <span class="info-label">EMAIL ADDRESS</span>
                        <p class="info-value"><?php echo e($employee->email); ?></p>
                    </div>
                    <div class="info-full">
                        <span class="info-label">RESIDENTIAL ADDRESS</span>
                        <p class="info-value"><?php echo e($employee->address); ?></p>
                    </div>
                </div>
            </div>

            <div class="profile-right-col">
                <div class="card-box profile-right-col">
                    <h3><span class="icon-badge icon-badge-purple"> <i class="fa-solid fa-building"></i></span>Employment Details</h3>
                    <hr>
                    <div class="info-grid">
                        <div>
                            <span class="info-label">DEPARTMENT</span>
                            <p class="info-value"><?php echo e($employee->department?->DepartmentName ?? 'No Department'); ?></p>
                        </div>
                        <div>
                            <span class="info-label">POSITION</span>
                            <p class="info-value"><?php echo e($employee->role?->Role_name ?? 'No Position'); ?></p>
                        </div>
                    </div>
                </div>
        </div>
    </main>
</body>
</html><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\resources\views/HR/HrProfileOverviewEmployee.blade.php ENDPATH**/ ?>