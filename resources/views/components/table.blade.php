<div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
    <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-left']) }}>
        @if(isset($thead))
            <thead class="bg-gray-50 dark:bg-gray-800/40 text-xs font-semibold text-gray-500 uppercase tracking-wider dark:text-gray-400">
                {{ $thead }}
            </thead>
        @endif
        <tbody class="bg-white divide-y divide-gray-200 dark:bg-transparent dark:divide-gray-800 text-sm text-gray-700 dark:text-gray-300">
            {{ $slot }}
        </tbody>
    </table>
</div>
