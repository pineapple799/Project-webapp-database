<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?php echo e(asset('css/TLassignTask.css')); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <title>Assign Task</title>



    <script>
        function showProject(projectId, button) {
            const emptyState = document.getElementById('emptyState');
            const projects = document.querySelectorAll('.project-detail');
            const buttons = document.querySelectorAll('.project-item');

            projects.forEach(project => {
                project.style.display = 'none';
            });

            buttons.forEach(button => {
                button.classList.remove('active');
            });

            const selectedProject = document.getElementById('project-' + projectId);

            if (selectedProject) {
                emptyState.style.display = 'none';
                selectedProject.style.display = 'block';
                button.classList.add('active');
            }
        }

        function showEmptyState() {
            const emptyState = document.getElementById('emptyState');
            const projects = document.querySelectorAll('.project-detail');
            const buttons = document.querySelectorAll('.project-item');

            projects.forEach(project => {
                project.style.display = 'none';
            });

            buttons.forEach(button => {
                button.classList.remove('active');
            });

            emptyState.style.display = 'flex';
        }
    </script>
</head>

<body>

    <?php
        $projects = [
            (object) [
                'idProject' => 'PJ0001',
                'project_name' => 'ระบบจัดการเว็บไซต์บริษัท',
                'description' => 'พัฒนาเว็บไซต์สำหรับจัดการข้อมูลและบริการของบริษัท',
                'deadline' => '2026-10-30',
                'tasks' => collect([
                    (object) [
                        'idTask' => 'TK0001',
                        'task_name' => 'ออกแบบ UI/UX',
                        'description' => 'ออกแบบหน้าตาและประสบการณ์การใช้งานของระบบ',
                        'deadline' => '2026-10-10',
                        'status' => 'In Progress'
                    ],
                    (object) [
                        'idTask' => 'TK0002',
                        'task_name' => 'พัฒนา Frontend',
                        'description' => 'พัฒนาส่วนหน้าของเว็บไซต์',
                        'deadline' => '2026-10-18',
                        'status' => 'Pending'
                    ],
                    (object) [
                        'idTask' => 'TK0003',
                        'task_name' => 'พัฒนา Backend',
                        'description' => 'พัฒนาระบบหลังบ้านและ API',
                        'deadline' => '2026-10-25',
                        'status' => 'Pending'
                    ]
                ])
            ],

            (object) [
                'idProject' => 'PJ0002',
                'project_name' => 'Mobile Application',
                'description' => 'พัฒนา Mobile Application สำหรับ iOS และ Android',
                'deadline' => '2026-11-20',
                'tasks' => collect([
                    (object) [
                        'idTask' => 'TK0004',
                        'task_name' => 'วิเคราะห์ความต้องการ',
                        'description' => 'รวบรวมและวิเคราะห์ความต้องการของผู้ใช้งาน',
                        'deadline' => '2026-10-05',
                        'status' => 'Completed'
                    ],
                    (object) [
                        'idTask' => 'TK0005',
                        'task_name' => 'พัฒนา iOS App',
                        'description' => 'พัฒนา Application สำหรับระบบ iOS',
                        'deadline' => '2026-11-10',
                        'status' => 'In Progress'
                    ],
                    (object) [
                        'idTask' => 'TK0006',
                        'task_name' => 'พัฒนา Android App',
                        'description' => 'พัฒนา Application สำหรับระบบ Android',
                        'deadline' => '2026-11-15',
                        'status' => 'In Progress'
                    ]
                ])
            ],

            (object) [
                'idProject' => 'PJ0003',
                'project_name' => 'Marketing Campaign',
                'description' => 'วางแผนและจัดทำแคมเปญการตลาด',
                'deadline' => '2026-10-28',
                'tasks' => collect([
                    (object) [
                        'idTask' => 'TK0007',
                        'task_name' => 'วางแผนแคมเปญ',
                        'description' => 'กำหนดกลยุทธ์และแนวทางของแคมเปญ',
                        'deadline' => '2026-10-08',
                        'status' => 'Completed'
                    ],
                    (object) [
                        'idTask' => 'TK0008',
                        'task_name' => 'จัดทำสื่อโฆษณา',
                        'description' => 'ออกแบบและจัดทำสื่อสำหรับประชาสัมพันธ์',
                        'deadline' => '2026-10-20',
                        'status' => 'In Progress'
                    ]
                ])
            ],

            (object) [
                'idProject' => 'PJ0004',
                'project_name' => 'System Upgrade',
                'description' => 'ปรับปรุงและออกแบบระบบเดิมให้มีประสิทธิภาพมากขึ้น',
                'deadline' => '2026-11-05',
                'tasks' => collect([
                    (object) [
                        'idTask' => 'TK0009',
                        'task_name' => 'วิเคราะห์ระบบเดิม',
                        'description' => 'ตรวจสอบและวิเคราะห์ข้อจำกัดของระบบเดิม',
                        'deadline' => '2026-10-12',
                        'status' => 'In Progress'
                    ],
                    (object) [
                        'idTask' => 'TK0010',
                        'task_name' => 'ออกแบบระบบใหม่',
                        'description' => 'ออกแบบโครงสร้างระบบใหม่',
                        'deadline' => '2026-10-30',
                        'status' => 'Pending'
                    ]
                ])
            ],

            (object) [
                'idProject' => 'PJ0005',
                'project_name' => 'Warehouse Automation',
                'description' => 'ติดตั้งระบบอัตโนมัติสำหรับคลังสินค้า',
                'deadline' => '2026-12-01',
                'tasks' => collect([
                    (object) [
                        'idTask' => 'TK0011',
                        'task_name' => 'สำรวจพื้นที่คลังสินค้า',
                        'description' => 'สำรวจพื้นที่และวางตำแหน่งติดตั้งอุปกรณ์',
                        'deadline' => '2026-10-15',
                        'status' => 'Completed'
                    ],
                    (object) [
                        'idTask' => 'TK0012',
                        'task_name' => 'ติดตั้งระบบอัตโนมัติ',
                        'description' => 'ติดตั้งและทดสอบระบบอัตโนมัติ',
                        'deadline' => '2026-11-25',
                        'status' => 'In Progress'
                    ]
                ])
            ]
        ];

        $employees = [
            (object) [
                'idEmployee' => 'EMP001',
                'Employee_Fname' => 'Somsri',
                'Employee_Lname' => 'Jaidee'
            ],
            (object) [
                'idEmployee' => 'EMP002',
                'Employee_Fname' => 'Somchai',
                'Employee_Lname' => 'Dee'
            ],
            (object) [
                'idEmployee' => 'EMP003',
                'Employee_Fname' => 'Napa',
                'Employee_Lname' => 'Sukjai'
            ],
            (object) [
                'idEmployee' => 'EMP004',
                'Employee_Fname' => 'Phanu',
                'Employee_Lname' => 'Chan'
            ]
        ];
    ?>

    <?php echo $__env->make('TeamLeader.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="assign-main">

        <header class="assign-header">
            <h1>Assign Task</h1>
            <p>Select a project and assign each task to a member of your team.</p>
        </header>

        <section class="assign-content">

            <div class="project-card">

                <div class="section-title">
                    <div class="title-icon">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>

                    <div>
                        <h2>Projects</h2>
                        <p>Select a project to view its tasks.</p>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="project-list">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                        <button type="button" class="project-item" onclick="showProject('<?php echo e($project->idProject); ?>', this)">

                            <div class="project-icon">
                                <i class="fa-solid fa-folder"></i>
                            </div>

                            <div class="project-info">
                                <h3><?php echo e($project->project_name); ?></h3>

                                <p>
                                    <?php echo e($project->description); ?>

                                </p>

                                <div class="project-meta">
                                    <span>
                                        <i class="fa-solid fa-list-check"></i>
                                        <?php echo e($project->tasks->count()); ?> Tasks
                                    </span>

                                    <span>
                                        <i class="fa-regular fa-calendar"></i>
                                        <?php echo e($project->deadline); ?>

                                    </span>
                                </div>
                            </div>

                            <i class="fa-solid fa-chevron-right project-arrow"></i>

                        </button>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                        <div class="empty-project">
                            <i class="fa-regular fa-folder-open"></i>
                            <p>No projects found.</p>
                        </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
            </div>


            <div class="task-card">

                <div id="emptyState" class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fa-solid fa-hand-pointer"></i>
                    </div>

                    <h2>Select a Project</h2>

                    <p>
                        Select a project from the left to see its tasks
                        and assign them to your team members.
                    </p>
                </div>


                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                    <div class="project-detail" id="project-<?php echo e($project->idProject); ?>" style="display: none;">

                        <div class="task-header">

                            <div class="task-title">

                                <div class="title-icon">
                                    <i class="fa-solid fa-list-check"></i>
                                </div>

                                <div>
                                    <h2><?php echo e($project->project_name); ?></h2>
                                    <p>Select a member for each task.</p>
                                </div>

                            </div>

                            <span class="task-count">
                                <?php echo e($project->tasks->count()); ?> Tasks
                            </span>

                        </div>

                        <div class="divider"></div>


                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $project->tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                            <div class="task-item">

                                <div class="task-item-header">

                                    <div class="task-item-title">

                                        <div class="task-number">
                                            <?php echo e($loop->iteration); ?>

                                        </div>

                                        <div>
                                            <h3><?php echo e($task->task_name); ?></h3>

                                            <p>
                                                <?php echo e($task->description); ?>

                                            </p>
                                        </div>

                                    </div>

                                    <span class="task-deadline">
                                        <i class="fa-regular fa-calendar"></i>
                                        <?php echo e($task->deadline); ?>

                                    </span>

                                </div>


                                <div class="employee-section">

                                    <label class="employee-label">
                                        Assign To
                                    </label>

                                    <div class="employee-list">

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                                            <label class="employee-option">

                                                <input type="checkbox" name="task_<?php echo e($task->idTask); ?>[]"
                                                    value="<?php echo e($employee->idEmployee); ?>">

                                                <div class="employee-avatar">
                                                    <?php echo e(strtoupper(substr($employee->Employee_Fname, 0, 1))); ?>

                                                </div>

                                                <div class="employee-name">

                                                    <strong>
                                                        <?php echo e($employee->Employee_Fname); ?>

                                                        <?php echo e($employee->Employee_Lname); ?>

                                                    </strong>

                                                    <span>
                                                        <?php echo e($employee->idEmployee); ?>

                                                    </span>

                                                </div>

                                                <div class="check-icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </div>

                                            </label>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                    </div>

                                </div>

                            </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                            <div class="empty-task">
                                <i class="fa-solid fa-list-check"></i>
                                <p>This project has no tasks.</p>
                            </div>

                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                        <div class="save-area">

                            <button type="button" class="cancel-btn" onclick="showEmptyState()">
                                Cancel
                            </button>

                            <button type="button" class="save-btn">

                                <i class="fa-solid fa-check"></i>
                                Save Assignment

                            </button>

                        </div>

                    </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            </div>

        </section>

    </main>
</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/TeamLeader/TLAssignTask.blade.php ENDPATH**/ ?>