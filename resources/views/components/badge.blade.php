@props(['color' => 'gray'])

@php
    $colors = [
        'gray' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
        'red' => 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500',
        'green' => 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
        'blue' => 'bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-500',
        'yellow' => 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
        'orange' => 'bg-orange-50 text-orange-700 dark:bg-orange-500/15 dark:text-orange-500',
    ];

    $class = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ' . ($colors[$color] ?? $colors['gray']);
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
</span>
