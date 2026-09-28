<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employees</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">

</head>


<body>

    <?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <main class="main">


        <!-- =========================
             TOP BAR
        ========================== -->

        <div class="topbar">

            <div class="crumb">
                <?php echo e(auth()->user()->department->Department_name ?? 'Department'); ?>

                / Employees
            </div>


            <div class="user">
                <?php echo e(auth()->user()->Employee_Fname ?? ''); ?>

                <?php echo e(auth()->user()->Employee_Lname ?? ''); ?>

            </div>

        </div>



        <!-- =========================
             PAGE TITLE
        ========================== -->

        <div class="page-title">

            <h2>
                Employees
            </h2>

            <p>
                View employees and their attendance status.
            </p>

        </div>



        <!-- =========================
             SEARCH + FILTER
        ========================== -->

        <form
            method="GET"
            action="<?php echo e(route('MDEmployee')); ?>"
        >

            <div class="toolbar">


                <!-- Search -->

                <input
                    type="text"
                    name="search"
                    value="<?php echo e($search ?? ''); ?>"
                    placeholder="Search Employee, Role or Email..."
                >


                <!-- Status -->

                <select name="status">

                    <option
                        value="all"
                        <?php echo e(($status ?? 'all') == 'all' ? 'selected' : ''); ?>

                    >
                        All
                    </option>


                    <option
                        value="on_time"
                        <?php echo e(($status ?? '') == 'on_time' ? 'selected' : ''); ?>

                    >
                        On Time
                    </option>


                    <option
                        value="late"
                        <?php echo e(($status ?? '') == 'late' ? 'selected' : ''); ?>

                    >
                        Late
                    </option>


                    <option
                        value="leave"
                        <?php echo e(($status ?? '') == 'leave' ? 'selected' : ''); ?>

                    >
                        Leave
                    </option>


                    <option
                        value="absent"
                        <?php echo e(($status ?? '') == 'absent' ? 'selected' : ''); ?>

                    >
                        Absent
                    </option>

                </select>


                <!-- Search Button -->

                <button
                    type="submit"
                    class="btn"
                >
                    Search
                </button>

            </div>

        </form>



        <!-- =========================
             EMPLOYEE TABLE
        ========================== -->

        <div class="table-box">

            <table>

                <thead>

                    <tr>

                        <th>
                            EMPLOYEE
                        </th>

                        <th>
                            ROLE / POSITION
                        </th>

                        <th>
                            EMAIL
                        </th>

                        <th>
                            PHONE
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            ACTION
                        </th>

                    </tr>

                </thead>


                <tbody>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>


                        <?php

                            /*
                             * ============================
                             * Attendance วันนี้
                             * ============================
                             */

                            $todayAttendance = $employee->attendances
                                ->filter(function ($attendance) {

                                    return
                                        \Carbon\Carbon::parse($attendance->Date)
                                            ->isToday()
                                        &&
                                        $attendance->check_in !== null;

                                })
                                ->first();



                            /*
                             * ============================
                             * Leave วันนี้
                             * ============================
                             */

                            $todayLeave = $employee->leaveRequests
                                ->filter(function ($leave) {

                                    return
                                        \Carbon\Carbon::parse($leave->start_date)
                                            ->startOfDay()
                                            <= today()->startOfDay()

                                        &&

                                        \Carbon\Carbon::parse($leave->end_date)
                                            ->startOfDay()
                                            >= today()->startOfDay();

                                })
                                ->first();



                            /*
                             * ============================
                             * Employee Status
                             * ============================
                             */

                            if ($todayLeave) {

                                $employeeStatus = 'Leave';

                            } elseif ($todayAttendance) {

                                if ($todayAttendance->check_in <= '09:00:00') {

                                    $employeeStatus = 'On Time';

                                } else {

                                    $employeeStatus = 'Late';

                                }

                            } else {

                                $employeeStatus = 'Absent';

                            }

                        ?>


                        <tr>


                            <!-- Employee -->

                            <td>

                                <?php echo e($employee->Employee_Fname ?? ''); ?>


                                <?php echo e($employee->Employee_Lname ?? ''); ?>


                            </td>



                            <!-- Role -->

                            <td>

                                <?php echo e($employee->role->idRole ?? '-'); ?>


                            </td>



                            <!-- Email -->

                            <td>

                                <?php echo e($employee->email ?? '-'); ?>


                            </td>



                            <!-- Phone -->

                            <td>

                                <?php echo e($employee->phone ?? '-'); ?>


                            </td>



                            <!-- Status -->

                            <td>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employeeStatus == 'On Time'): ?>

                                    <span class="status green">
                                        On Time
                                    </span>


                                <?php elseif($employeeStatus == 'Late'): ?>

                                    <span class="status yellow">
                                        Late
                                    </span>


                                <?php elseif($employeeStatus == 'Leave'): ?>

                                    <span class="status blue">
                                        Leave
                                    </span>


                                <?php else: ?>

                                    <span class="status red">
                                        Absent
                                    </span>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </td>



                            <!-- Action -->

                            <td>

                                <a
                                    class="link"
                                    href="<?php echo e(route('MDEmployeeInfo', $employee->idEmployee
                                    )); ?>"
                                >
                                    View Details
                                </a>

                            </td>


                        </tr>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        <tr>

                            <td colspan="6">

                                <div class="empty">
                                    No employees found.
                                </div>

                            </td>

                        </tr>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                </tbody>

            </table>

        </div>



        <!-- =========================
             PAGINATION
        ========================== -->

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employees->hasPages()): ?>

            <div class="pagination">

                <?php echo e($employees->withQueryString()->links()); ?>


            </div>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


    </main>


</body>

</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDEmployee.blade.php ENDPATH**/ ?>