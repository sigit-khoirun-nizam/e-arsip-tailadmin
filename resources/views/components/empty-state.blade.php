@props([
    'title' => 'Data Tidak Ditemukan',
    'message' => 'Belum ada catatan yang tersimpan di dalam daftar ini.',
    'actionLabel' => null,
    'actionUrl' => null
])

<div class="flex flex-col items-center justify-center p-8 text-center rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-white/[0.03] min-h-[350px]">
    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-full text-gray-400 dark:text-gray-500 mb-4">
        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"></path>
        </svg>
    </div>
    
    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-1">
        {{ $title }}
    </h3>
    
    <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm mb-6">
        {{ $message }}
    </p>

    @if($actionLabel && $actionUrl)
        <x-button variant="primary" onclick="window.location='{{ $actionUrl }}'">
            {{ $actionLabel }}
        </x-button>
    @endif
</div>
