<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php echo $__env->make('HR.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
    <h2>Personal Information</h2>
    <form action="<?php echo e(route('HrUpdate', ['Employee' => $emp->idEmployee])); ?>" method="post">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div>
            <label for="">First Name</label>
            <input type="text" name="employee_Fname" value="<?php echo e($emp->Employee_Fname); ?>">
        </div>

        <div>
            <label for="">Last Name</label>
            <input type="text" name="employee_Lname" value="<?php echo e($emp->Employee_Lname); ?>">
        </div>

        <div>
            <label for="">Phone</label>
            <input type="text" name="phone" value="<?php echo e($emp->phone); ?>">
        </div>

        <div>
            <label for="">Email</label>
            <input type="text" name="email" value="<?php echo e($emp->email); ?>">
        </div>

        <div>
            <label>Gender</label>
            <input type="radio" name="gender" value="Male" <?php echo e($emp->gender == 'Male' ? 'checked' : ''); ?>>Male
            <input type="radio" name="gender" value="Female" <?php echo e($emp->gender == 'Female' ? 'checked' : ''); ?>>Female
        </div>

        <div>
            <label for="">Address</label>
            <textarea name="address" id=""><?php echo e($emp->address); ?></textarea>
        </div>

        <input type="submit" value="Apply">

    </form>



    <h2>Important Information</h2>
    <form action="" method="post">

        <div>
            <label>Role</label>
            <select name="role">
                <option value="">-- Select --</option>
                <option value="R001" <?php echo e($emp->idRole == 'R001' ? 'selected' : ''); ?>>IT</option>
                <option value="R002" <?php echo e($emp->idRole == 'R002' ? 'selected' : ''); ?>>TL</option>
                <option value="R003" <?php echo e($emp->idRole == 'R003' ? 'selected' : ''); ?>>MD</option>
                <option value="R004" <?php echo e($emp->idRole == 'R004' ? 'selected' : ''); ?>>EMP</option>
            </select>
        </div>


        <div>
            <label>Department</label>
            <select name="department">
                <option value="">-- Select --</option>
                <option value="D001" <?php echo e($emp->Primary_Department_id == 'DM0001' ? 'selected' : ''); ?>>Human Resources
                </option>
                <option value="D002" <?php echo e($emp->Primary_Department_id == 'DM0002' ? 'selected' : ''); ?>>IT</option>
                <option value="D003" <?php echo e($emp->Primary_Department_id == 'DM0003' ? 'selected' : ''); ?>>Marketing</option>
                <option value="D003" <?php echo e($emp->Primary_Department_id == 'DM0004' ? 'selected' : ''); ?>>Finance</option>
                <option value="D003" <?php echo e($emp->Primary_Department_id == 'DM0005' ? 'selected' : ''); ?>>Operations</option>
            </select>
        </div>


        <div>
            <label>Manager</label>
            <select name="manager">
                <option value="">-- Select --</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($manager->idEmployee); ?>" <?php echo e($emp->manager_id == $manager->idEmployee ? 'selected' : ''); ?>>
                        <?php echo e($manager->Employee_Fname); ?> <?php echo e($manager->Employee_Lname); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <input type="submit" value="Send Request">

    </form>
</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/HR/HrEdit.blade.php ENDPATH**/ ?>