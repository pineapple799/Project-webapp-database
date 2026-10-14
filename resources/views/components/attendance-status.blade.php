@props(['status'])

@php
    [$statusClass, $statusLabel] = match (strtolower(trim((string) $status))) {
        'on time', 'on-time', 'ontime' => ['on-time', 'On Time'],
        'late' => ['late', 'Late'],
        'leave' => ['leave', 'Leave'],
        'absent', 'no data' => ['absent', 'Absent'],
        default => ['unknown', trim((string) $status)],
    };
@endphp

<span {{ $attributes->class(['attendance-status', 'attendance-status--' . $statusClass]) }}>
    {{ $statusLabel }}
</span>
