<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/TL.css')); ?>">
    <title>Assign Tasks</title>

    <script>
        let taskIndex = 1;

        function addTask() {
            const taskList = document.getElementById('taskList');
            const taskNumber = taskList.children.length + 1;
            const taskCard = document.createElement('div');

            taskCard.className = 'task-card';
            taskCard.setAttribute('data-task-index', taskIndex);

            taskCard.innerHTML = `
                <div class="task-card-header">
                    <div class="task-number">
                        <span>${taskNumber}</span>
                        <strong>Task</strong>
                    </div>
                    <button type="button" class="remove-task-btn" onclick="removeTask(this)" title="Remove Task">Delete</button>
                </div>

                <div class="form-group">
                    <label>Task Name</label>
                    <div class="input-box">
                        <input type="text" name="tasks[${taskIndex}][task_name]" placeholder="Enter task name" required>
                    </div>
                </div>
                <div class="task-bottom-row">
                    <div class="form-group task-weight">
                        <label>Weight</label>
                        <div class="input-box">
                            <input type="number" name="tasks[${taskIndex}][weight]" placeholder="0-100" min="0" max="100" required>
                        </div>
                    </div>
                </div>
                <br>
                <div class="task-bottom-row">
                    <div class="form-group task-weight">
                        <label>Deadline</label>
                        <div class="input-box">
                            <input type="date" name="tasks[${taskIndex}][deadline]" required>
                        </div>
                    </div>
                </div>
            `;

            taskList.appendChild(taskCard);
            taskIndex++;
            updateTaskNumbers();
        }

        function removeTask(button) {
            const taskList = document.getElementById('taskList');

            if (taskList.children.length <= 1) {
                return;
            }

            button.closest('.task-card').remove();
            updateTaskNumbers();
        }

        function updateTaskNumbers() {
            const taskCards = document.querySelectorAll('.task-card');

            taskCards.forEach((card, index) => {
                const number = card.querySelector('.task-number span');
                number.textContent = index + 1;
            });

            updateTaskCount();
        }

        function updateTaskCount() {
            const taskCount = document.getElementById('taskList').children.length;
            const taskCountText = document.getElementById('taskCount');

            taskCountText.textContent = taskCount === 1 ? '1 Task' : taskCount + ' Tasks';
        }

        function resetTasks() {
            setTimeout(() => {
                const taskList = document.getElementById('taskList');

                while (taskList.children.length > 1) {
                    taskList.lastElementChild.remove();
                }

                const firstTask = taskList.firstElementChild;

                firstTask.querySelectorAll('input, textarea').forEach(input => {
                    input.value = '';
                });

                taskIndex = 1;
                updateTaskNumbers();
            }, 0);
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateTaskCount();
        });
    </script>
</head>

<body>
    <?php echo $__env->make('TeamLeader.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="project-main">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="flash-message flash-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
            <div class="flash-message flash-error">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="error-message">
                <h3><?php echo e($errors->first()); ?></h3>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="task-section-header">
            <div>
                <h1>Project Tasks</h1>
                <h3>Project ID : <?php echo e($idProject); ?></h3>
                <p>Add the tasks that are required to complete this project.</p>
            </div>

            <span class="task-count" id="taskCount">1 Task</span>
        </div>
        
        <div class="table-card">
            <table class="attendance-table">
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Weight</th>
                </tr>    

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $Tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr>
                    <td><?php echo e($Task->NameTask); ?></td>
                    <td><?php echo e($Task->Status); ?></td>
                    <td><?php echo e($Task->created_at); ?></td>
                    <td><?php echo e($Task->Weight); ?>%</td>
                </tr>        
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <td>
                    <td colspan="2">
                        <p>Empty</p>
                    </td>
                </td>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </table>
    </div>
    


        <form method="POST" action="<?php echo e(route('TLstore')); ?>">
            <?php echo csrf_field(); ?>

            <input type="hidden" name="idProject" value="<?php echo e($idProject); ?>">

            <div id="taskList">
                <div class="task-card" data-task-index="0">

                    <div class="task-card-header">
                        <div class="task-number">
                            <span>1</span>
                            <strong>Task</strong>
                        </div>

                        <button type="button" class="remove-task-btn" onclick="removeTask(this)" title="Remove Task">
                            Delete
                        </button>
                    </div>

                    <div class="form-group">
                        <label>Task Name</label>

                        <div class="input-box">
                            <input type="text" name="tasks[0][task_name]" placeholder="Enter task name" required>
                        </div>
                    </div>
                    <div class="task-bottom-row">
                        <div class="form-group task-weight">
                            <label>Weight</label>
                            <div class="input-box">
                                <input type="number" name="tasks[0][weight]" placeholder="0-100" min="0" max="100"required>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="task-bottom-row">
                        <div class="form-group task-weight">
                            <label>Deadline</label>
                            <div class="input-box">
                                <input type="date" name="tasks[0][deadline]" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="add-task-btn" onclick="addTask()">
                Add Task
            </button>

            <div class="divider"></div>

            <div class="form-buttons">
                <button type="reset" class="cancel-btn" onclick="resetTasks()">
                    Cancel
                </button>

                <button type="submit" class="create-btn">
                    Create Task
                </button>
            </div>
        </form>

    </main>
</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/TeamLeader/TLaddTask.blade.php ENDPATH**/ ?>