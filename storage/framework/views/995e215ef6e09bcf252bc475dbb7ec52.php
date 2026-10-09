<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/HR.css')); ?>">

    <script>
        function toggleFilter() {
            const filterBox = document.getElementById('filterBox');

            if (filterBox.style.display === 'none' || filterBox.style.display === '') {
                filterBox.style.display = 'block';
            } else {
                filterBox.style.display = 'none';
            }
        }
    </script>

</head>

<body>
    <?php echo $__env->make('HR.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="main-content">

        <header class="header-section">
            <h1>Edit Dashboard</h1>
            <p>Update the information below to edit the employee's details.</p>
        </header>

        
        <section class="stats-container">

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">All Employee</span>
                    <h2 class="stat-value"><?php echo e($emps->count()); ?>lists</h2>
                </div>
            </div>

        </section>

        
        <div class="table-card">

            <div class="table-header">
                <h2>Request</h2>

                <button class="filter-btn" type="button" onclick="toggleFilter()">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button>
            </div>
        </div>
        <div class="table-card">
            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Manager</th>
                        <th>Edit</th>
                    </tr>
                </thead>


                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $emps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td class="emp-profile">
                                <?php echo e($emp->Employee_Fname); ?> <?php echo e($emp->Employee_Lname); ?>

                            </td>
                            <td class="text-muted"><?php echo e($emp->email); ?></td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($emp->idRole == "R001"): ?>
                                <td class="text-muted">HR</td>
                            <?php elseif($emp->idRole == "R002"): ?>
                                <td class="text-muted">TL</td>
                            <?php elseif($emp->idRole == "R003"): ?>
                                <td class="text-muted">MD</td>
                            <?php else: ?>
                                <td class="text-muted">EMP</td>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($emp->Primary_Department_id == "DM0001"): ?>
                                <td class="text-muted">Human Resources</td>
                            <?php elseif($emp->Primary_Department_id == "DM0002"): ?>
                                <td class="text-muted">IT</td>
                            <?php elseif($emp->Primary_Department_id == "DM0003"): ?>
                                <td class="text-muted">Marketing</td>
                            <?php elseif($emp->Primary_Department_id == "DM0004"): ?>
                                <td class="text-muted">Finance</td>
                            <?php else: ?>
                                <td class="text-muted">Operations</td>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                            <td class="text-muted"><?php echo e($emp->manager_Fname); ?> <?php echo e($emp->manager_Lname); ?></td>

                            <td>
                                <a href="<?php echo e(route('HrEdit', ['Employee' => $emp->idEmployee])); ?>">
                                    <button type="button">Edit</button>
                                </a>
                            </td>



                        </tr>




                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="5" class="text-muted">ไม่มีข้อมูล</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>

            </table>

        </div>
        </div>
    </main>

</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/HR/HrEditDashboard.blade.php ENDPATH**/ ?>