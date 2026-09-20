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
            <h1>Department Head Dashboard</h1>

            <p>
                Overview of your department's teams and projects.
            </p>
        </header>


        <!-- =========================
             STATISTICS
        ========================== -->

        <section class="stats-container">

            <!-- Teams -->
            <div class="stat-card">

                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-people-group"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Teams
                    </span>

                    <h2 class="stat-value">
                        <?php echo e($totalteam); ?>

                    </h2>

                </div>

            </div>


            <!-- Projects -->
            <div class="stat-card">

                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Projects
                    </span>

                    <h2 class="stat-value">
                        <?php echo e($totalProject ?? 0); ?>

                    </h2>

                </div>

            </div>

        </section>



        <section class="table-card">

            <div class="table-header">

                <div>
                </div>

            </div>


            <div class="table-wrapper">

                <table class="attendance-table">

                    <thead>

                        <tr>

                            <th>Team</th>

                            <th>Project</th>

                            <th>Process</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                            <tr>

                                <td>
                                    <?php echo e($project->Team->TeamName ?? '-'); ?>

                                </td>

                                <td>
                                    <?php echo e($project->Project->Project_name ?? '-'); ?>

                                </td>

                                <td>

                                    <span class="status-badge status-ontime">
                                        <?php echo e($project->Project->Process ?? '-'); ?>

                                    </span>

                                </td>
                                <td>
                                    //รอเพิ่ม status
                                </td>

                                <td>

                                    <a href="#" class="action-link">
                                        View
                                    </a>

                                </td>

                            </tr>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                            <tr>

                                <td colspan="4" style="text-align:center;">

                                    No team or project data found.

                                </td>

                            </tr>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


    </main>

</body>

</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDTeam.blade.php ENDPATH**/ ?>