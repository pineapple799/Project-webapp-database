<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nav Bar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/nav.css')); ?>">
</head>

<body>
    <nav>
        <h1>TeamLeader</h1>
        <p>Management Suite</p>
        <ul>
            <li><a href="<?php echo e(route('TLDashboard')); ?>">Dashboard</a></li>
            <li><a href="<?php echo e(route('TLmyProject')); ?>">My Projects</a></li>
            <li><a href="<?php echo e(route('TLassignTask')); ?>">Assign Task</a></li>
            <li><a href="<?php echo e(route('TLattendance')); ?>">Attendance</a></li>
            <li><a href="<?php echo e(route('TLLeaveSystem')); ?>">Leave</a></li>
        </ul>
        <div class="logout-container">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>
</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/TeamLeader/nav.blade.php ENDPATH**/ ?>