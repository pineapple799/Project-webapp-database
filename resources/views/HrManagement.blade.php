<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Management</title>

    <!-- ถ้าใช้ Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    @include('layouts.nav')

    <main class="main-content">

        <header class="header-section">
            <h1>HR Management</h1>
            <p>
                Efficiently review and manage leave requests from your team
                to ensure workflow continuity.
            </p>
        </header>

        <!-- Statistics -->
        <section class="stats-container">

            <div class="stat-card">
                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-user-group"></i>
                </div>

                <div class="stat-info">
                    <span class="stat-title">Request</span>
                    <h2 class="stat-value">
                        <?php echo $Request ?? '12'; ?> lists
                    </h2>
                </div>
            </div>


            <div class="stat-card">
                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="stat-info">
                    <span class="stat-title">Approval</span>
                    <h2 class="stat-value">
                        <?php echo $Approval ?? '5'; ?> lists
                    </h2>
                </div>
            </div>


            <div class="stat-card">
                <div class="icon-bg bg-red">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div class="stat-info">
                    <span class="stat-title">On Leave</span>
                    <h2 class="stat-value">
                        <?php echo $onLeave ?? '3'; ?> people
                    </h2>
                </div>
            </div>

        </section>


        <?php

        // ข้อมูลจำลอง
        // ในอนาคตสามารถเปลี่ยนเป็นข้อมูลจาก Database ได้
        $attendances = [

            [
                'avatar' => 'https://i.pravatar.cc/100?img=5',
                'name' => 'Somchai Jaidee',
                'emp_id' => 'EMP-1023',
                'date' => 'Oct 24, 2023',
                'clock_in' => '08:45 AM',
                'clock_out' => '05:15 PM',
                'status' => 'On-time',
                'status_class' => 'status-ontime',
                'reason' => 'Annual vacation with the family'
            ],

            [
                'avatar' => 'https://i.pravatar.cc/100?img=12',
                'name' => 'Maliwan Srisuk',
                'emp_id' => 'EMP-2144',
                'date' => 'Oct 24, 2023',
                'clock_in' => '09:15 AM',
                'clock_out' => '06:00 PM',
                'status' => 'Late',
                'status_class' => 'status-late',
                'reason' => 'Official business'
            ],

            [
                'avatar' => '',
                'initials' => 'PK',
                'name' => 'Pornchai K.',
                'emp_id' => 'EMP-0899',
                'date' => 'Oct 24, 2023',
                'clock_in' => '-',
                'clock_out' => '-',
                'status' => 'Leave',
                'status_class' => 'status-leave',
                'reason' => 'Official business'
            ]

        ];

        ?>


        <!-- Table -->
        <div class="table-card">
            
            <div class="table-header">
                <h2>Request</h2>
                <button class="filter-btn" type="button">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button> 
            </div>

            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Management</th>
                    </tr>
                </thead>


                <tbody>

                    <?php foreach ($attendances as $row): ?>

                        <tr>

                            <!-- Employee -->
                            <td class="emp-profile">

                                <?php if (!empty($row['avatar'])): ?>

                                    <img
                                        src="<?php echo htmlspecialchars($row['avatar']); ?>"
                                        alt="Avatar"
                                        class="avatar-img">

                                <?php else: ?>

                                    <div class="avatar-initials">
                                        <?php echo htmlspecialchars($row['initials']); ?>
                                    </div>

                                <?php endif; ?>


                                <span class="emp-name">
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </span>

                            </td>


                            <!-- Date -->
                            <td class="text-muted">
                                <?php echo htmlspecialchars($row['date']); ?>
                            </td>


                            <!-- Reason -->
                            <td class="text-muted">
                                <?php echo htmlspecialchars($row['reason']); ?>
                            </td>


                            <!-- Status -->
                            <td>

                                <span class="status-badge <?php echo htmlspecialchars($row['status_class']); ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>

                            </td>


                            <!-- Management -->
                            <td class="management-buttons">

                                <button type="button" class="btn-approved">
                                    Approved
                                </button>

                                <button type="button" class="btn-reject">
                                    Reject
                                </button>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>

</html>