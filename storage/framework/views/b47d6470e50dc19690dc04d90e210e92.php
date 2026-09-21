<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/Hrdashboard.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php echo $__env->make('HR.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <p><?php echo e(session('success')); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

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

        
        <form method="GET" class="filter-card">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" id="search-input" value="<?php echo e(request('search')); ?>" placeholder="Search Employee ID or Name">
            </div>
            <select class="filter-select" name="department" onchange="this.form.submit()">
                <option value="">All Departments</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($dept->idDepartment); ?>" <?php if(request('department') == $dept->idDepartment): echo 'selected'; endif; ?>>
                        <?php echo e($dept->DepartmentName); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
            <select class="filter-select" name="date_filter" onchange="this.form.submit()">
                <option value="today" <?php if(request('date_filter', 'today') == 'today'): echo 'selected'; endif; ?>>Today</option>
                <option value="yesterday" <?php if(request('date_filter') == 'yesterday'): echo 'selected'; endif; ?>>Yesterday</option>
            </select>
            <select class="filter-select" name="status" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="On-time" <?php if(request('status') == 'On-time'): echo 'selected'; endif; ?>>On-time</option>
                <option value="Late" <?php if(request('status') == 'Late'): echo 'selected'; endif; ?>>Late</option>
                <option value="Leave" <?php if(request('status') == 'Leave'): echo 'selected'; endif; ?>>Leave</option>
                <option value="Absent" <?php if(request('status') == 'Absent'): echo 'selected'; endif; ?>>Absent</option>
            </select>
        </form>

        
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
                        <td><a href="<?php echo e(route('Profile_Overview', ['id' => $row['emp_id']])); ?>" class="action-link">View profile</a></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="pagination-container">
            <div class="pagination-info">
                Showing <?php echo e($employeesPage->firstItem() ?? 0); ?> to <?php echo e($employeesPage->lastItem() ?? 0); ?>

                of <?php echo e($employeesPage->total()); ?> entries
            </div>
            <div class="pagination-buttons">

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employeesPage->onFirstPage()): ?>
                    <button class="page-btn" disabled><i class="fa-solid fa-angle-left"></i></button>
                <?php else: ?>
                    <a href="<?php echo e($employeesPage->previousPageUrl()); ?>" class="page-btn">
                        <i class="fa-solid fa-angle-left"></i>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($page = 1; $page <= $employeesPage->lastPage(); $page++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page == $employeesPage->currentPage()): ?>
                        <button class="page-btn active"><?php echo e($page); ?></button>
                    <?php else: ?>
                        <a href="<?php echo e($employeesPage->url($page)); ?>" class="page-btn"><?php echo e($page); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employeesPage->hasMorePages()): ?>
                    <a href="<?php echo e($employeesPage->nextPageUrl()); ?>" class="page-btn">
                        <i class="fa-solid fa-angle-right"></i>
                    </a>
                <?php else: ?>
                    <button class="page-btn" disabled><i class="fa-solid fa-angle-right"></i></button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>
        </div>
    </main>

    <script>
        // Wait until the user stops typing for 500ms, then auto-submit the search
        const searchInput = document.getElementById('search-input');
        let debounceTimer;

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer); // cancel the previous "wait and submit" if still typing
            debounceTimer = setTimeout(function () {
                searchInput.form.submit();
            }, 500); // 500ms = half a second pause before submitting
        });
    </script>
</body>
</html><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\resources\views/HR/HrDashboard.blade.php ENDPATH**/ ?>