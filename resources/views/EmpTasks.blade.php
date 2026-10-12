<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/emp.css') }}">

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>My Tasks</title>
</head>

<body>

    {{-- Sidebar --}}
    @include("layouts.nav_task")


    <main class="emp-main">

        {{-- ==========================================
             HEADER
        =========================================== --}}
        <div class="dashboard-header">

            <h1>My Tasks</h1>

            <p>
                Review assigned tasks, update their progress,
                and submit completed work to the team leader
                for systematic review.
            </p>

        </div>


        {{-- ==========================================
             TASK SUMMARY
        =========================================== --}}
        <div class="task-summary">


            {{-- All Tasks --}}
            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-regular fa-clipboard"></i>
                </div>

                <div>

                    <span>
                        All Tasks
                    </span>

                    <strong>
                        {{ $Tasks->count() }}
                    </strong>

                </div>

            </div>


            {{-- In Progress --}}
            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>

                <div>

                    <span>
                        In Progress
                    </span>

                    <strong>
                        {{ $Tasks->filter(fn($t) => $t->task && $t->task->Status === 'Pending')->count() }}
                    </strong>

                </div>

            </div>


            {{-- Submitted --}}
            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>

                <div>

                    <span>
                        Submitted
                    </span>

                    <strong>
                        {{ $Tasks->filter(fn($t) => $t->task && strtolower($t->task->Status) === 'submitted')->count() }}
                    </strong>

                </div>

            </div>


            {{-- Approved --}}
            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div>

                    <span>
                        Approved
                    </span>

                    <strong>
                        {{ $Tasks->filter(fn($t) => $t->task && strtolower($t->task->Status) === 'approved')->count() }}
                    </strong>

                </div>

            </div>

        </div>



        {{-- ==========================================
             TASK LIST
        =========================================== --}}
        <div class="task-section-header">

            <h2>
                Your Assigned Tasks
            </h2>

            <span>
                {{ $Tasks->count() }} tasks
            </span>

        </div>


        <div class="task-list">


            @forelse($Tasks as $t)

                @if($t->task)

                    {{-- ==========================================
                         TASK CARD
                         Click → Task Detail
                    =========================================== --}}
                    <a
                        href="{{ route('EmpTaskDetail', ['id' => $t->Task_idTask]) }}"
                        class="task-card"
                    >

                        {{-- Top --}}
                        <div class="task-card-top">

                            @php
                                $status = strtolower($t->task->Status ?? 'pending');

                                if ($status === 'pending') {
                                    $statusText = 'In Progress';
                                } elseif ($status === 'submitted') {
                                    $statusText = 'Submitted';
                                } elseif ($status === 'approved') {
                                    $statusText = 'Approved';
                                } else {
                                    $statusText = $t->task->Status ?? 'Pending';
                                }
                            @endphp


                            <span class="task-status {{ $status }}">

                                <i class="fa-solid fa-circle"></i>

                                {{ $statusText }}

                            </span>


                            <span class="task-id">

                                ID: {{ $t->task->idTask }}

                            </span>

                        </div>


                        {{-- Task Name --}}
                        <h3>

                            {{ $t->task->NameTask }}

                        </h3>


                        {{-- Project --}}
                        <p class="task-project">

                            <i class="fa-regular fa-folder"></i>

                            Project ID:
                            {{ $t->task->idProject }}

                        </p>


                        {{-- Bottom --}}
                        <div class="task-card-bottom">

                            <span>

                                <i class="fa-regular fa-calendar"></i>

                                Assigned Task

                            </span>


                            <span class="view-detail">

                                View Detail

                                <i class="fa-solid fa-arrow-right"></i>

                            </span>

                        </div>

                    </a>

                @endif

            @empty

                {{-- No Task --}}
                <div class="no-task">

                    <i class="fa-regular fa-folder-open"></i>

                    <h3>
                        No Tasks Assigned
                    </h3>

                    <p>
                        You currently don't have any assigned tasks.
                    </p>

                </div>

            @endforelse


        </div>


    </main>


</body>
</html>