<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Department Head Dashboard</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="main-content">

        <!-- =========================
             HEADER
        ========================== -->

        <header class="header-section">

            <h1>Department Dashboard</h1>

            <p>
                Overview of your department's employees and attendance.
            </p>

        </header>


        <!-- =========================
             STATISTICS
        ========================== -->

        <section class="stats-container">

            <!-- Total Employees -->
            <div class="stat-card">

                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Total Employees
                    </span>

                    <h2 class="stat-value">
                        <?php echo e($totalEmployee ?? 0); ?>

                    </h2>

                </div>

            </div>


            <!-- On Time -->
            <div class="stat-card">

                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        On Time Today
                    </span>

                    <h2 class="stat-value">
                        <?php echo e($onTimeToday ?? 0); ?>

                    </h2>

                </div>

            </div>


            <!-- Late -->
            <div class="stat-card">

                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Total Late
                    </span>

                    <h2 class="stat-value">
                        <?php echo e($totalLate ?? 0); ?>

                    </h2>

                </div>

            </div>


            <!-- Leave -->
            <div class="stat-card">

                <div class="icon-bg bg-purple">
                    <i class="fa-regular fa-calendar-xmark"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Leave
                    </span>

                    <h2 class="stat-value">
                        <?php echo e($leave ?? 0); ?>

                    </h2>

                </div>

            </div>

        </section>


        <!-- =========================
             ATTENDANCE FILTER
        ========================== -->

        <div class="filter-card">

            <!-- Search -->
            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    placeholder="Search Employee ID or Name"
                >

            </div>


            <!-- Date Filter -->
            <select class="filter-select">

                <option value="today">
                    Today
                </option>

                <option value="week">
                    This Week
                </option>

                <option value="month">
                    This Month
                </option>

            </select>


            <!-- Status Filter -->
            <select class="filter-select">

                <option value="">
                    All Statuses
                </option>

                <option value="on-time">
                    On Time
                </option>

                <option value="late">
                    Late
                </option>

                <option value="leave">
                    Leave
                </option>

                <option value="absent">
                    Absent
                </option>

            </select>

        </div>


        <!-- =========================
             ATTENDANCE TABLE
        ========================== -->

        <div class="table-card">

            <table class="attendance-table">

                <thead>

                    <tr>

                        <th>First Name</th>

                        <th>Last Name</th>

                        <th>Date</th>

                        <th>Clock In</th>

                        <th>Clock Out</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $attendances ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                        <tr>

                            <!-- Employee -->

                            <td class="emp-profile">

                             <?php echo e($row->employee->Employee_Fname); ?>


                            </td>


                            

                            <td class="text-muted">

                                <?php echo e($row->employee->Employee_Lname); ?>


                            </td>


                            <!-- Date -->

                            <td class="text-muted">

                                <?php echo e($row->Date->format('d/m/Y')); ?>


                            </td>


                            <!-- Clock In -->

                            <td>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($row->check_in_TIME): ?>

                                    <strong class="time-text">

                                        <?php echo e($row->check_in_TIME); ?>


                                    </strong>

                                <?php else: ?>

                                    -

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </td>


                            <!-- Clock Out -->

                            <td class="text-muted">

                                <?php echo e($row->check_out_TIME ?? '-'); ?>


                            </td>


                            <!-- Status -->

                            <td>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$row->check_in_TIME): ?>

                                    <span class="status-badge status-leave">
                                        Absent
                                    </span>

                                <?php elseif(
                                    \Carbon\Carbon::parse($row->check_in_TIME)->format('H:i') > '09:00'
                                ): ?>

                                    <span class="status-badge status-late">
                                        Late
                                    </span>

                                <?php else: ?>

                                    <span class="status-badge status-ontime">
                                        On Time
                                    </span>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </td>


                            <!-- Action -->

                            <td>

                                <a
                                    href="#"
                                    class="action-link"
                                >
                                    View profile
                                </a>

                            </td>

                        </tr>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        <tr>

                            <td
                                colspan="7"
                                style="text-align: center;"
                            >
                                No attendance data found.
                            </td>

                        </tr>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>

</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDEmployee.blade.php ENDPATH**/ ?>