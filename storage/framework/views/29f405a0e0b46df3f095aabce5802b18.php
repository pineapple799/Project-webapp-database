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
        <p>eiei</p>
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
                    <h2 class="stat-value"><?php echo $totalEmployee ?? '1,245'; ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">On Time Today</span>
                    <h2 class="stat-value"><?php echo $onTimeToday ?? '1,180'; ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Total Late</span>
                    <h2 class="stat-value"><?php echo $totalLate ?? '42'; ?></h2>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon-bg bg-purple">
                    <i class="fa-regular fa-calendar-xmark"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-title">Absent/Leave</span>
                    <h2 class="stat-value"><?php echo $leave ?? '23'; ?></h2>
                </div>
            </div>
        </section>
        <?php
        // ตัวอย่างข้อมูลจำลอง (ในอนาคตเปลี่ยนส่วนนี้เป็น mysqli_query หรือ PDO ดึงจาก Database)
            $attendances = [
                [
                    'avatar' => 'https://i.pravatar.cc/100?img=5',
                    'name' => 'Somchai Jaidee',
                    'emp_id' => 'EMP-1023',
                    'date' => 'Oct 24, 2023',
                    'clock_in' => '08:45 AM',
                    'clock_out' => '17:15 PM',
                    'status' => 'On-time',
                    'status_class' => 'status-ontime'
                ],
                [
                    'avatar' => 'https://i.pravatar.cc/100?img=12',
                    'name' => 'Maliwan Srisuk',
                    'emp_id' => 'EMP-2144',
                    'date' => 'Oct 24, 2023',
                    'clock_in' => '09:15 AM',
                    'clock_out' => '18:00 PM',
                    'status' => 'Late',
                    'status_class' => 'status-late'
                ],
                [
                    'avatar' => '', // กรณีไม่มีรูป จะแสดงอักษรย่อ (Initials)
                    'initials' => 'PK',
                    'name' => 'Pornchai K.',
                    'emp_id' => 'EMP-0899',
                    'date' => 'Oct 24, 2023',
                    'clock_in' => '-',
                    'clock_out' => '-',
                    'status' => 'Leave',
                    'status_class' => 'status-leave'
                ]
            ];
        ?>
        <!-- Filter Bar -->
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
        <!-- Table Card -->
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
                    <?php foreach ($attendances as $row): ?>
                    <tr>
                        <td class="emp-profile">
                            <?php if (!empty($row['avatar'])): ?>
                                <img src="<?php echo $row['avatar']; ?>" alt="Avatar" class="avatar-img">
                            <?php else: ?>
                                <div class="avatar-initials"><?php echo $row['initials']; ?></div>
                            <?php endif; ?>
                            <span class="emp-name"><?php echo $row['name']; ?></span>
                        </td>
                        <td class="text-muted"><?php echo $row['emp_id']; ?></td>
                        <td class="text-muted"><?php echo $row['date']; ?></td>
                        <td><strong class="time-text"><?php echo $row['clock_in']; ?></strong></td>
                        <td class="text-muted"><?php echo $row['clock_out']; ?></td>
                        <td>
                            <span class="status-badge <?php echo $row['status_class']; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td><a href="#" class="action-link">View profile</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- Pagination Section -->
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
</html><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/HR/HrDashboard.blade.php ENDPATH**/ ?>