<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/emptak.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/emp.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>My Tasks</title>
</head>
<body>
    <?php echo $__env->make('Emp.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="emp-main">
        <div class="dashboard-header">
            <h1>My Tasks</h1>
            <p>Review assigned tasks, update their progress, and submit completed work to the team leader for systematic review.</p>
        </div>

        
        <div class="task-stats-grid">
            <div class="task-stat-card">
                <div class="task-stat-label">All tasks under your supervision</div>
                <div class="task-stat-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                <div class="task-stat-value"><?php echo e($Tasks->count()); ?> <span>tasks</span></div>
            </div>
            <div class="task-stat-card">
                <div class="task-stat-label">In Progress</div>
                <div class="task-stat-icon"><i class="fa-solid fa-spinner"></i></div>
                <div class="task-stat-value"><?php echo e($pendingCount); ?> <span>tasks</span></div>
            </div>
            <div class="task-stat-card">
                <div class="task-stat-label">Submitted</div>
                <div class="task-stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="task-stat-value"><?php echo e($submittedCount); ?> <span>tasks</span></div>
            </div>
            <div class="task-stat-card">
                <div class="task-stat-label">Approved</div>
                <div class="task-stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                <div class="task-stat-value"><?php echo e($approvedCount); ?> <span>tasks</span></div>
            </div>
        </div>

        
        <div class="task-filter-bar">
            <div class="task-filter-tabs">
                <a href="<?php echo e(request()->url()); ?>" class="task-filter-tab <?php echo e(request('status') ? '' : 'active'); ?>">All</a>
                <a href="?status=Pending" class="task-filter-tab <?php echo e(request('status') == 'Pending' ? 'active' : ''); ?>">In Progress (<?php echo e($pendingCount); ?>)</a>
                <a href="?status=Submitted" class="task-filter-tab <?php echo e(request('status') == 'Submitted' ? 'active' : ''); ?>">Submitted (<?php echo e($submittedCount); ?>)</a>
                <a href="?status=Approved" class="task-filter-tab <?php echo e(request('status') == 'Approved' ? 'active' : ''); ?>">Approved (<?php echo e($approvedCount); ?>)</a>
            </div>
        </div>

        
        <div class="task-list-header">
            <h3>All assigned work</h3>
            <span class="task-list-count"><?php echo e($Tasks->count()); ?> assigned</span>
        </div>

        <div class="task-cards-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $Tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $TaskAssign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="task-card-full">
                    <span class="task-card-badge">
                        <i class="fa-solid fa-rotate"></i>
                        <?php echo e($TaskAssign->task->Status === 'Pending' ? 'In Progress' : $TaskAssign->task->Status); ?>

                    </span>
                    <h4><?php echo e($TaskAssign->task->NameTask ?? 'No task'); ?></h4>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="task-card-desc">No tasks found.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </main>
</body>
</html><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\resources\views/Emp/EmpTasks.blade.php ENDPATH**/ ?>