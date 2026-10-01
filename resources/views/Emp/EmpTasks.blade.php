<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/emp.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Document</title>
</head>
<body>
    @include("Emp.nav")
    <main class="emp-main">
        <div class="dashboard-header">
            <h1>My Task</h1>
            <p>Review assigned tasks, update their progress, and submit completed work to the team leader for systematic review.</p>
        </div> 
        <div>
            All tasks under your supervision
            {{ $Tasks->count() }}
        </div>
        <div>
            In Progress
            {{ $Tasks->filter(fn($t) => $t->task->Status === 'Pending')->count() }}
        </div>
    </main>  
</body>
</html>