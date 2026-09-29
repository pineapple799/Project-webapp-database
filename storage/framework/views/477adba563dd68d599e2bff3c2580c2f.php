<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Department Head Dashboard</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">

</head>


<body>

    <?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <main class="main">


        <!-- =========================
             Top Bar
        ========================== -->

        <div class="topbar">

            <div class="crumb">

                <?php echo e(auth()->user()->department->Department_name ?? 'Department'); ?>


                / Dashboard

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
                Department Head Dashboard
            </h2>

            <p>
                Overview of your department's employees,
                attendance, teams, and work.
            </p>

        </div>



        <!-- =========================
             Dashboard Cards
        ========================== -->

        <div class="cards">


            <!-- Total Employees -->

            <div class="card">

                <div class="label">
                    Total Employees
                </div>

                <div class="value">
                    <?php echo e($totalEmployee); ?>

                </div>

                <div class="small">
                    Employees in your department
                </div>

            </div>



            <!-- On Time Today -->

            <div class="card">

                <div class="label">
                    On Time Today
                </div>

                <div class="value">
                    <?php echo e($onTimeToday); ?>

                </div>

                <div class="small">
                    Checked in before 09:00
                </div>

            </div>



            <!-- Late Today -->

            <div class="card">

                <div class="label">
                    Late Today
                </div>

                <div class="value">
                    <?php echo e($totalLate); ?>

                </div>

                <div class="small">
                    Checked in after 09:00
                </div>

            </div>



            <!-- Leave Requests -->

            <div class="card">

                <div class="label">
                    Leave Requests
                </div>

                <div class="value">
                    <?php echo e($leave); ?>

                </div>

                <div class="small">
                    Requests in department
                </div>

            </div>

        </div>



        <!-- =========================
             Search & Filter
        ========================== -->

        <form
            method="GET"
            action="<?php echo e(route('MDashboard')); ?>"
        >

            <div class="toolbar">


                <!-- Search Employee -->

                <input
                    type="text"
                    name="search"
                    value="<?php echo e($search ?? ''); ?>"
                    placeholder="Search by name, employee ID or email..."
                    autocomplete="off"
                >



                <!-- Attendance Status -->

                <select name="status">

                    <option
                        value="all"
                        <?php echo e(($status ?? 'all') == 'all' ? 'selected' : ''); ?>

                    >
                        All Status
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



                <!-- Clear Button -->

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                    !empty($search)
                    ||
                    ($status ?? 'all') !== 'all'
                ): ?>

                    <a
                        href="<?php echo e(route('MDashboard')); ?>"
                        class="btn gray"
                    >
                        Clear
                    </a>

                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>

        </form>



        <!-- =========================
             Attendance Table
        ========================== -->

        <div class="table-box">

            <table>


                <!-- Table Header -->

                <thead>

                    <tr>

                        <th>
                            EMPLOYEE
                        </th>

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

                        <th>
                            ACTION
                        </th>

                    </tr>

                </thead>



                <!-- Table Body -->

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


                            <!-- Employee -->

                            <td>

                                <?php echo e($attendance->employee->Employee_Fname ?? '-'); ?>


                                <?php echo e($attendance->employee->Employee_Lname ?? ''); ?>


                            </td>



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



                            <!-- Action -->

                            <td>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($attendance->employee): ?>

                                    <a
                                        class="link"
                                        href="<?php echo e(route(
                                            'MDEmployeeDetail',
                                            [
                                                'id' => $attendance->employee->idEmployee
                                            ]
                                        )); ?>"
                                    >
                                        View Details
                                    </a>

                                <?php else: ?>

                                    -

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </td>

                        </tr>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>


                        <!-- No Data -->

                        <tr>

                            <td colspan="6">

                                <div class="empty">

                                    No attendance data

                                </div>

                            </td>

                        </tr>


                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                </tbody>

            </table>

        </div>


    </main>

</body>

</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MdDashboard.blade.php ENDPATH**/ ?>