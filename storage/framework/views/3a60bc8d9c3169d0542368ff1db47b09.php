<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/TL.css')); ?>">
    <title>My Projects</title>

</head>

<body>
    <?php echo $__env->make('TeamLeader.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="main-content">
        <header class="header-section">
            <h1>My Projects</h1>
            <p>View your assigned projects, Status, and progress.</p>
        </header>

        <section class="stats-container">
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">In Progress</span>
                    <h2 class="stat-value"><?php echo e($In_progress_count); ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Pending</span>
                    <h2 class="stat-value"><?php echo e($Pending_count); ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-title">Completed</span>
                    <h2 class="stat-value"><?php echo e($Completed_count); ?></h2>
                </div>
            </div>
        </section>

        <header class="header-section">
            <h1>Details</h1>
        </header>

        <section class="stat-container">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $Projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->Status == 'In Progress' || $project->Status == 'Pending'): ?>
                    <div class="stat-card">
                        <a href="<?php echo e(route('TLaddTask', ['idProject' => $project['idProject']])); ?>">
                            <h2><?php echo e($project['Project_name']); ?></h2>
                            <h4>Project ID: <?php echo e($project['idProject']); ?></h4>
                            <p>Description : <?php echo e($project['Description']); ?></p>
                            <h5 class="
                                <?php if($project->Status == "Pending"): ?>
                                    Pending
                                <?php elseif($project->Status == "In Progress"): ?>
                                    In-progress
                                <?php else: ?>
                                    Completed
                                <?php endif; ?>
                            
                                "><?php echo e($project['Status']); ?></h5>
                        </a>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <h2>No Projects Found</h2>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    </main>
</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/TeamLeader/TLmyProject.blade.php ENDPATH**/ ?>