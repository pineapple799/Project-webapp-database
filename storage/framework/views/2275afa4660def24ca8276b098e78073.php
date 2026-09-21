<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/TLaddProject.css')); ?>">
    <title>Add Project</title>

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
                    <button type="button" class="remove-task-btn" onclick="removeTask(this)" title="Remove Task">
                        Delete
                    </button>
                </div>

                <div class="form-group">
                    <label>Task Name</label>
                    <div class="input-box">
                        <input type="text" name="tasks[${taskIndex}][task_name]" placeholder="Enter task name" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Task Description</label>
                    <div class="textarea-box">
                        <textarea name="tasks[${taskIndex}][description]" placeholder="Describe this task" required></textarea>
                    </div>
                </div>

                <div class="form-group">
                    <label>Weight</label>
                    <div class="input-box">
                        <input type="number"
                        name="tasks[${taskIndex}][weight]"placeholder="Enter weight" required>
                </div>
            </div>`;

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

            taskCountText.textContent = taskCount === 1
                ? '1 Task'
                : taskCount + ' Tasks';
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

        const startDate = document.querySelector('input[name="start_date"]');
        const projectDeadline = document.querySelector('input[name="deadline"]');

        startDate.addEventListener('change', function () {
            projectDeadline.min = this.value;
        });

        document.addEventListener('change', function (event) {
            if (event.target.matches('input[name^="tasks"][name$="[deadline]"]')) {
                const projectDeadlineValue = projectDeadline.value;

                if (projectDeadlineValue && event.target.value > projectDeadlineValue) {
                    event.target.value = projectDeadlineValue;
                }
            }
        });

        updateTaskCount();
    </script>

</head>

<body>
    <?php echo $__env->make('TeamLeader.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="project-main">
<!-- ------------------------- ส่วน project start -->
        <header class="project-header">
            <h1>Add Project</h1>
            <p>Create a new project and define the tasks that need to be completed.</p>
        </header>

        <section class="project-content">
            <div class="project-form-card">
                <div class="card-title">
                    <div class="title-left">
                        <h2>Project Information</h2>
                    </div>
                </div>

                <div class="divider"></div>

                <form action="<?php echo e(route('TLstore')); ?>" method="POST" id="projectForm">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label>Project Name</label>
                        <div class="input-box">
                            <input type="text" name="project_name" placeholder="Enter project name" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <div class="textarea-box">
                            <textarea name="description" placeholder="Describe the project" required></textarea>
                        </div>
                    </div>

                    <div class="date-row">
                        <div class="form-group date-group">
                            <label>Start Date</label>
                            <div class="input-box">
                                <input type="date" name="start_date" required>
                            </div>
                        </div>

                        <div class="form-group date-group">
                            <label>Project Deadline</label>
                            <div class="input-box">
                                <input type="date" name="deadline" required>
                            </div>
                        </div>
                    </div>

<!-- ------------------------- ส่วน project end -->

                    <div class="task-section-header">
                        <div>
                            <h3>Project Tasks</h3>
                            <p>Add the tasks that are required to complete this project.</p>
                        </div>
                        <span class="task-count" id="taskCount">1 Task</span>
                    </div>

                    <div id="taskList">
                        <div class="task-card" data-task-index="0">
                            <div class="task-card-header">
                                <div class="task-number">
                                    <span>1</span>
                                    <strong>Task</strong>
                                </div>

                                <button type="button" class="remove-task-btn" onclick="removeTask(this)"
                                    title="Remove Task">
                                    Delete
                                </button>
                            </div>

                            <div class="form-group">
                                <label>Task Name</label>
                                <div class="input-box">
                                    <input type="text" name="tasks[0][task_name]" placeholder="Enter task name" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Task Description</label>
                                <div class="textarea-box">
                                    <textarea name="tasks[0][description]" placeholder="Describe this task" required></textarea>
                                </div>
                            </div>

                            <div class="task-bottom-row">
                                <div class="form-group task-weight">
                                    <label>Weight</label>
                                    <div class="input-box">
                                        <input type="number" name="tasks[0][weight]" placeholder="0-100" required>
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
                            Create Project
                        </button>
                    </div>
                </form>
            </div>

        </section>
    </main>


</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/TeamLeader/TLaddProject.blade.php ENDPATH**/ ?>