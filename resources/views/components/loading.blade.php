@props(['type' => 'spinner'])

@if($type === 'skeleton')
    <div {{ $attributes->merge(['class' => 'animate-pulse space-y-4']) }}>
        <div class="h-4 bg-gray-200 dark:bg-gray-800 rounded-lg w-1/3"></div>
        <div class="h-10 bg-gray-200 dark:bg-gray-800 rounded-xl"></div>
        <div class="h-10 bg-gray-200 dark:bg-gray-800 rounded-xl w-5/6"></div>
    </div>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center py-6']) }}>
        <div class="animate-spin rounded-full h-8 w-8 border-4 border-gray-300 border-t-brand-500"></div>
    </div>
@endif
