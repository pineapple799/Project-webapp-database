<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">
</head>
<body>
<?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main class="main">
    <div class="topbar">
        <div class="crumb"><?php echo e(auth()->user()->department->Department_name ?? 'Department'); ?> / Dashboard</div>
        <div class="user"><?php echo e(auth()->user()->Employee_Fname ?? ''); ?>  <?php echo e(auth()->user()->Employee_Lname ?? ''); ?></div>
    </div>
    <div class="page-title"><h2>Projects</h2><p>Overview and tracking of all active projects under your department.</p></div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="cards">
        <div class="card"><div class="label">Total Projects</div><div class="value"><?php echo e($totalProject); ?></div></div>
        <div class="card"><div class="label">In Progress</div><div class="value"><?php echo e($inProgress); ?></div></div>
        <div class="card"><div class="label">Under Review / Due</div><div class="value"><?php echo e($underReview); ?></div></div>
        <div class="card"><div class="label">Completed</div><div class="value"><?php echo e($completed); ?></div></div>
    </div>

    <form
    action="<?php echo e(route('MDProject')); ?>"
    method="GET"
    class="toolbar"
>

    <input
        type="text"
        name="search"
        value="<?php echo e($search); ?>"
        placeholder="Search Project Name, Code or Lead..."
    >

    <select name="status">

        <option value="">
            All Status
        </option>

        <option
            value="In Progress"
            <?php echo e($status == 'In Progress' ? 'selected' : ''); ?>

        >
            In Progress
        </option>

        <option
            value="Review"
            <?php echo e($status == 'Review' ? 'selected' : ''); ?>

        >
            Review
        </option>

        <option
            value="Completed"
            <?php echo e($status == 'Completed' ? 'selected' : ''); ?>

        >
            Completed
        </option>

    </select>

    <button
        type="submit"
        class="btn"
    >
        Search
    </button>

    <a
        href="<?php echo e(route('MDCreateProject')); ?>"
        class="btn"
    >
        + Add Project
    </a>

</form>

    <div class="table-box">
        <table>
            <thead><tr><th>PROJECT</th><th>CODE</th><th>RESPONSIBLE</th><th>TEAM</th><th>DEADLINE</th><th>STATUS</th><th>ACTION</th></tr></thead>
            <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr>
                    <td><strong><?php echo e($project->Project_name); ?></strong><br><span class="link"><?php echo e($project->type_Project ?? '-'); ?></span></td>
                    <td><?php echo e($project->idProject); ?></td>
                    <td><?php echo e($project->responsible->Employee_Fname ?? '-'); ?> <?php echo e($project->responsible->Employee_Lname ?? ''); ?></td>
                    <td><?php echo e($project->projectTeams->pluck('team.TeamName')->filter()->join(', ') ?: '-'); ?></td>
                    <td><?php echo e($project->deadline_display); ?></td>
                    <td><span class="status <?php echo e($project->Status === 'Completed' ? 'green' : ($project->Status === 'Review' ? 'yellow' : 'blue')); ?>"><?php echo e($project->Status ?? 'In Progress'); ?></span></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <a class="link" href="<?php echo e(route('MDProjectDetail', $project->idProject)); ?>">View Details</a>
                            <form method="POST" action="<?php echo e(route('MDProjectDelete', $project->idProject)); ?>" onsubmit="return confirm('Delete this project and its related team and task records?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="link" style="border:0;background:none;color:#c54a4a;cursor:pointer;padding:0;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr><td colspan="7"><div class="empty">No projects found</div></td></tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($projects instanceof \Illuminate\Pagination\LengthAwarePaginator): ?>
            <div class="pagination"><?php echo e($projects->withQueryString()->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</main>
</body>
</html>
<?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDProject.blade.php ENDPATH**/ ?>