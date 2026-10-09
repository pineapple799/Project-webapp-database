<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">
</head>
<body>
<?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main class="main">
    <div class="topbar">
        <div class="crumb"><?php echo e(auth()->user()->department->Department_name ?? 'Department'); ?> / Dashboard</div>
        <div class="user"><?php echo e(auth()->user()->Employee_Fname ?? ''); ?>  <?php echo e(auth()->user()->Employee_Lname ?? ''); ?></div>
    </div>
    <div class="page-title"><h2>Team</h2><p>Overview and structure of teams under your department.</p></div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="cards">
        <div class="card"><div class="label">Total Teams</div><div class="value"><?php echo e($totalteam); ?></div></div>
        <div class="card"><div class="label">Total Members</div><div class="value"><?php echo e($totalMembers); ?></div></div>
        <div class="card"><div class="label">Active Projects</div><div class="value"><?php echo e($totalProject); ?></div></div>
        <div class="card"><div class="label">Team Leaders</div><div class="value"><?php echo e($totalLeaders); ?></div></div>
    </div>

    <form class="toolbar" method="GET">
        <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Search Team ID, Name, or Lead...">
        <button class="btn" type="submit">Search</button>
        <a class="btn" href="<?php echo e(route('MDCreateTeam')); ?>">+ Add Team</a>
    </form>

    <div class="table-box">
        <table class="team-table">
            <thead><tr><th>TEAM NAME</th><th>LEAD</th><th>MEMBERS</th><th>ACTIVE PROJECTS</th><th>STATUS</th><th>ACTION</th></tr></thead>
            <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr>
                    <td><strong><?php echo e($team->TeamName); ?></strong><br><span class="link"><?php echo e($team->idTeam); ?></span></td>
                    <td><?php echo e($team->leader->Employee_Fname ?? '-'); ?> <?php echo e($team->leader->Employee_Lname ?? ''); ?></td>
                    <td><?php echo e($team->members_count); ?> members</td>
                    <td><?php echo e($team->project_teams_count); ?> projects</td>
                    <td><span class="status green">Active</span></td>
                    <td>
                        <div class="team-actions">
                            <a class="team-action team-action-edit" href="<?php echo e(route('MDTeamEdit', $team->idTeam)); ?>">Edit</a>
                            <a class="team-action team-action-details" href="<?php echo e(route('MDTeamDetail', $team->idTeam)); ?>">View Details</a>
                            <form method="POST" action="<?php echo e(route('MDTeamDelete', $team->idTeam)); ?>" onsubmit="return confirm('Delete this team? Its member and project links will also be removed from active lists.')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="team-action team-action-delete" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr><td colspan="6"><div class="empty">No teams found</div></td></tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($teams instanceof \Illuminate\Pagination\LengthAwarePaginator): ?>
            <div class="pagination"><?php echo e($teams->withQueryString()->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</main>
</body>
</html>
<?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDTeam.blade.php ENDPATH**/ ?>