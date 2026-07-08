@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'required' => false,
    'placeholder' => '',
    'helpText' => null
])

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ $label }}
            @if($required && $required !== 'false')
                <span class="text-error-500">*</span>
            @endif
        </label>
    @endif

    @if($type === 'date')
        <div class="relative">
            <input
                type="date"
                name="{{ $name }}"
                id="{{ $name }}"
                value="{{ old($name, $value) }}"
                placeholder="{{ $placeholder }}"
                {{ ($required && $required !== 'false') ? 'required' : '' }}
                {{ $attributes->merge(['class' => 'dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border ' . ($errors->has($name) ? 'border-error-500' : 'border-gray-300 dark:border-gray-700') . ' bg-transparent bg-none px-4 py-2.5 pr-11 pl-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30']) }}
                onclick="this.showPicker()"
            />
            <span class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.66659 1.5415C7.0808 1.5415 7.41658 1.87729 7.41658 2.2915V2.99984H12.5833V2.2915C12.5833 1.87729 12.919 1.5415 13.3333 1.5415C13.7475 1.5415 14.0833 1.87729 14.0833 2.2915V2.99984L15.4166 2.99984C16.5212 2.99984 17.4166 3.89527 17.4166 4.99984V7.49984V15.8332C17.4166 16.9377 16.5212 17.8332 15.4166 17.8332H4.58325C3.47868 17.8332 2.58325 16.9377 2.58325 15.8332V7.49984V4.99984C2.58325 3.89527 3.47868 2.99984 4.58325 2.99984L5.91659 2.99984V2.2915C5.91659 1.87729 6.25237 1.5415 6.66659 1.5415ZM6.66659 4.49984H4.58325C4.30711 4.49984 4.08325 4.7237 4.08325 4.99984V6.74984H15.9166V4.99984C15.9166 4.7237 15.6927 4.49984 15.4166 4.49984H13.3333H6.66659ZM15.9166 8.24984H4.08325V15.8332C4.08325 16.1093 4.30711 16.3332 4.58325 16.3332H15.4166C15.6927 16.3332 15.9166 16.1093 15.9166 15.8332V8.24984Z" fill="currentColor"></path>
                </svg>
            </span>
        </div>
    @elseif($type === 'password')
        <div x-data="{ showPassword: false }" class="relative">
            <input
                x-bind:type="showPassword ? 'text' : 'password'"
                name="{{ $name }}"
                id="{{ $name }}"
                value="{{ old($name, $value) }}"
                placeholder="{{ $placeholder }}"
                {{ ($required && $required !== 'false') ? 'required' : '' }}
                {{ $attributes->merge(['class' => 'w-full rounded-lg border ' . ($errors->has($name) ? 'border-error-500 focus:ring-error-500 focus:border-error-500' : 'border-gray-300 dark:border-gray-700 focus:ring-brand-500 focus:border-brand-500') . ' bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03]']) }}
            />
            <button
                type="button"
                x-on:click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 cursor-pointer"
            >
                <!-- Eye Icon (hidden state) -->
                <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <!-- Eye Off Icon (visible state) -->
                <svg x-show="showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
            </button>
        </div>
    @else
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            {{ ($required && $required !== 'false') ? 'required' : '' }}
            {{ $attributes->merge(['class' => 'w-full rounded-lg border ' . ($errors->has($name) ? 'border-error-500 focus:ring-error-500 focus:border-error-500' : 'border-gray-300 dark:border-gray-700 focus:ring-brand-500 focus:border-brand-500') . ' bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03]']) }}
        />
    @endif

    @if($helpText)
        <p class="text-xs text-gray-400 mt-1">{{ $helpText }}</p>
    @endif

    @error($name)
        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
    @enderror
</div>
