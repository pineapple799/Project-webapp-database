<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/Hrdashboard.css')); ?>">


    <title>Document</title>
</head>

<body>
    <?php echo $__env->make('TeamLeader.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="main-content">

        <header class="header-section">
            <h1>Team Leader Dashboard</h1>
            <br>
            <h2>Attendance Overview</h2>
            <br>
        </header>

        
        <section class="stats-container">
            

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">All Member</span>
                    <h2 class="stat-value"><?php echo e($member_all_count); ?> lists</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">On-Time Day</span>
                    <h2 class="stat-value"><?php echo e($member_today_count); ?> lists</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total Late</span>
                    <h2 class="stat-value"><?php echo e($member_late_count); ?> lists</h2>
                </div>
            </div>

        </section>
        <br>
        <h2>Current Team Status View All</h2>
        <div class="table-card">
            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $members_today; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td class="emp-profile">
                                <?php echo e($member->employee->Employee_Fname); ?>

                                <?php echo e($member->employee->Employee_Lname); ?>

                            </td>

                            <td><?php echo e(\Carbon\Carbon::parse($member->employee->attendances->first()?->Date ?? '-')->format('d M Y')); ?></td>
                            
                            <td><?php echo e($member->employee->attendances->first()?->check_in ?? '-'); ?></td>
                            <td><?php echo e($member->employee->attendances->first()?->check_out ?? '-'); ?></td>
                            
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($member->employee->attendances->first()?->check_in >= '09:00:00'): ?>
                                <td>Late</td>
                            <?php else: ?>
                                <td>On-Time</td>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            


                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="3">ไม่มีข้อมูล</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>

            </table>

        </div>
        </div>
    </main>

</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/TeamLeader/TLDashboard.blade.php ENDPATH**/ ?>