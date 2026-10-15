<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/TL.css') }}">
    <title>Assign Tasks</title>

    
</head>

<body>
    @include('TeamLeader.nav')

    <main class="project-main">

        @if(session('success'))
            <div class="flash-message flash-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash-message flash-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }}  {{ $user->role->Role_name }}</span>
            </div>
        </div>

        <div class="task-section-header">
            <div>
                <h1>Project Tasks</h1>
                <h3>Project ID : {{ $idProject }}</h3>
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
                    <th>Action</th>
                </tr>

                @forelse($Tasks as $row)
                    <tr>
                        <td>{{ $row->NameTask }}</td>
                        <td>{{ $row->Status }}</td>
                        <td>{{ $row->created_at }}</td>
                        <td>{{ $row->Weight }}%</td>
                        <td>
                            <form action="{{ route('TLdeleteTask', $row->idTask) }}" method="POST"
                                onsubmit="return confirm('Delete this task?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No tasks found</td>
                    </tr>
                @endforelse
            </table>
        </div>



        <form method="POST" action="{{ route('TLstore') }}">
            @csrf

            <input type="hidden" name="idProject" value="{{ $idProject }}">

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
                                <input type="number" name="tasks[0][weight]" placeholder="0-100" min="0" max="100"
                                    required>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="task-bottom-row">
                        <div class="form-group task-weight">
                            <label>Deadline</label>
                            <div class="input-box">
                                <input type="date" name="tasks[0][deadline]" min="{{ today()->toDateString() }}"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="task-bottom-row">
                        <div class="form-group task-description">
                            <label>Description</label>
                            <div class="">
                                <textarea name="tasks[0][description]" rows="3" placeholder="Enter task description"
                                    required></textarea>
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
                            <input type="date" name="tasks[${taskIndex}][deadline]" min="{{ today()->toDateString() }}" required>
                        </div>
                    </div>
                </div>
                <div class="task-bottom-row">
                        <div class="form-group task-description">
                            <label>Description</label>
                            <div class="input-box">
                            <textarea name="tasks[${taskIndex}][description]" rows="3" placeholder="Enter task description" required></textarea>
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
</body>

</html>