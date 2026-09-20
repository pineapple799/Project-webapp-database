<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nav Bar</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/nav.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav>
        <h1>Department Manager</h1>
        <p>Management Suite</p>
        <ul>
            <li><a href="<?php echo e(route('MDashboard')); ?>">Dashboard</a></li>
            <li><a href="<?php echo e(route('MDEmployee')); ?>">Employee</a></li>
             <li><a href="<?php echo e(route('MDTeam')); ?>">Team/Project</a></li>
            <li><a href="<?php echo e(route('MDLeave')); ?>">Leave Request</a></li>
        </ul>
        <div class="logout-container">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>
</body>

</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/nav.blade.php ENDPATH**/ ?>