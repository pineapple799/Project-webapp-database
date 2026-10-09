<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">

    <title>Employee Information</title>

    <style>
        .employee-page {
            width: 100%;
        }

        .employee-header {
            background: #fff;
            border: 1px solid #e5eaf0;
            border-radius: 14px;
            padding: 25px 28px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .employee-header-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .employee-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #eaf3ff;
            color: #2878dc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
        }

        .employee-header h2 {
            margin: 0 0 5px;
            color: #19385f;
            font-size: 24px;
        }

        .employee-header p {
            margin: 0;
            color: #8995a6;
            font-size: 13px;
        }

        .employee-id {
            background: #f4f7fb;
            color: #536175;
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 12px;
        }

        .employee-content {
            background: #fff;
            border: 1px solid #e5eaf0;
            border-radius: 14px;
            padding: 28px;
        }

        .info-title {
            color: #31445f;
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .info-item {
            border: 1px solid #e7ebf1;
            border-radius: 10px;
            padding: 16px 18px;
            background: #fafbfd;
        }

        .info-item.full {
            grid-column: 1 / -1;
        }

        .info-label {
            display: block;
            color: #8995a6;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .info-value {
            color: #31445f;
            font-size: 14px;
            font-weight: 500;
            min-height: 20px;
        }

        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #eaf3ff;
            color: #2878dc;
            font-size: 11px;
        }

        .address-box {
            min-height: 70px;
            line-height: 1.6;
        }

        .employee-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #edf0f4;
        }

        .back-button {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 8px;
            background: #eef1f5;
            color: #586579;
            font-size: 12px;
        }

        .back-button:hover {
            background: #e3e7ed;
        }

        @media (max-width: 700px) {
            .employee-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .info-item.full {
                grid-column: auto;
            }

            .employee-content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="main">

        <div class="topbar">
            <div class="crumb">
                Department Head / Employee Information
            </div>

            <div class="user">
                <?php echo e(auth()->user()->department->Department_name ?? ''); ?>

                <?php echo e(auth()->user()->Employee_Fname); ?>

                <?php echo e(auth()->user()->Employee_Lname); ?>

            </div>
        </div>

        <div class="employee-page">

            <!-- Employee Header -->
            <div class="employee-header">

                <div class="employee-header-left">

                    <div class="employee-avatar">
                        <?php echo e(strtoupper(substr($employee->Employee_Fname, 0, 1))); ?>

                    </div>

                    <div>
                        <h2>
                            <?php echo e($employee->Employee_Fname); ?>

                            <?php echo e($employee->Employee_Lname); ?>

                        </h2>

                        <p>
                            Employee Information
                        </p>
                    </div>

                </div>

                <div class="employee-id">
                    ID: <?php echo e($employee->idEmployee); ?>

                </div>

            </div>


            <!-- Employee Information -->
            <div class="employee-content">

                <h3 class="info-title">
                    Personal Information
                </h3>

                <div class="info-grid">

                    <!-- Employee ID -->
                    <div class="info-item">
                        <span class="info-label">
                            Employee ID
                        </span>

                        <div class="info-value">
                            <?php echo e($employee->idEmployee); ?>

                        </div>
                    </div>


                    <!-- Role -->
                    <div class="info-item">
                        <span class="info-label">
                            Role
                        </span>

                        <div class="info-value">

                            <span class="role-badge">
                                <?php echo e($employee->role->Role_name ?? '-'); ?>

                            </span>

                        </div>
                    </div>


                    <!-- First Name -->
                    <div class="info-item">
                        <span class="info-label">
                            First Name
                        </span>

                        <div class="info-value">
                            <?php echo e($employee->Employee_Fname); ?>

                        </div>
                    </div>


                    <!-- Last Name -->
                    <div class="info-item">
                        <span class="info-label">
                            Last Name
                        </span>

                        <div class="info-value">
                            <?php echo e($employee->Employee_Lname); ?>

                        </div>
                    </div>


                    <!-- Email -->
                    <div class="info-item">
                        <span class="info-label">
                            Email
                        </span>

                        <div class="info-value">
                            <?php echo e($employee->email ?? '-'); ?>

                        </div>
                    </div>


                    <!-- Phone -->
                    <div class="info-item">
                        <span class="info-label">
                            Phone
                        </span>

                        <div class="info-value">
                            <?php echo e($employee->phone ?? '-'); ?>

                        </div>
                    </div>


                    <!-- Gender -->
                    <div class="info-item">
                        <span class="info-label">
                            Gender
                        </span>

                        <div class="info-value">
                            <?php echo e($employee->Gender ?? '-'); ?>

                        </div>
                    </div>


                    <!-- Department -->
                    <div class="info-item">
                        <span class="info-label">
                            Department
                        </span>

                        <div class="info-value">
                            <?php echo e($employee->department->Department_name ?? '-'); ?>

                        </div>
                    </div>


                    <!-- Address -->
                    <div class="info-item full">

                        <span class="info-label">
                            Address
                        </span>

                        <div class="info-value address-box">
                            <?php echo e($employee->Address ?? '-'); ?>

                        </div>

                    </div>

                </div>


                <!-- Back -->
                <div class="employee-actions">

                    <a
                        href="<?php echo e(route('MDEmployee')); ?>"
                        class="back-button"
                    >
                         Back to Employees
                    </a>

                </div>

            </div>

        </div>

    </main>

</body>
</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views\MD\MDEmployeeInfo.blade.php ENDPATH**/ ?>