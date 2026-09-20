<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Department Head Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    @include('MD.nav')

    <main class="main-content">

        <!-- =========================
             HEADER
        ========================== -->

        <header class="header-section">
            <h1>Department Head Dashboard</h1>

            <p>
                Overview of your department's teams and projects.
            </p>
        </header>


        <!-- =========================
             STATISTICS
        ========================== -->

        <section class="stats-container">

            <!-- Teams -->
            <div class="stat-card">

                <div class="icon-bg bg-blue">
                    <i class="fa-solid fa-people-group"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Teams
                    </span>

                    <h2 class="stat-value">
                        {{ $totalteam }}
                    </h2>

                </div>

            </div>


            <!-- Projects -->
            <div class="stat-card">

                <div class="icon-bg bg-light-blue">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>

                <div class="stat-info">

                    <span class="stat-title">
                        Projects
                    </span>

                    <h2 class="stat-value">
                        {{ $totalProject ?? 0 }}
                    </h2>

                </div>

            </div>

        </section>



        <section class="table-card">

            <div class="table-header">

                <div>
                </div>

            </div>


            <div class="table-wrapper">

                <table class="attendance-table">

                    <thead>

                        <tr>

                            <th>Team</th>

                            <th>Project</th>

                            <th>Process</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($projects ?? [] as $project)

                            <tr>

                                <td>
                                    {{ $project->Team->TeamName ?? '-' }}
                                </td>

                                <td>
                                    {{ $project->Project->Project_name ?? '-' }}
                                </td>

                                <td>

                                    <span class="status-badge status-ontime">
                                        {{ $project->Project->Process ?? '-' }}
                                    </span>

                                </td>
                                <td>
                                    //รอเพิ่ม status
                                </td>

                                <td>

                                    <a href="#" class="action-link">
                                        View
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" style="text-align:center;">

                                    No team or project data found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>


    </main>

</body>

</html>