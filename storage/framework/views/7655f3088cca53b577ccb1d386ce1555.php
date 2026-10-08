<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="<?php echo e(asset('css/TL.css')); ?>">
    <title>Team Leader Dashboard</title>
</head>

<body>
    <?php echo $__env->make('TeamLeader.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="main-content">
        <header class="header-section">
            <h1>Team Leader Dashboard</h1>
            <h2>Attendance Overview</h2>
        </header>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session("success")): ?>    
            <div class="flash-success">
                <?php echo e(session("success")); ?>

            </div>
        <?php elseif(session("error")): ?>
            <div class="flash-error">
                <?php echo e(session("error")); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


        <section class="stats-container">
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">All Members</span>
                    <h2 class="stat-value"><?php echo e($member_all_count); ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">On-Time Today</span>
                    <h2 class="stat-value"><?php echo e($member_today_count); ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Total Late</span>
                    <h2 class="stat-value"><?php echo e($member_late_count); ?></h2>
                </div>
            </div>
        </section>
        <section>
            <div class="section-title">
                <h2>Current Team Status</h2>
            </div>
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
                            <?php
                                $attendance = $member->employee->attendances->first();
                            ?>
                            <tr>
                                <td class="emp-profile">
                                    <?php echo e($member->employee->Employee_Fname); ?>

                                    <?php echo e($member->employee->Employee_Lname); ?>

                                </td>
                                <td>
                                    <?php echo e($attendance?->Date ? \Carbon\Carbon::parse($attendance->Date)->format('d M Y') : '-'); ?>

                                </td>
                                <td class="time-text">
                                    <?php echo e($attendance?->check_in ?? '-'); ?>

                                </td>
                                <td class="time-text">
                                    <?php echo e($attendance?->check_out ?? '-'); ?>

                                </td>
                                <td>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$attendance): ?>
                                        <span class="Status-badge Status-leave">No Data</span>
                                    <?php elseif($attendance->check_in >= '09:00:00'): ?>
                                        <span class="Status-badge Status-late">Late</span>
                                    <?php else: ?>
                                        <span class="Status-badge Status-ontime">On-Time</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">ไม่มีข้อมูล</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <div class="section-title">
            <h2>Project Process</h2>
        </div>

        <form method="GET" class="filter-card">
            <select class="filter-select" name="status" onchange="this.form.submit()">
                <option value="All">All</option>
                <option value="In Progress" <?php if(request('status') == 'In Progress'): echo 'selected'; endif; ?>>In Progress</option>
                <option value="Completed" <?php if(request('status') == 'Completed'): echo 'selected'; endif; ?>>Completed</option>
            </select>
        </form>
        
        <section class="stat-container">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $Projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="stat-card project-card">
                    <div class="project-header">
                        <h2><?php echo e($project['Project_name']); ?></h2>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project['Status'] === 'Completed'): ?>
                            <span class="project-Status Status-completed">
                                <?php echo e($project['Status']); ?>

                            </span>
                        <?php elseif($project['Status'] === 'In Progress'): ?>
                            <span class="project-Status Status-progress">
                                <?php echo e($project['Status']); ?>

                            </span>
                        <?php else: ?>
                            <span class="project-Status Status-pending">
                                <?php echo e($project['Status']); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="project-details">
                        <p><strong>Project ID:</strong><?php echo e($project['idProject']); ?></p>
                        <p><strong>Description:</strong><?php echo e($project['Description']); ?></p>
                        <p><strong>Deadline:</strong><?php echo e($project['Deadline']); ?></p>
                    </div>

                    <?php
                        $totalWeight = $project->tasks->sum('Weight');
                        $completedWeight = $project->tasks->where('Status', 'Completed')->sum('Weight');
                        $progress = $totalWeight > 0 ? round(($completedWeight / $totalWeight) * 100, 2): 0;
                    ?>

                    <div class="progress">
                        
                        <div class="progress-bar" role="progressbar" style="width:<?php echo e($progress); ?>%;"
                            aria-valuenow="<?php echo e($progress); ?>%" aria-valuemin="0" aria-valuemax="100">
                            <?php echo e($progress); ?>%
                        </div>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <h2>No Projects Found</h2>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    </main>
</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/TeamLeader/TLDashboard.blade.php ENDPATH**/ ?>