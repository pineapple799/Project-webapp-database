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


        <!-- SUCCESS -->

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>

            <div class="alert">

                <?php echo e(session('success')); ?>


            </div>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


        <!-- PAGE TITLE -->

        <div class="page-title">

            <h2>
                <?php echo e($project->Project_name); ?>

            </h2>

            <p>
                Project details
            </p>

        </div>


        <!-- PROJECT SUMMARY -->

        <div class="cards">

            <div class="card">

                <div class="label">
                    PROJECT ID
                </div>

                <div class="value">
                    <?php echo e($project->idProject); ?>

                </div>

            </div>


            <div class="card">

                <div class="label">
                    STATUS
                </div>

                <div class="value">
                    <?php echo e($project->Status ?? 'In Progress'); ?>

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

            </div>


            <div class="card">

                <div class="label">
                    DEADLINE
                </div>

                <div class="value">

                    <?php echo e($deadlineDisplay); ?>


                </div>

            </div>

        </div>


        <!-- PROJECT INFORMATION -->

        <div class="form-box">

    <p class="section-title">
        Project Information
    </p>

    <div class="form-grid">

        <!-- Project Name -->
        <div class="form-group">

            <label>
                PROJECT NAME
            </label>

            <div class="info-value">

                <?php echo e($project->Project_name); ?>


            </div>

        </div>


        <!-- Project Type -->
        <div class="form-group">

            <label>
                PROJECT TYPE
            </label>

            <div class="info-value">

                <?php echo e($project->type_Project ?? '-'); ?>


            </div>

        </div>


        <!-- Status -->
        <div class="form-group">

            <label>
                STATUS
            </label>

            <div class="info-value">

                <?php echo e($project->Status ?? '-'); ?>


            </div>

        </div>


        <!-- Deadline -->
        <div class="form-group">

            <label>
                DEADLINE
            </label>

            <div class="info-value">

                <?php echo e($project->Deadline ?? '-'); ?>


            </div>

        </div>


        <!-- Description -->
        <div class="form-group full">

            <label>
                DESCRIPTION
            </label>

            <div class="info-value">

                <?php echo e($project->Description ?? '-'); ?>


            </div>

        </div>

    </div>

</div>


        <!-- UPDATE PROJECT -->

        <details>

            <summary class="btn">
                Update Project
            </summary>


            <br>


            <div class="form-box" id="edit-project">

    <p class="section-title">
        Update Project
    </p>

    <form
        action="<?php echo e(route('MDProjectUpdate', $project->idProject)); ?>"
        method="POST"
    >

        <?php echo csrf_field(); ?>

        <div class="form-grid">

            <!-- Project Name -->
            <div class="form-group">

                <label>
                    PROJECT NAME
                </label>

                <input
                    type="text"
                    name="Project_name"
                    value="<?php echo e(old('Project_name', $project->Project_name)); ?>"
                    class="info-value"
                >

            </div>


            <!-- Project Type -->
            <div class="form-group">

                <label>
                    PROJECT TYPE
                </label>

                <input
                    type="text"
                    name="type_Project"
                    value="<?php echo e(old('type_Project', $project->type_Project)); ?>"
                    class="info-value"
                >

            </div>


            <!-- Status -->
            <div class="form-group">

                <label>
                    STATUS
                </label>

                <select
                    name="Status"
                    class="info-value"
                >

                    <option
                        value="In Progress"
                        <?php echo e(old('Status', $project->Status) == 'In Progress' ? 'selected' : ''); ?>

                    >
                        In Progress
                    </option>

                    <option
                        value="Review"
                        <?php echo e(old('Status', $project->Status) == 'Review' ? 'selected' : ''); ?>

                    >
                        Review
                    </option>

                    <option
                        value="Completed"
                        <?php echo e(old('Status', $project->Status) == 'Completed' ? 'selected' : ''); ?>

                    >
                        Completed
                    </option>

                </select>

            </div>


            <!-- Deadline -->
            <div class="form-group">

                <label>
                    DEADLINE
                </label>

                <input
                    type="date"
                    name="Deadline"
                    value="<?php echo e(old('Deadline', $project->Deadline)); ?>"
                    min="<?php echo e($project->Deadline && $project->Deadline->lt(today()) ? $project->Deadline->toDateString() : today()->toDateString()); ?>"
                    class="info-value"
                >

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['Deadline'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>


            <!-- Responsible -->
            <div class="form-group">

                <label>
                    RESPONSIBLE
                </label>

                <select
                    name="ProjectleaderByEmployee"
                    class="info-value"
                >

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                        <option
                            value="<?php echo e($employee->idEmployee); ?>"
                            <?php echo e(old('ProjectleaderByEmployee', $project->ProjectleaderByEmployee_idEmployee) == $employee->idEmployee ? 'selected' : ''); ?>

                        >

                            <?php echo e($employee->Employee_Fname); ?>

                            <?php echo e($employee->Employee_Lname); ?>


                        </option>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                </select>

            </div>


            <!-- Main Team -->
            <div class="form-group">

                <label>
                    MAIN TEAM
                </label>

                <select
                    name="Team_idTeam"
                    class="info-value"
                >

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                        <option
                            value="<?php echo e($team->idTeam); ?>"
                            <?php echo e(old('Team_idTeam', $currentTeam->Team_idTeam ?? '') == $team->idTeam ? 'selected' : ''); ?>

                        >

                            <?php echo e($team->TeamName); ?>


                        </option>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                </select>

            </div>


            <!-- Description -->
            <div class="form-group full">

                <label>
                    DESCRIPTION
                </label>

                <textarea
                    name="Description"
                    class="info-value"
                ><?php echo e(old('Description', $project->Description)); ?></textarea>

            </div>

        </div>


        <!-- Update Button -->
        <div class="form-actions">

            <button
                type="submit"
                class="btn"
            >
                Update Project
            </button>

        </div>

    </form>

</div>

                </form>

            </div>

        </details>


        <br>


        <!-- TEAMS -->

         <!-- PROJECT TEAMS -->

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



        <!-- PROJECT TASKS -->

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

</html>
<?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDProjectDetail.blade.php ENDPATH**/ ?>