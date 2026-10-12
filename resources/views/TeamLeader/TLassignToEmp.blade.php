<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/TL.css') }}">
</head>

<body>
    @include('TeamLeader.nav')

    <main class="main-content">
        <header class="header-section">
            <h1>Assign Task</h1>
            <p>Create and assign new tasks to maintain a balanced workload across your team.</p>
        </header>

                <div class="user-box">
            <div class="user-info">
                <strong>{{ $user->Employee_Fname }} {{ $user->Employee_Lname }}</strong>
                <span>{{ $user->idEmployee }} · {{ $user->role->Role_name }}</span>
            </div>
        </div>

        @if (session("success"))
            <div class="flash-success">
                {{session("success")}}
            </div>
        @elseif (session("error"))
            <div class="flash-error">
                {{session("error")}}
            </div>
        @endif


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
        <br>

        <h4>Select Task</h4>

        <form method="GET" class="filter-card">
            <label>Teams</label><br>
            <select class="filter-select" name="Team" onchange="this.form.submit()">
                @foreach ($Teams as $te)
                <option value="{{ $te->idTeam }}" @selected($Team == $te->idTeam)>{{ $te->TeamName }}</option>
                @endforeach
            </select>
            <label>Tasks</label><br>
            <select class="filter-select" name="Task" onchange="this.form.submit()">
                @foreach ($Tasks as $t)
                    <option value="{{ $t->idTask }}" @selected($Task == $t->idTask)>{{ $t->NameTask }}</option>
                @endforeach
            </select>
        </form>

        

        @if ($Task)
            <div class="select">
                <form action="{{ route('TLassign_store') }}" method="post">
                    @csrf
                    <input type="hidden" name="team_id" value="{{ $Team}}">
                    <input type="hidden" name="task_id" value="{{ $Task }}">

                    <div class="row">
                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-select-all">Select  All</button>
                            <button type="button" class="btn btn-outline-danger btn-sm" id="btn-clear-all">clear </button>
                        </div>
                        @foreach ($Members as $Member)
                            @php
                                $isAssigned = $Member->taskAssignments->contains('idTask', $Task);
                            @endphp

                            <div class="col-md-4 mb-3">
                                <label class="employee-box">
                                    <input type="checkbox" name="employees[]" value="{{ $Member->Employee->idEmployee }}" @checked($isAssigned)>
                                    <div class="employee-info">
                                        <h5>{{ $Member->Employee->Employee_Fname }} {{ $Member->Employee->Employee_Lname }}</h5>
                                        <p>
                                            ID: {{ $Member->Employee->idEmployee }}
                                            Task: {{ $Member->task_count }}
                                            Weight: {{ $Member->workload }}
                                        </p>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-primary" onclick="return are_you_sure()">Save AssignTask</button>
                </form>
            </div>
        @endif

        <script>
            function are_you_sure() {
                return confirm("Are you sure you want to assign this task?");
            }

            const btnAll = document.getElementById('btn-select-all');
            const btnClear = document.getElementById('btn-clear-all');
            const boxes = () => document.querySelectorAll('input[name="employees[]"]');

            if (btnAll) {
                btnAll.addEventListener('click', () => boxes().forEach(c => c.checked = true));
            }
            if (btnClear) {
                btnClear.addEventListener('click', () => boxes().forEach(c => c.checked = false));
            }
        </script>

    </main>
</body>

</html>