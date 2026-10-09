<nav class="sidebar">
    <div class="brand">
        <h1>Department<br>Manager</h1>
        <p>Management Suite</p>
    </div>

    <div class="menu">
        <a href="<?php echo e(route('MDashboard')); ?>">Dashboard</a>
        <a href="<?php echo e(route('MDEmployee')); ?>">Employee</a>
        <a href="<?php echo e(route('MDTeam')); ?>">Team</a>
        <a href="<?php echo e(route('MDProject')); ?>">Project</a>
        <a href="<?php echo e(route('MDAttendance')); ?>">Attendance</a>
        <a href="<?php echo e(route('MDLeave')); ?>">Leave</a>
        <a href="<?php echo e(route('MDLeaveApprovals')); ?>">Leave Approvals</a>
    </div>

    <div class="logout-box">
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit">Logout</button>
        </form>
    </div>
</nav>
<?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views\MD\nav.blade.php ENDPATH**/ ?>