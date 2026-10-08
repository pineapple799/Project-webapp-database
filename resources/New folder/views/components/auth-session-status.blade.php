@props([
    'Status',
])

@if ($Status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600']) }}>
        {{ $Status }}
    </div>
@endif
