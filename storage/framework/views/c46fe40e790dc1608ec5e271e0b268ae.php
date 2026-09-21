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
    <div class="form">
        <form method="POST" action="<?php echo e(route('employees.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                <?php echo e(session('error')); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <h2>Personal Information</h2>
            <div class="form-row1">
                <label>First Name</label>
                <input type="text" name="employee_Fname" value="<?php echo e(old('employee_Fname')); ?>">
            </div>
            <div class="form-row1">
                <label>Last Name</label>
                <input type="text" name="employee_Lname" value="<?php echo e(old('employee_Lname')); ?>">
            </div>
            <div class="form-row1">
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo e(old('phone')); ?>">
            </div>
            <div class="form-row1">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>">
            </div>
            <div class="form-row">
                <label>Gender</label><br>
                <input type="radio" name="gender" value="Male" <?php echo e(old('gender') == 'Male' ? 'checked' : ''); ?>>Male
                <input type="radio" name="gender" value="Female" <?php echo e(old('gender') == 'Female' ? 'checked' : ''); ?>>Female
                <input type="radio" name="gender" value="Other" <?php echo e(old('gender') == 'Other' ? 'checked' : ''); ?>>Other
            </div>
            <div class="form-row2">
                <label>Address</label>
                <textarea name="address"><?php echo e(old('address')); ?></textarea>
            </div>
            <div class="form-row2">
                <label>Card ID</label>
                <input type="text" name="card_id" value="<?php echo e(old('card_id')); ?>">
            </div>

            <h2>Organization Information</h2>
            <div class="form-row2">
                <label>Role</label>
                <select name="idRole">
                    <option value="">--- Select ---</option>
                    <option value="R001" <?php echo e(old('idRole') == 'R001' ? 'selected' : ''); ?>>Human Resources</option>
                    <option value="R002" <?php echo e(old('idRole') == 'R002' ? 'selected' : ''); ?>>TeamLeader</option>
                    <option value="R003" <?php echo e(old('idRole') == 'R003' ? 'selected' : ''); ?>>Managing Director</option>
                    <option value="R004" <?php echo e(old('idRole') == 'R004' ? 'selected' : ''); ?>>Employee</option>
                </select>
            </div>
            <div class="form-row2">
                <label>Department</label>
                <input type="text" name="primary_department" value="<?php echo e(old('primary_department')); ?>">
            </div>
            <div class="form-row2">
                <label>Team</label>
                <select name="idTeam">
                    <option value="">--- Select ---</option>
                    <option value="TEM001" <?php echo e(old('idTeam') == 'TEM001' ? 'selected' : ''); ?>>IT Development Team</option>
                    <option value="TEM002" <?php echo e(old('idTeam') == 'TEM002' ? 'selected' : ''); ?>>Marketing Team</option>
                    <option value="TEM003" <?php echo e(old('idTeam') == 'TEM003' ? 'selected' : ''); ?>>Finance Team</option>
                    <option value="TEM004" <?php echo e(old('idTeam') == 'TEM004' ? 'selected' : ''); ?>>Operations Team</option>
                    <option value="TEM005" <?php echo e(old('idTeam') == 'TEM005' ? 'selected' : ''); ?>>HR Support Team</option>
                </select>
            </div>
            <div class="form-row1">
                <label>Manager</label>
                <select name="manager">
                    <option value="">--- Select Manager ---</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($manager->idEmployee); ?>" <?php echo e(old('manager') == $manager->idEmployee ? 'selected' : ''); ?>>
                            <?php echo e($manager->Employee_Fname); ?> <?php echo e($manager->Employee_Lname); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <h2>Account</h2>
            <div class="form-row1">
                <label>Password</label>
                <input type="password" name="password">
            </div>
            <div>
                <input type="submit" value="Add Employee">
            </div>
        </form>
    </div>
</body>
</html><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\resources\views/HR/addEmp.blade.php ENDPATH**/ ?>