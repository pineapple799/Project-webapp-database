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
        <h1>HR</h1>
        <p>Management Suite</p>
        <ul>
            <li><a href="<?php echo e(route('HrDashboard')); ?>">Dashboard</a></li>
            <li><a href="<?php echo e(route('addEmp')); ?>">Add Employee</a></li>
            <li><a href="<?php echo e(route('HrManagement')); ?>">Leave Request</a></li>
            <li><a href="<?php echo e(route('HrEditDashboard')); ?>">Edit Employee</a></li>
        </ul>
        <div class="logout-container">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>
</body>

</html><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\resources\views/HR/nav.blade.php ENDPATH**/ ?>