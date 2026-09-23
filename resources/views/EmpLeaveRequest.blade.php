<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Leave Management System</h1>
    <p>Manage your leaves and view history</p>
    <table border=1>
        <tr>
            <td>Leave Request Form</td>
        </tr>
        <form action="{{}}" method="POST">

        </form>
    </table>

    <table border=1>
        <tr>
            <td>Leave history</td>
        </tr>
        <tr>
            <td>Leave Date</td>
            <td>Reason</td>
            <td>Status</td>
        </tr>
        @foreach ($LeaveRequests as $LeaveRequest)
        <tr>
            <td>
                {{ $LeaveRequest->start_date }}
                @if ($LeaveRequest->end_date)
                    - {{ $LeaveRequest->end_date }}
                @endif
            </td>
            <td>
                {{ $LeaveRequest->reason }}
            </td>
            <td>
                {{ $LeaveRequest->Status }}
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>