<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Team Details</title>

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


                / Teams / Details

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
                <?php echo e($team->TeamName); ?>

            </h2>

            <p>
                Team details and team members.
            </p>

        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="alert"><?php echo e(session('success')); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="team-detail-actions">
            <a class="btn" href="<?php echo e(route('MDTeamEdit', $team->idTeam)); ?>">Edit Team</a>
            <form method="POST" action="<?php echo e(route('MDTeamDelete', $team->idTeam)); ?>" onsubmit="return confirm('Delete this team? Its member and project links will also be removed from active lists.')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button class="btn btn-danger" type="submit">Delete Team</button>
            </form>
        </div>



        <!-- =========================
             TEAM INFORMATION
        ========================== -->

        <div class="cards">


            <!-- Team ID -->

            <div class="card">

                <div class="label">
                    TEAM ID
                </div>

                <div class="value">
                    <?php echo e($team->idTeam); ?>

                </div>

                <div class="small">
                    Team identifier
                </div>

            </div>



            <!-- Team Leader -->

            <div class="card">

                <div class="label">
                    TEAM LEADER
                </div>

                <div class="value">

                    <?php echo e($team->leader->Employee_Fname ?? '-'); ?>


                    <?php echo e($team->leader->Employee_Lname ?? ''); ?>


                </div>

                <div class="small">
                    Team leader
                </div>

            </div>



            <!-- Members -->

            <div class="card">

                <div class="label">
                    MEMBERS
                </div>

                <div class="value">
                    <?php echo e($team->members->count()); ?>

                </div>

                <div class="small">
                    Team members
                </div>

            </div>



            <!-- Projects -->

            <div class="card">

                <div class="label">
                    PROJECTS
                </div>

                <div class="value">
                    <?php echo e($team->projectTeams->count()); ?>

                </div>

                <div class="small">
                    Assigned projects
                </div>

            </div>


        </div>



        <!-- =========================
             TEAM MEMBERS
        ========================== -->

        <div class="table-box">


            <div style="padding: 17px;">

                <div class="section-title">

                    Team Members

                </div>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            EMPLOYEE
                        </th>

                        <th>
                            EMPLOYEE ID
                        </th>

                        <th>
                            EMAIL
                        </th>

                        <th>
                            PHONE
                        </th>

                        <th>
                            ROLE
                        </th>

                    </tr>

                </thead>


                <tbody>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $team->members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>


                        <tr>

                            <td>

                                <?php echo e($member->employee->Employee_Fname ?? '-'); ?>


                                <?php echo e($member->employee->Employee_Lname ?? ''); ?>


                            </td>


                            <td>

                                <?php echo e($member->employee->idEmployee ?? '-'); ?>


                            </td>


                            <td>

                                <?php echo e($member->employee->email ?? '-'); ?>


                            </td>


                            <td>

                                <?php echo e($member->employee->phone ?? '-'); ?>


                            </td>


                            <td>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($member->Is_primary): ?>

                                    <span class="status blue">
                                        Team Leader
                                    </span>

                                <?php else: ?>

                                    <span class="status green">
                                        Member
                                    </span>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </td>

                        </tr>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>


                        <tr>

                            <td colspan="5">

                                <div class="empty">

                                    No team members found.

                                </div>

                            </td>

                        </tr>


                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                </tbody>

            </table>

        </div>



        <!-- =========================
             PROJECTS
        ========================== -->

        <br>


        <div class="table-box">


            <div style="padding: 17px;">

                <div class="section-title">

                    Team Projects

                </div>

            </div>


            <table>

                <thead>

                    <tr>

                        <th>
                            PROJECT
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            TYPE
                        </th>

                        <th>
                            DEADLINE
                        </th>

                        <th>
                            RESPONSIBILITY
                        </th>

                    </tr>

                </thead>


                <tbody>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $team->projectTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $projectTeam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>


                        <tr>


                            <td>

                                <?php echo e($projectTeam->project->Project_name ?? '-'); ?>


                            </td>


                            <td>

                                <?php

                                    $projectStatus =
                                        $projectTeam->project->Status ?? '';

                                ?>


                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projectStatus == 'Completed'): ?>

                                    <span class="status green">
                                        Completed
                                    </span>

                                <?php elseif($projectStatus == 'Review'): ?>

                                    <span class="status yellow">
                                        Review
                                    </span>

                                <?php else: ?>

                                    <span class="status blue">
                                        <?php echo e($projectStatus ?: 'In Progress'); ?>

                                    </span>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </td>


                            <td>

                                <?php echo e($projectTeam->project->type_Project ?? '-'); ?>


                            </td>


                            <td>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projectTeam->project?->Deadline): ?>

                                    <?php echo e(\Carbon\Carbon::parse(
                                        $projectTeam->project->Deadline
                                    )->format('d/m/Y')); ?>


                                <?php else: ?>

                                    -

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            </td>


                            <td>

                                <?php echo e($projectTeam->Responsibility_type ?? '-'); ?>


                            </td>


                        </tr>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>


                        <tr>

                            <td colspan="5">

                                <div class="empty">

                                    No projects assigned to this team.

                                </div>

                            </td>

                        </tr>


                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                </tbody>

            </table>

        </div>



        <!-- =========================
             BACK BUTTON
        ========================== -->

        <div class="form-actions">

            <a
                href="<?php echo e(route('MDTeam')); ?>"
                class="btn gray"
            >
                Back to Teams
            </a>

        </div>


    </main>

</body>

</html>
<?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views\MD\MDTeamDetail.blade.php ENDPATH**/ ?>