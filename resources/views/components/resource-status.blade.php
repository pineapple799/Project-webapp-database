@props(['status'])

@php
    $label = trim((string) $status);
    $statusClass = match (strtolower($label)) {
        'active', 'completed', 'complete' => 'success',
        'review', 'pending' => 'warning',
        'in progress', 'team leader', 'member' => 'info',
        'on hold', 'cancelled', 'rejected' => 'danger',
        default => 'neutral',
    };
@endphp

<span {{ $attributes->class(['resource-status', 'resource-status--' . $statusClass]) }}>
    {{ $label !== '' ? $label : '—' }}
</span>
