<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Leave</title>
    <link rel="stylesheet" href="{{ asset('css/MDdashboard.css') }}">

    <style>
        /* Main Layout */
        .leave-layout {
            display: grid;
            grid-template-columns: minmax(300px, 0.85fr) minmax(0, 1.5fr);
            align-items: start;
            gap: 24px;
            margin-top: 24px;
        }

        /* Left Card */
        .leave-card {
            min-width: 0;
            padding: 22px;
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(34, 55, 80, .03);
        }

        .leave-card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 1px solid #edf0f4;
        }

        .leave-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 9px;
            background: #eaf3ff;
            color: #2878dc;
            font-size: 24px;
        }

        .leave-card-heading h2,
        .history-heading h2 {
            margin: 0 0 7px;
            color: #19385f;
            font-size: 24px;
            font-weight: 600;
            line-height: 1.4;
        }

        .leave-card-heading p,
        .history-heading p {
            margin: 0;
            color: #8a95a6;
            font-size: 13px;
            line-height: 1.5;
        }

        /* Form */
        .leave-form .section-title {
            margin: 0 0 18px;
            color: #31445f;
            font-size: 14px;
            font-weight: bold;
        }

        .leave-form .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .leave-form .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .leave-form .form-group label {
            color: #445166;
            font-size: 12px;
            font-weight: 600;
        }

        .leave-form input:not([type="file"]),
        .leave-form select,
        .leave-form textarea {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #dce2ea;
            border-radius: 7px;
            background: #fff;
            color: #445166;
            font: inherit;
            font-size: 13px;
            box-sizing: border-box;
        }

        .leave-form textarea {
            min-height: 100px;
            resize: vertical;
        }

        .leave-form input:focus,
        .leave-form select:focus,
        .leave-form textarea:focus {
            outline: none;
            border-color: #2878dc;
            box-shadow: 0 0 0 3px rgba(40, 120, 220, .1);
        }

        .field-hint {
            color: #8a95a6;
            font-size: 11px;
        }

        /* File Upload */
        .file-upload {
            padding: 15px;
            border: 1px dashed #bfcde0;
            border-radius: 9px;
            background: #fafcff;
        }

        .file-upload input[type="file"] {
            display: block;
            width: 100%;
            max-width: 100%;
            margin-top: 8px;
            color: #68768a;
            font-size: 12px;
        }

        .file-upload small {
            display: block;
            margin-top: 7px;
            color: #8a95a6;
            font-size: 11px;
            line-height: 1.5;
        }

        .file-name {
            margin: 8px 0 0;
            color: #2878dc;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .error {
            color: #d05252;
            font-size: 11px;
        }

        /* Submit Button */
        .leave-form .form-actions {
            display: flex;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #edf0f4;
        }

        .leave-form .btn {
            width: 100%;
            padding: 11px 14px;
            border: 0;
            border-radius: 7px;
            background: #2878dc;
            color: white;
            font-size: 13px;
            cursor: pointer;
        }

        .leave-form .btn:hover {
            background: #1e64bd;
        }

        /* Right: Leave History */
        .leave-history {
            min-width: 0;
            margin-top: 0;
        }

        .history-heading {
            min-height: 58px;
            margin-bottom: 20px;
        }

        .leave-history .table-box {
            overflow-x: auto;
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 10px;
        }

        .leave-table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            table-layout: auto;
        }

        .leave-table th {
            padding: 14px 12px;
            background: #fafbfd;
            color: #68768a;
            font-size: 11px;
            font-weight: 600;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
        }

        .leave-table td {
            padding: 14px 12px;
            color: #4d5b70;
            font-size: 12px;
            line-height: 1.6;
            vertical-align: top;
            border-bottom: 1px solid #f0f2f6;
            overflow-wrap: anywhere;
        }

        .leave-table tr:last-child td {
            border-bottom: 0;
        }

        .leave-table .Status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            white-space: nowrap;
        }

        .leave-table .Status.green {
            background: #e8f8f0;
            color: #15945d;
        }

        .leave-table .Status.yellow {
            background: #fff7df;
            color: #b98200;
        }

        .leave-table .Status.red {
            background: #ffeded;
            color: #d05252;
        }

        .leave-table .empty {
            padding: 30px;
            text-align: center;
            color: #9aa5b5;
        }

        .leave-history .pagination {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 5px;
            padding: 14px 0;
        }

        .leave-history .pagination nav {
            width: 100%;
        }

        .leave-history .pagination a,
        .leave-history .pagination span {
            overflow-wrap: normal;
        }

        .leave-error {
            background: #ffeded;
            color: #c54a4a;
        }

        /* Responsive */
        @media (max-width: 1050px) {
            .leave-layout {
                grid-template-columns: 1fr;
            }

            .history-heading {
                min-height: auto;
            }

            .leave-form .form-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .leave-form .form-group.full {
                grid-column: 1 / -1;
            }

            .leave-form .form-actions .btn {
                width: auto;
                margin-left: auto;
            }
        }

        @media (max-width: 700px) {
            .leave-layout {
                gap: 26px;
            }

            .leave-card {
                padding: 17px;
            }

            .leave-card-heading h2,
            .history-heading h2 {
                font-size: 22px;
            }

            .leave-form .form-grid {
                grid-template-columns: 1fr;
            }

            .leave-form .form-group.full {
                grid-column: auto;
            }

            .leave-form .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    @include('MD.nav')

    <main class="main">
        {{-- Topbar --}}
        <div class="topbar">
            <div class="crumb">
                {{ auth()->user()->department->DepartmentName ?? 'Department' }}
                / My Leave
            </div>

            <div class="user">
                {{ auth()->user()->Employee_Fname }}
                {{ auth()->user()->Employee_Lname }}
            </div>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert leave-error">
                Please review the form and correct the errors.
            </div>
        @endif

        {{-- Two Column Layout --}}
        <div class="leave-layout">

            {{-- LEFT: My Leave --}}
            <section class="leave-card">
                <div class="leave-card-heading">
                    <div class="leave-icon">+</div>
                    <div>
                        <h2>My Leave</h2>
                        <p>Request leave and manage your leave history.</p>
                    </div>
                </div>

                <form class="form leave-form"
                    method="POST"
                    action="{{ route('MDLeaveStore') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <p class="section-title">Leave request details</p>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="type_Leave_idtype_Leave">
                                Leave Type *
                            </label>

                            <select id="type_Leave_idtype_Leave"
                                    name="type_Leave_idtype_Leave"
                                    required>
                                <option value="">Select a leave type</option>

                                @foreach ($leaveTypes as $leaveType)
                                    <option
                                        value="{{ $leaveType->idtype_Leave }}"
                                        @selected(old('type_Leave_idtype_Leave') == $leaveType->idtype_Leave)>
                                        {{ [
                                            'L04' => 'Maternity Leave',
                                            'L05' => 'Ordination Leave'
                                        ][$leaveType->idtype_Leave] ?? $leaveType->Type_Leave_Name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('type_Leave_idtype_Leave')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="start_date">Start Date *</label>

                            <input id="start_date"
                                   type="date"
                                   name="start_date"
                                   min="{{ today()->toDateString() }}"
                                   value="{{ old('start_date') }}"
                                   required>

                            @error('start_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="end_date">End Date *</label>

                            <input id="end_date"
                                   type="date"
                                   name="end_date"
                                   min="{{ today()->toDateString() }}"
                                   value="{{ old('end_date') }}"
                                   required>

                            @error('end_date')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label for="reason">Reason *</label>

                            <textarea id="reason"
                                      name="reason"
                                      maxlength="500"
                                      placeholder="Enter your reason for leave..."
                                      required>{{ old('reason') }}</textarea>

                            <span class="field-hint">
                                Maximum 500 characters
                            </span>

                            @error('reason')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label for="attachment">
                                Supporting Document (Optional)
                            </label>

                            <div class="file-upload">
                                <label for="attachment" class="upload-button">
                                    Choose File
                                </label>

                                <input
                                    id="attachment"
                                    type="file"
                                    name="attachment"
                                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                >

                                <small>
                                    Accepted formats: PDF, JPG, PNG, DOC, DOCX.
                                    Maximum 5 MB.
                                </small>
                            </div>

                                @error('attachment')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn" type="submit">
                            Submit Leave Request
                        </button>
                    </div>
                </form>
            </section>

            {{-- RIGHT: My Leave History --}}
            <section class="leave-history">
                <div class="history-heading">
                    <h2>My Leave History</h2>
                    <p>View the status of your submitted leave requests.</p>
                </div>

                <div class="table-box">
                    <table class="leave-table">
                        <thead>
                            <tr>
                                <th>Leave Type</th>
                                <th>Leave Dates</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($leaveRequests as $leaveRequest)
                                <tr>
                                    <td>
                                        {{ [
                                            'L04' => 'Maternity Leave',
                                            'L05' => 'Ordination Leave'
                                        ][$leaveRequest->typeLeave?->idtype_Leave]
                                        ?? $leaveRequest->typeLeave?->Type_Leave_Name
                                        ?? '—' }}
                                    </td>

                                    <td>{{ $leaveRequest->dates_display }}</td>

                                    <td>{{ $leaveRequest->reason ?? '—' }}</td>

                                    <td>
                                        <span class="Status {{
                                            $leaveRequest->Status === 'Approved'
                                                ? 'green'
                                                : ($leaveRequest->Status === 'Rejected'
                                                    ? 'red'
                                                    : 'yellow')
                                        }}">
                                            {{ $leaveRequest->Status }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $leaveRequest->reject_reason ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty">
                                        No leave requests yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $leaveRequests->links() }}
                </div>
            </section>

        </div>
    </main>
</body>
</html>
