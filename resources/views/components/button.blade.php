@props([
    'variant' => 'primary',
    'type' => 'button',
    'disabled' => false,
    'loading' => false
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';
    
    $variants = [
        'primary' => 'bg-brand-500 hover:bg-brand-600 text-white focus:ring-brand-500 dark:bg-brand-600 dark:hover:bg-brand-700',
        'secondary' => 'bg-gray-100 hover:bg-gray-200 text-gray-700 focus:ring-gray-500 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-300',
        'danger' => 'bg-error-500 hover:bg-error-600 text-white focus:ring-error-500 dark:bg-error-600 dark:hover:bg-error-700',
        'success' => 'bg-success-500 hover:bg-success-600 text-white focus:ring-success-500 dark:bg-success-600 dark:hover:bg-success-700',
        'warning' => 'bg-warning-500 hover:bg-warning-600 text-white focus:ring-warning-500 dark:bg-warning-600 dark:hover:bg-warning-700',
        'outline' => 'border border-gray-300 hover:bg-gray-50 text-gray-700 dark:border-gray-700 dark:hover:bg-gray-800 dark:text-gray-300'
    ];

    $class = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<button type="{{ $type }}" {{ $disabled || $loading ? 'disabled' : '' }} {{ $attributes->merge(['class' => $class]) }}>
    @if($loading)
        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-current" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    @endif
    {{ $slot }}
</button>
