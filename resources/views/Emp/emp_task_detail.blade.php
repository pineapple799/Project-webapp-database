<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- <link rel="stylesheet" href="{{ asset('css/nav_task.css') }}"> -->
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/task_detail.css') }}">

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <title>Task Detail</title>
</head>

<body>

    @include("Emp.nav")

    <main class="emp-main task-detail-page">

        <!-- Back -->
        <a href="{{ route('EmpTask') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i>
            Back to My Tasks
        </a>


        <!-- Header -->
        <div class="dashboard-header">

            <h1>Task Detail</h1>

            <p>
                Review task information, requirements and submit your completed work.
            </p>

        </div>


        <div class="task-detail-grid">

            <!-- ================= LEFT ================= -->
            <div class="task-detail-left">

                <!-- Task Information -->
                <section class="detail-card">

                    <div class="status-row">

                        <span class="status-badge">
                            <i class="fa-solid fa-circle"></i>
                            {{ $task->Status ?? 'No Status' }}
                        </span>

                        <span class="task-id">
                            ID: {{ $task->idTask }}
                        </span>

                    </div>


                    <h2>
                        {{ $task->NameTask }}
                    </h2>


                    <p class="project-name">

                        Project:

                        <strong>
                            {{ $task->project->Project_name ?? 'No Project' }}
                        </strong>

                    </p>


                    <div class="task-meta">

                        <div>

                            <span>
                                Project ID
                            </span>

                            <strong>
                                {{ $task->idProject }}
                            </strong>

                        </div>


                        <div>

                            <span>
                                Task ID
                            </span>

                            <strong>
                                {{ $task->idTask }}
                            </strong>

                        </div>

                    </div>

                </section>


                <!-- Requirements -->
                <section class="detail-card">

                    <div class="section-title">

                        <i class="fa-regular fa-file-lines"></i>

                        <h3>
                            Requirements & Scope
                        </h3>

                    </div>


                    <p class="description">

                        {{ $task->project->Description ?? 'No requirements available.' }}

                    </p>

                </section>

            </div>


            <!-- ================= RIGHT ================= -->
            <div class="task-detail-right">

                <section class="submit-card">

                    <h3>
                        Submit Task Deliverable
                    </h3>


                    <p class="submit-description">

                        Submit your completed work to the team leader for review.

                    </p>


                    <form
                        method="POST"
                        action="#"
                        enctype="multipart/form-data"
                    >

                        @csrf


                        <!-- Work Summary -->
                        <div class="form-group">

                            <label for="summary">
                                Work Summary & Notes
                            </label>


                            <textarea
                                id="summary"
                                name="summary"
                                placeholder="Describe the work you completed..."
                            ></textarea>

                        </div>


                        <!-- Attachment -->
                        <div class="form-group">

                            <label>
                                Attachment / Documentation
                            </label>


                            <label class="upload-box">

                                <i class="fa-solid fa-cloud-arrow-up"></i>

                                <span>
                                    Upload File
                                </span>

                                <small>
                                    PDF, DOC, DOCX, PNG, JPG
                                </small>


                                <input
                                    type="file"
                                    name="attachment"
                                    hidden
                                >

                            </label>

                        </div>


                        <!-- Submit -->
                        <button
                            type="submit"
                            class="submit-btn"
                        >

                            <i class="fa-solid fa-paper-plane"></i>

                            Submit Task for Review

                        </button>

                    </form>

                </section>

            </div>

        </div>

    </main>

</body>
</html>