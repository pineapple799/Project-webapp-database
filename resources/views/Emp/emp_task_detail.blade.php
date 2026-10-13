
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/emp.css') }}">

    <title>Task Detail</title>
</head>

<body>

    @include('Emp.nav')

    <main class="emp-main task-detail-page">

        <a href="{{ route('EmpTask') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to My Tasks</span>
        </a>

        <header class="dashboard-header task-detail-header">
            <h1>Task Detail</h1>
            <p>Review task information, requirements and submit your completed work.</p>
        </header>

        @if (session('success'))
            <div class="alert alert-success task-alert">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger task-alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger task-alert">
                <strong>
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Please check the following:
                </strong>

                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeachรด
                </ul>
            </div>
        @endif

        <div class="task-detail-grid">

            <!-- LEFT COLUMN -->
            <div class="task-detail-left">

                <!-- Task Information -->
                <section class="detail-card task-info-card">

                    <div class="status-row">
                        <span class="status-badge">
                        <i class="fa-solid fa-circle"></i>
                        {{ $status ?? 'Not Submitted' }}
                    </span>

                        <span class="task-id">
                            ID: {{ $task->idTask }}
                        </span>
                    </div>

                    <h2 class="task-detail-title">
                        {{ $task->NameTask }}
                    </h2>

                    <p class="project-name">
                        Project:
                        <strong>
                            {{ $task->project->Project_name ?? 'No Project' }}
                        </strong>
                    </p>

                    <div class="task-meta">
                        <div class="task-meta-item">
                            <span>Project ID</span>
                            <strong>{{ $task->idProject }}</strong>
                        </div>

                        <div class="task-meta-item">
                            <span>Task ID</span>
                            <strong>{{ $task->idTask }}</strong>
                        </div>
                    </div>

                </section>

                <!-- Requirements -->
                <section class="detail-card task-requirements-card">

                    <div class="section-title">
                        <i class="fa-regular fa-file-lines"></i>
                        <h3>Requirements &amp; Scope</h3>
                    </div>

                    <p class="description">
                        {{ $task->project->Description ?? 'No requirements available.' }}
                    </p>

                </section>

            </div>

            <!-- RIGHT COLUMN -->
            <div class="task-detail-right">

                <section class="submit-card task-submission-card">

                    <div class="submission-header">
                        <div class="submission-icon">
                            <i class="fa-solid fa-paper-plane"></i>
                        </div>

                        <h3>Submit Task Deliverable</h3>

                        <p class="submit-description">
                            Submit your completed work to the team leader for review.
                        </p>
                    </div>

                    <!-- Submission Form -->
                    <form
                        action="{{ route('EmpTaskSubmit', ['idTask' => $task->idTask]) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="task-submit-form"
                    >
                        @csrf

                        <!-- Submission Description -->
                        <div class="mb-3 form-field submission-description-field">

                            <label for="submission" class="form-label">
                                <i class="fa-regular fa-pen-to-square"></i>
                                Submission Description
                            </label>

                            <textarea
                                name="submission"
                                id="submission"
                                class="form-control submission-textarea"
                                rows="4"
                                placeholder="Describe the work you have completed..."
                            >{{ old('submission', $submission->Description ?? '') }}</textarea>

                            @error('submission')
                                <small class="text-danger field-error">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <!-- Upload File -->
                        <div class="mb-3 form-field submission-file-field">

                            <label for="file" class="form-label">
                                <i class="fa-solid fa-paperclip"></i>
                                Upload File
                            </label>

                            <label for="file" class="upload-box task-upload-box">
                                <i class="fa-solid fa-cloud-arrow-up"></i>

                                <span class="upload-text">Choose a file to upload</span>

                                <small>
                                    PDF, Word, ZIP, or other supported file formats
                                </small>

                                <input
                                    type="file"
                                    name="file"
                                    id="file"
                                    class="upload-input"
                                >
                            </label>

                            <small class="text-muted field-help">
                                Select a file from your computer. Maximum size: 10 MB.
                            </small>

                            @error('file')
                                <small class="text-danger field-error">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <!-- Submit URL -->
                        <div class="mb-3 form-field submission-url-field">

                            <label for="file_url" class="form-label">
                                <i class="fa-solid fa-link"></i>
                                Work Submission URL
                            </label>

                            <input
                                type="url"
                                name="file_url"
                                id="file_url"
                                class="form-control submission-url-input"
                                placeholder="https://drive.google.com/..."
                                value="{{ old('file_url', $submission->URL ?? '') }}"
                            >

                            <small class="text-muted field-help">
                                Paste a Google Drive, GitHub, or other work-related URL.
                            </small>

                            @error('file_url')
                                <small class="text-danger field-error">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <!-- Existing Submission Information -->
                        @if (isset($submission) && $submission)

                            <div class="existing-submission">

                                <h4>
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    Previous Submission
                                </h4>

                                @if ($submission->file_path)
                                    <p class="existing-file">
                                        <i class="fa-solid fa-file"></i>
                                        Uploaded File:

                                        <a
                                            href="{{ asset('storage/' . $submission->file_path) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            {{ basename($submission->file_path) }}
                                        </a>
                                    </p>
                                @endif

                                @if ($submission->URL)
                                    <a
                                        href="{{ $submission->URL }}"
                                        class="existing-url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        Open Submitted URL
                                    </a>
                                @endif

                                @if ($submission->submitted_at)
                                    <p class="existing-date">
                                        <i class="fa-regular fa-calendar"></i>
                                        Submitted on
                                        {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d/m/Y') }}
                                    </p>
                                @endif

                                <button
                                    type="submit"
                                    form="delete-submission-form"
                                    class="btn btn-danger delete-submission-btn"
                                >
                                    <i class="fa-solid fa-trash"></i>
                                    <span>Delete Submission</span>
                                </button>

                            </div>

                        @endif

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary submit-btn task-submit-button">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Submit Task</span>
                        </button>

                    </form>

                    <!-- Delete Form -->
                    @if (isset($submission) && $submission)
                        <form
                            id="delete-submission-form"
                            action="{{ route('EmpTaskDelete', ['idTask' => $task->idTask]) }}"
                            method="POST"
                            onsubmit="return confirm('Delete this submission? This cannot be undone from the page.');"
                        >
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif

                </section>

            </div>

        </div>

    </main>

    <script>
        document.getElementById('file').addEventListener('change', function () {
            const uploadText = document.querySelector('.task-upload-box .upload-text');

            if (this.files.length > 0) {
                uploadText.textContent = this.files[0].name;
            } else {
                uploadText.textContent = 'Choose a file to upload';
            }
        });
    </script>

</body>

</html>
