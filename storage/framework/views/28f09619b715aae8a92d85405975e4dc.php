<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My attendance</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/MDdashboard.css')); ?>">
</head>
<body>
    <?php echo $__env->make('MD.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="main">
        <div class="topbar">
            <div class="crumb"><?php echo e(auth()->user()->department->DepartmentName ?? 'Department'); ?> / My attendance</div>
            <div class="user"><?php echo e(auth()->user()->Employee_Fname); ?> <?php echo e(auth()->user()->Employee_Lname); ?></div>
        </div>

        <div class="page-title">
            <h2>Attendance</h2>
            <p>Record your attendance and view your attendance history.</p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?> <div class="alert"><?php echo e(session('success')); ?></div> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?> <div class="alert" style="background:#ffeded;color:#c54a4a"><?php echo e(session('error')); ?></div> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <section class="cards" style="grid-template-columns:repeat(2,minmax(0,1fr));">
            <div class="card">
                <div class="label">Today · <?php echo e(today()->format('d/m/Y')); ?></div>
                <div class="value" style="font-size:18px">
                    Clock in: <?php echo e($todayAttendance?->check_in ? \Illuminate\Support\Carbon::parse($todayAttendance->check_in)->format('H:i') : 'Not recorded'); ?>

                    <br>
                    Clock out: <?php echo e($todayAttendance?->check_out ? \Illuminate\Support\Carbon::parse($todayAttendance->check_out)->format('H:i') : 'Not recorded'); ?>

                </div>
                <div class="form-actions" style="margin-top:16px">
                    <form method="POST" action="<?php echo e(route('MDAttendanceClockIn')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn" type="submit" <?php if($todayAttendance?->check_in): echo 'disabled'; endif; ?>>Clock in</button>
                    </form>
                    <form method="POST" action="<?php echo e(route('MDAttendanceClockOut')); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="btn green" type="submit" <?php if(! $todayAttendance?->check_in || $todayAttendance?->check_out): echo 'disabled'; endif; ?>>Clock out</button>
                    </form>
                </div>
            </div>
            <div class="card">
                <div class="label">Today's status</div>
                <div class="value" style="font-size:18px">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($todayAttendance?->check_out): ?>
                        Clocked in and out
                    <?php elseif($todayAttendance?->check_in): ?>
                        Clocked in
                    <?php else: ?>
                        Not recorded
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="small">You can record attendance only for your own account.</div>
            </div>
        </section>

        <div class="page-title"><h2>Attendance history</h2></div>
        <section class="table-box">
            <table>
                <thead><tr><th>Date</th><th>Clock in</th><th>Clock out</th><th>Status</th></tr></thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td><?php echo e($attendance->Date?->format('d/m/Y')); ?></td>
                            <td><?php echo e($attendance->check_in ? \Illuminate\Support\Carbon::parse($attendance->check_in)->format('H:i') : '—'); ?></td>
                            <td><?php echo e($attendance->check_out ? \Illuminate\Support\Carbon::parse($attendance->check_out)->format('H:i') : '—'); ?></td>
                            <td><?php echo e($attendance->check_out ? 'Complete' : ($attendance->check_in ? 'Clocked in' : 'No clock-in recorded')); ?></td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr><td colspan="4" style="text-align:center">No attendance history yet.</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </section>
        <div class="pagination"><?php echo e($attendances->links()); ?></div>
    </main>
</body>
</html>
<?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views/MD/MDAttendance.blade.php ENDPATH**/ ?>