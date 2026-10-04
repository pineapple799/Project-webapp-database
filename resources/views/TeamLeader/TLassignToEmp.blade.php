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
                </tr>

                @forelse($Tasks as $Task)
                    <tr>
                        <td>{{ $Task->NameTask }}</td>
                        <td>{{ $Task->Status}}</td>
                        <td>{{ $Task->created_at }}</td>
                        <td>{{ $Task->Weight }}%</td>
                    </tr>
                @empty
                    <td>
                    <td colspan="2">
                        <p>Empty</p>
                    </td>
                    </td>
                @endforelse
            </table>
        </div>
        
        
        <div class="select">
            <h4>Select Employee</h4>
            <form action="{{ route("TLassign_store") }}" method="post">
                @csrf
                <select name="task_id" class="form-select" aria-label="Default select example" >
                    <option value="" selected>-- Select Task --</option>
                    @foreach ($Tasks as $Task)
                        @if ($Task->Status == "In Progress")
                            <option value="{{ $Task->idTask }}">
                                {{ $Task->NameTask }}
                            </option>    
                        @endif
                    @endforeach
                </select>


                <div class="row">
                    @foreach ($Members as $Member)
                        <div class="col-md-4 mb-3">
                            <label class="employee-box">
                                <input type="checkbox" name="employees[]" value="{{ $Member->Employee->idEmployee }}">
                                <div class="employee-info">
                                    <h5>
                                        {{ $Member->Employee->Employee_Fname }}
                                        {{ $Member->Employee->Employee_Lname }}
                                    </h5>
                                    <p>
                                        ID: {{ $Member->Employee->idEmployee }}
                                        Task: {{$Member->task_count}}
                                        Weight: {{$Member->workload}}
                                    </p>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>



                <button type="submit" class="btn btn-primary" onclick="are_you_sure()">
                    Assign Task
                </button>
            </form>
        </div>

        <script>
            function are_you_sure() {
                return confirm("Are you sure you want to assign this task?");   
            }
        </script>

    </main>
</body>

</html>