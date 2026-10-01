<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?php echo e(asset('css/TLassignTask.css')); ?>">

    <title>Assign Tasks</title>
</head>

<body>

    <?php echo $__env->make('TeamLeader.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="assign-main">

        <header class="assign-header">
            <h1>Assign Tasks</h1>
            <p>
                Create and assign new tasks to maintain a balanced workload across your team.
            </p>
        </header>


        <section class="assign-content">

            <!-- =====================
                LEFT : MAKE TASK
            ====================== -->

            <div class="task-form-card">

                <div class="card-title">

                    <div class="title-icon">
                        <i class="fa-solid fa-square-plus"></i>
                    </div>

                    <h2>Make A Task</h2>

                </div>

                <div class="divider"></div>


                <form action="#" method="POST">

                    <?php echo csrf_field(); ?>

                    <!-- Task Name -->
                    <div class="form-group">

                        <label>Task Name</label>

                        <div class="input-box">

                            <i class="fa-solid fa-font"></i>

                            <input type="text" name="task_name" placeholder="Name">

                        </div>

                    </div>


                    <!-- Description -->
                    <div class="form-group">

                        <label>Description</label>

                        <div class="textarea-box">

                            <i class="fa-regular fa-file-lines"></i>

                            <textarea name="description" placeholder="Detail"></textarea>

                        </div>

                    </div>


                    <!-- Deadline -->
                    <div class="form-group">

                        <label>Deadline</label>

                        <div class="input-box deadline-box">

                            <i class="fa-regular fa-calendar"></i>

                            <input type="date" name="deadline">

                        </div>

                    </div>


                    <div class="divider"></div>


                    <!-- Assign To -->
                    <div class="form-group">

                        <label>Assign To</label>

                        <div class="employee-list">

                            <label class="employee-card">

                                <input type="radio" name="employee_id" value="EMP001">

                                <div class="employee-avatar">
                                    S
                                </div>

                                <span>Somsri</span>

                            </label>


                            <label class="employee-card">

                                <input type="radio" name="employee_id" value="EMP002">

                                <div class="employee-avatar">
                                    S
                                </div>

                                <span>Somchai</span>

                            </label>


                            <label class="employee-card">

                                <input type="radio" name="employee_id" value="EMP003">

                                <div class="employee-avatar">
                                    N
                                </div>

                                <span>Napa</span>

                            </label>

                        </div>

                    </div>


                    <div class="divider"></div>


                    <div class="form-buttons">

                        <button type="reset" class="cancel-btn">
                            Cancel
                        </button>

                        <button type="submit" class="assign-btn">
                            <i class="fa-solid fa-play"></i>
                            Assign
                        </button>

                    </div>

                </form>

            </div>


            <!-- =====================
                RIGHT : HISTORY
            ====================== -->

            <div class="history-card">

                <div class="history-title">
                    <h2>Task Assignment History</h2>
                </div>


                <div class="history-header">

                    <span>Task</span>
                    <span>Responsible</span>
                    <span>Status</span>

                </div>


                <div class="history-item">

                    <div class="task-info">

                        <p>
                            Prepare the documents for the Q3 sales summary
                        </p>

                        <small>
                            <i class="fa-regular fa-calendar"></i>
                            tomorrow
                        </small>

                    </div>

                    <div class="responsible">

                        <div class="small-avatar">
                            S
                        </div>

                        <span>Somsri</span>

                    </div>

                    <span class="status progress">
                        progress
                    </span>

                </div>


                <div class="history-item">

                    <div class="task-info">

                        <p>
                            Check the system, log in again
                        </p>

                        <small>
                            <i class="fa-regular fa-calendar"></i>
                            2 day ago
                        </small>

                    </div>

                    <div class="responsible">

                        <div class="small-avatar">
                            S
                        </div>

                        <span>Somchai</span>

                    </div>

                    <span class="status progress">
                        progress
                    </span>

                </div>


                <div class="history-item">

                    <div class="task-info">

                        <p>
                            Update Design System
                        </p>

                        <small>
                            <i class="fa-regular fa-calendar"></i>
                            Last week
                        </small>

                    </div>

                    <div class="responsible">

                        <div class="small-avatar">
                            N
                        </div>

                        <span>Napa</span>

                    </div>

                    <span class="status done">
                        Done
                    </span>

                </div>


                <div class="view-history">

                    <a href="#">
                        View History
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </div>

        </section>

    </main>

</body>

</html><?php /**PATH D:\Laravel\it02\resources\views/TeamLeader/TLAssigntask.blade.php ENDPATH**/ ?>