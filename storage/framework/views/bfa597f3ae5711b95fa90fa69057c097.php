<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/HR.css')); ?>">

</head>
<body>
    <?php echo $__env->make('HR.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">
        <header class="header-section">
            <h1>Add Employee</h1>
            <p>Fill in the information below to register a new employee in the system.</p>
        </header>

        <div class="form">
        <form method="POST" action="<?php echo e(route('employees.store')); ?>">
            <?php echo csrf_field(); ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                <div class="error-box"><?php echo e(session('error')); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <h2>Personal Information</h2>
            <div class="">
                <label>First Name</label>
                <input type="text" name="employee_Fname" value="<?php echo e(old('employee_Fname')); ?>">
            </div>
            <div class="">
                <label>Last Name</label>
                <input type="text" name="employee_Lname" value="<?php echo e(old('employee_Lname')); ?>">
            </div>
            <div class="">
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo e(old('phone')); ?>">
            </div>
            <div class="">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>">
            </div>
            <div class="">
                <label>Gender</label>
                <div>
                    <input type="radio" name="gender" value="Male" <?php echo e(old('gender') == 'Male' ? 'checked' : ''); ?>>Male
                    <input type="radio" name="gender" value="Female" <?php echo e(old('gender') == 'Female' ? 'checked' : ''); ?>>Female
                    <input type="radio" name="gender" value="Other" <?php echo e(old('gender') == 'Other' ? 'checked' : ''); ?>>Other
                </div>
            </div>
            <div class="">
                <label>Address</label>
                <textarea name="address"><?php echo e(old('address')); ?></textarea>
            </div>
            <div class="">
                <label>Card ID</label>
                <input type="text" name="card_id" value="<?php echo e(old('card_id')); ?>">
            </div>

            <h2>Organization Information</h2>
            <div class="">
                <label>Role</label>
                <select name="idRole" required>
                    <option value="">--- Select Role ---</option>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($role->idRole); ?>"
                            <?php echo e(old('idRole') == $role->idRole ? 'selected' : ''); ?>>
                            <?php echo e($role->Role_name); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <div class="">
                <label>Department</label>
                <select name="Primary_Department_id">
                    <option value="">--- Select Department ---</option>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($department->idDepartment); ?>"
                            <?php echo e(old('Primary_Department_id') == $department->idDepartment ? 'selected' : ''); ?>>
                            <?php echo e($department->DepartmentName); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <div class="">
                <label>Team</label>
                <select name="idTeam">
                    <option value="">--- Select Team---</option>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($team->idTeam); ?>"
                            <?php echo e(old('idTeam') == $team->idTeam ? 'selected' : ''); ?>>
                            <?php echo e($team->TeamName); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <div class="">
                <label>Manager</label>
                <select name="manager_id">
                    <option value="">--- Select Manager ---</option>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($manager->idEmployee); ?>"
                            <?php echo e(old('manager_id') == $manager->idEmployee ? 'selected' : ''); ?>>
                            <?php echo e($manager->Employee_Fname); ?> <?php echo e($manager->Employee_Lname); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <h2>Account</h2>
            <div class="">
                <label>Password</label>
                <input type="password" name="password">
            </div>
            <div>
                <input type="submit" value="Add Employee">
            </div>
        </form>
        </div>
    </div>
</body>
</html><?php /**PATH D:\Laravel\it02\resources\views/HR/addEmp.blade.php ENDPATH**/ ?>