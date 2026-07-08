@props(['title' => null, 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6 shadow-sm']) }}>
    @if($title || isset($header))
        <div class="flex items-center justify-between mb-5 pb-4 border-b border-gray-100 dark:border-gray-800">
            <div>
                @if($title)
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                        {{ $title }}
                    </h3>
                @endif
                @if($subtitle)
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
            @if(isset($header))
                <div>
                    {{ $header }}
                </div>
            @endif
        </div>
    @endif

    <div>
        {{ $slot }}
    </div>
</div>
