<nav class="emp-nav">
    <h1>Employee</h1>
    <p class="nav-subtitle">Employee Services</p>
    <ul>
        <li>
            <a href="<?php echo e(route('EmpAttendance')); ?>" class="<?php echo e(request()->is('attendance') ? 'active' : ''); ?>">
                <i class="fa-solid fa-clock"></i> Attendance
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('EmpDashboard')); ?>" class="<?php echo e(request()->is('dashboard') ? 'active' : ''); ?>">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('EmpTask')); ?>" class="<?php echo e(request()->is('tasks') ? 'active' : ''); ?>">
                <i class="fa-solid fa-clipboard-list"></i> Tasks
            </a>
        </li>
        <li>
            <a href="<?php echo e(route('LeaveSystem')); ?>" class="<?php echo e(request()->routeIs('LeaveSystem') ? 'active' : ''); ?>">
                <i class="fa-regular fa-calendar-xmark"></i> Leave
            </a>
        </li>
    </ul>
    <div class="logout-container">
        <form action="<?php echo e(url('/logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>
</nav><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\resources\views/Emp/nav.blade.php ENDPATH**/ ?>