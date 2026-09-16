<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <!-- <link rel="stylesheet" href="<?php echo e(asset('css/Hrdashboard.css')); ?>"> -->

</head>

<body>
    <?php echo $__env->make('HR.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <h1 class="header">Add Employee</h1>
    <hr>

    <button type="button"><a href="<?php echo e(route('HrDashboard')); ?>">Back</a></button>

    <div class="form">
        <form method="POST" action="<?php echo e(route('employees.store')); ?>">
            <?php echo csrf_field(); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                <?php echo e(session('error')); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="form-row1">
                <label>First Name</label>
                <input type="text" name="employee_Fname">
            </div>

            <div class="form-row1">
                <label>Last Name</label>
                <input type="text" name="employee_Lname">
            </div>

            <div class="form-row1">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>

            <div class="form-row1">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="form-row1">
                <label>Password</label>
                <input type="password" name="password">
            </div>

            <div class="form-row1">
                <label>Manager</label>
                <input type="text" name="manager">
            </div>

            <div class="form-row1">
                <label>Department</label>
                <input type="text" name="primary_department">
            </div>

            <div class="form-row">
                <label>Gender</label><br>
                <input type="radio" name="gender" id="" value="Male">Male
                <input type="radio" name="gender" id="" value="Female">Female
                <input type="radio" name="gender" id="" value="Other">Other
            </div>

            <div class="form-row2">
                <label>Address</label>
                <textarea name="address"></textarea>
            </div>

            <div class="form-row2">
                <label>Card ID</label>
                <input type="text" name="card_id">
            </div>

            <div class="form-row2">
                <label>Role</label>
                <select name="idRole" id="">
                    <option value="">--- Select ---</option>
                    <option value="R001">Human Resources</option>
                    <option value="R002">TeamLeader</option>
                    <option value="R003">Managing Director</option>
                    <option value="R004">Employee</option>
                </select>
            </div>

            <div class="form-row2">
                <label>Team</label>
                <select name="idTeam" id="">
                    <option value="">--- Select ---</option>
                    <option value="TEM001">IT Development Team</option>
                    <option value="TEM002">Marketing Team</option>
                    <option value="TEM003">Finance Team</option>
                    <option value="TEM004">Operations Team</option>
                    <option value="TEM005">HR Support Team</option>
                </select>
            </div>

            <div>
                <input type="submit" value="Add Employee"></input>
            </div>

        </form>
    </div>

    <div class="logout">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit">Log out</button>
        </form>
    </div>

</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/HR/addEmp.blade.php ENDPATH**/ ?>