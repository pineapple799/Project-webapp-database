<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/emp.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"rel="stylesheet">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Employee Attendance</title>
</head>
<body>
    <?php echo $__env->make('Emp.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="emp-main">

    <div class="dashboard-header">
        <h1 class="">Attendance Dashboard</h1>
        <p>Attendance Overview, Assigned Tasks, And Leave History</p>
    </div>

    <div class="dashboard-grid">

        <section class="dashboard-card attendance-card">

            <div class="card-header">
                <div class="card-title">
                    <div class="card-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>

                    <h2>Attendance History</h2>
                </div>
            </div>

            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $Attendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $atten): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td><?php echo e($atten->Date); ?></td>
                            <td><?php echo e($atten->check_in ?? '-'); ?></td>
                            <td><?php echo e($atten->check_out ?? '-'); ?></td>
                            <td>
                                <span class="attendance-status normal">
                                    Normal
                                </span>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>

        </section>


        <section class="dashboard-card task-card">

            <div class="card-header">
                <div class="card-title">
                    <div class="card-icon">
                        <i class="fa-regular fa-clipboard"></i>
                    </div>

                    <h2>Assigned Tasks</h2>
                </div>
            </div>

            <div class="task-list">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $TaskAssigned; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $TaskAssigns): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                    <div class="task-item">

                        <div class="task-top">

                            <h3>
                                <?php echo e($TaskAssigns->task->NameTask ?? 'No task'); ?>

                            </h3>

                            

                        </div>

                        <div class="task-bottom">

                            <?php
                                $daysLeft = \Carbon\Carbon::parse($TaskAssigns->task->EndDate)->diffInDays(now(), false);
                                // diffInDays(now(), false) is negative if EndDate is in the future
                                if ($daysLeft >= 0) {
                                    $dueClass = 'due-urgent';   // overdue or due today
                                } elseif ($daysLeft >= -2) {
                                    $dueClass = 'due-warning';  // due within 2 days
                                } else {
                                    $dueClass = 'due-normal';   // plenty of time
                                }
                            ?>

                            <span class="task-due <?php echo e($dueClass); ?>">
                                <i class="fa-regular fa-clock"></i>
                                <?php echo e(\Carbon\Carbon::parse($TaskAssigns->task->EndDate)->format('d M')); ?>

                            </span>

                            <span class="task-status in-progress">
                                <?php echo e($TaskAssigns->task->Status ?? 'No status'); ?>

                            </span>
                        </div>

                    </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            </div>

        </section>

    </div>


    <section class="dashboard-card leave-card-dashboard">

        <div class="card-header">

            <div class="card-title">

                <div class="card-icon">
                    <i class="fa-regular fa-calendar-days"></i>
                </div>

                <h2>Leave History</h2>

            </div>

            <a href="<?php echo e(route('LeaveSystem')); ?>" class="see-all">
                See All <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <div class="leave-content">

            <div class="leave-list">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $LeaveRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                    <div class="leave-item">

                        <div class="leave-item-header">

                            <strong>
                                <?php echo e($Leave->reason); ?>

                            </strong>

                            <span class="leave-status leave-status-pending">
                                <?php echo e($Leave->Status); ?>

                            </span>

                        </div>

                        <div class="leave-date">
                            <?php echo e($Leave->start_date); ?> - <?php echo e($Leave->end_date); ?>

                        </div>

                        <div class="leave-reason">
                            <?php echo e($Leave->reason); ?>

                        </div>

                    </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            </div>


            <div class="leave-balance">

                <h3>Leave Balance</h3>

                <p>2026 Calendar</p>

                <div class="balance-number">
                    7
                    <span>/ 15 Days</span>
                </div>

            </div>

        </div>

    </section>

</main>

</body>

</html><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\resources\views/Emp/EmpAttendance.blade.php ENDPATH**/ ?>