<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Project Details</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">

</head>


<body>

    <?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <main class="main">


        <!-- TOP BAR -->

        <div class="topbar">

            <div class="crumb">

                <?php echo e(auth()->user()->department->Department_name ?? 'Department'); ?>


                / Projects / Details

            </div>


            <div class="user">

                <?php echo e(auth()->user()->Employee_Fname ?? ''); ?>


                <?php echo e(auth()->user()->Employee_Lname ?? ''); ?>


            </div>

        </div>



        <!-- PAGE TITLE -->

        <div class="page-title">

            <h2>
                <?php echo e($project->Project_name); ?>

            </h2>

            <p>
                Project details and project information.
            </p>

        </div>



        <!-- PROJECT INFORMATION -->

        <div class="cards">


            <div class="card">

                <div class="label">
                    PROJECT ID
                </div>

                <div class="value">
                    <?php echo e($project->idProject); ?>

                </div>

                <div class="small">
                    Project identifier
                </div>

            </div>



            <div class="card">

                <div class="label">
                    STATUS
                </div>

                <div class="value">

                    <?php echo e($project->Status ?? 'In Progress'); ?>


                </div>

                <div class="small">
                    Current project status
                </div>

            </div>



            <div class="card">

                <div class="label">
                    RESPONSIBLE
                </div>

                <div class="value">

                    <?php echo e($project->projectLeader->Employee_Fname ?? '-'); ?>


                    <?php echo e($project->projectLeader->Employee_Lname ?? ''); ?>


                </div>

                <div class="small">
                    Project responsible
                </div>

            </div>



            <div class="card">

                <div class="label">
                    DEADLINE
                </div>

                <div class="value">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->Deadline): ?>

                        <?php echo e(\Carbon\Carbon::parse($project->Deadline)->format('d/m/Y')); ?>


                    <?php else: ?>

                        -

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

                <div class="small">
                    Project deadline
                </div>

            </div>


        </div>



        <!-- PROJECT INFORMATION -->

        <div class="form-box">

            <div class="section-title">
                Project Information
            </div>


            <div class="form-grid">


                <div class="form-group">

                    <label>
                        Project Name
                    </label>

                    <input
                        type="text"
                        value="<?php echo e($project->Project_name); ?>"
                        readonly
                    >

                </div>



                <div class="form-group">

                    <label>
                        Project Type
                    </label>

                    <input
                        type="text"
                        value="<?php echo e($project->type_Project ?? '-'); ?>"
                        readonly
                    >

                </div>



                <div class="form-group full">

                    <label>
                        Description
                    </label>

                    <textarea readonly><?php echo e($project->Description ?? '-'); ?></textarea>

                </div>


            </div>

        </div>



        <br>



        <!-- TEAMS -->

        <div class="table-box">

            <div style="padding: 17px;">

                <div class="section-title">
                    Project Teams
                </div>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            TEAM
                        </th>

                        <th>
                            TEAM LEADER
                        </th>

                        <th>
                            RESPONSIBILITY
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $project->projectTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $projectTeam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                        <tr>

                            <td>

                                <?php echo e($projectTeam->team->TeamName ?? '-'); ?>


                            </td>


                            <td>

                                <?php echo e($projectTeam->team->leader->Employee_Fname ?? '-'); ?>


                                <?php echo e($projectTeam->team->leader->Employee_Lname ?? ''); ?>


                            </td>


                            <td>

                                <?php echo e($projectTeam->Responsibility_type ?? '-'); ?>


                            </td>

                        </tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        <tr>

                            <td colspan="3">

                                <div class="empty">
                                    No teams assigned to this project.
                                </div>

                            </td>

                        </tr>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </tbody>

            </table>

        </div>



        <br>



        <!-- TASKS -->

        <div class="table-box">

            <div style="padding: 17px;">

                <div class="section-title">
                    Project Tasks
                </div>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            TASK
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            WEIGHT
                        </th>

                        <th>
                            DESCRIPTION
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $project->tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                        <tr>

                            <td>
                                <?php echo e($task->Task_name ?? '-'); ?>

                            </td>

                            <td>

                                <span class="status blue">

                                    <?php echo e($task->Status ?? 'In Progress'); ?>


                                </span>

                            </td>

                            <td>
                                <?php echo e($task->Weight ?? '-'); ?>

                            </td>

                            <td>
                                <?php echo e($task->Description ?? '-'); ?>

                            </td>

                        </tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        <tr>

                            <td colspan="4">

                                <div class="empty">
                                    No tasks found.
                                </div>

                            </td>

                        </tr>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </tbody>

            </table>

        </div>



        <!-- BACK -->

        <div class="form-actions">

            <a
                href="<?php echo e(route('MDProject')); ?>"
                class="btn gray"
            >
                Back to Projects
            </a>

        </div>


    </main>


</body>

</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDProjectDetail.blade.php ENDPATH**/ ?>