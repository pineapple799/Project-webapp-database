<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/hrdashboard.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/nav.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php echo $__env->make('partials.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="main-content">
        <header class="header-section">
            <h1>HR Dashboard</h1>
            <p>Overview and detailed employee attendence history.</p>
        </header>

        <section class="stats-container">
            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total Employees</span>
                    <h2 class="stat-value"><?php echo e($totalEmployee ?? '1,245'); ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">On Time Today</span>
                    <h2 class="stat-value"><?php echo e($onTimeToday ?? '1,180'); ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total Late</span>
                    <h2 class="stat-value"><?php echo e($totalLate ?? '42'); ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon-bg bg-purple">
                    <i class="fa-regular fa-calendar-xmark"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Absent/Leave</span>
                    <h2 class="stat-value"><?php echo e($leave ?? '23'); ?></h2>
                </div>
            </div>
        </section>

        
        <div class="filter-card">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search Employee ID or Name">
            </div>
            <select class="filter-select">
                <option value="">All Departments</option>
            </select>
            <select class="filter-select">
                <option value="today">Today</option>
            </select>
            <select class="filter-select">
                <option value="">All Statuses</option>
            </select>
        </div>

        
        <div class="table-card">
            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="emp-profile">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($row['avatar'])): ?>
                                <img src="<?php echo e($row['avatar']); ?>" alt="Avatar" class="avatar-img">
                            <?php else: ?>
                                <div class="avatar-initials"><?php echo e($row['initials']); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="emp-name"><?php echo e($row['name']); ?></span>
                        </td>
                        <td class="text-muted"><?php echo e($row['emp_id']); ?></td>
                        <td class="text-muted"><?php echo e($row['date']); ?></td>
                        <td><strong class="time-text"><?php echo e($row['clock_in']); ?></strong></td>
                        <td class="text-muted"><?php echo e($row['clock_out']); ?></td>
                        <td>
                            <span class="status-badge <?php echo e($row['status_class']); ?>">
                                <?php echo e($row['status']); ?>

                            </span>
                        </td>
                        <td><a href="#" class="action-link">View profile</a></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="pagination-container">
            <div class="pagination-info">Showing 1 to 10 of 1,245 entries</div>
            <div class="pagination-buttons">
                <button class="page-btn" disabled><i class="fa-solid fa-angle-left"></i></button>
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">3</button>
                <span class="page-dots">...</span>
                <button class="page-btn">125</button>
                <button class="page-btn"><i class="fa-solid fa-angle-right"></i></button>
            </div>
        </div>
    </main>
</body>
</html><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\resources\views/hrdashboard.blade.php ENDPATH**/ ?>