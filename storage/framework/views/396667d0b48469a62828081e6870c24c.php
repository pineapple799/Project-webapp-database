<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Details</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">
</head>

<body>

<?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<main class="main">

    <!-- =========================
         Topbar
    ========================== -->
    <div class="topbar">

        <div class="crumb">
            <?php echo e(auth()->user()->department->Department_name ?? 'Department'); ?>

            / Employee / Details
        </div>

        <div class="user">
            <?php echo e(auth()->user()->Employee_Fname ?? ''); ?>

            <?php echo e(auth()->user()->Employee_Lname ?? ''); ?>

        </div>

    </div>


    <!-- =========================
         Page Title
    ========================== -->
    <div class="page-title">

        <h2>
            Employee Details
        </h2>

        <p>
            Attendance information and work history of this employee.
        </p>

    </div>


    <!-- =========================
         Employee Information
    ========================== -->
    <div class="form-box">

        <p class="section-title">
            Employee Information
        </p>

        <div class="form-grid">

            <!-- Employee Name -->
            <div class="form-group">

                <label>
                    EMPLOYEE
                </label>

                <div class="info-value employee">

                    <?php echo e($employee->Employee_Fname); ?>

                    <?php echo e($employee->Employee_Lname); ?>


                </div>

            </div>


            <!-- Employee ID -->
            <div class="form-group">

                <label>
                    EMPLOYEE ID
                </label>

                <div class="info-value employee-id">

                    <?php echo e($employee->idEmployee); ?>


                </div>

            </div>


            <!-- Email -->
            <div class="form-group">

                <label>
                    EMAIL
                </label>

                <div class="info-value">

                    <?php echo e($employee->email); ?>


                </div>

            </div>


            <!-- Phone -->
            <div class="form-group">

                <label>
                    PHONE
                </label>

                <div class="info-value">

                    <?php echo e($employee->phone ?? '-'); ?>


                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         Attendance Period
    ========================== -->
    <div class="table-box attendance-period">

        <div class="period-content">

            <div class="period-info">

                <strong class="period-title">
                    Attendance Summary
                </strong>

                <p class="period-description">
                    Select the period you want to view.
                </p>

            </div>


            <div class="period-buttons">

                <a
                    href="<?php echo e(route('MDEmployeeDetail', [
                        'id' => $employee->idEmployee,
                        'period' => 'week'
                    ])); ?>"
                    class="btn"
                >
                    Week
                </a>

                <a
                    href="<?php echo e(route('MDEmployeeDetail', [
                        'id' => $employee->idEmployee,
                        'period' => 'month'
                    ])); ?>"
                    class="btn"
                >
                    Month
                </a>

                <a
                    href="<?php echo e(route('MDEmployeeDetail', [
                        'id' => $employee->idEmployee,
                        'period' => '6months'
                    ])); ?>"
                    class="btn"
                >
                    6 Months
                </a>

            </div>

        </div>

    </div>


    <!-- =========================
         Attendance Summary Cards
    ========================== -->
    <div class="cards">

        <!-- Present -->
        <div class="card">

            <div class="label">
                PRESENT
            </div>

            <div class="value">
                <?php echo e($totalPresent); ?>

            </div>

            <div class="small">
                Days attended
            </div>

        </div>


        <!-- Late -->
        <div class="card">

            <div class="label">
                LATE
            </div>

            <div class="value">
                <?php echo e($totalLate); ?>

            </div>

            <div class="small">
                Late check-ins
            </div>

        </div>


        <!-- Leave -->
        <div class="card">

            <div class="label">
                LEAVE
            </div>

            <div class="value">
                <?php echo e($totalLeave); ?>

            </div>

            <div class="small">
                Leave days
            </div>

        </div>


        <!-- Absent -->
        <div class="card">

            <div class="label">
                ABSENT
            </div>

            <div class="value">
                <?php echo e($totalAbsent); ?>

            </div>

            <div class="small">
                Absent days
            </div>

        </div>

    </div>


    <!-- =========================
         Attendance Table
    ========================== -->
    <div class="table-box">

        <table>

            <thead>

                <tr>

                    <th>
                        DATE
                    </th>

                    <th>
                        CHECK IN
                    </th>

                    <th>
                        CHECK OUT
                    </th>

                    <th>
                        STATUS
                    </th>

                </tr>

            </thead>


            <tbody>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                    <?php

                        if (!$attendance->check_in) {

                            $status = 'Absent';
                            $statusClass = 'red';

                        } elseif ($attendance->check_in <= '09:00:00') {

                            $status = 'On Time';
                            $statusClass = 'green';

                        } else {

                            $status = 'Late';
                            $statusClass = 'yellow';

                        }

                    ?>


                    <tr>

                        <!-- Date -->
                        <td>
                            <?php echo e(optional($attendance->Date)->format('d/m/Y')); ?>

                        </td>


                        <!-- Check In -->
                        <td>
                            <?php echo e($attendance->check_in ?? '-'); ?>

                        </td>


                        <!-- Check Out -->
                        <td>
                            <?php echo e($attendance->check_out ?? '-'); ?>

                        </td>


                        <!-- Status -->
                        <td>

                            <span class="status <?php echo e($statusClass); ?>">
                                <?php echo e($status); ?>

                            </span>

                        </td>

                    </tr>


                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <tr>

                        <td colspan="4">

                            <div class="empty">
                                No attendance data for this period.
                            </div>

                        </td>

                    </tr>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- =========================
         Back Button
    ========================== -->
    <div class="form-actions">

        <a
            class="btn gray"
            href="<?php echo e(route('MDashboard')); ?>"
        >
            Back to Employee
        </a>

    </div>

</main>

</body>
</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDEmployeeDetail.blade.php ENDPATH**/ ?>