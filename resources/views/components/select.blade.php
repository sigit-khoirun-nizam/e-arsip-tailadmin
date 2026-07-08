@props([
    'name',
    'label' => null,
    'required' => false,
    'helpText' => null,
    'selected' => null
])

<div class="mb-4" x-data="{
    open: false,
    search: '',
    selectedId: '',
    selectedName: '',
    options: [],
    init() {
        const selectEl = this.$refs.selectEl;
        this.syncFromSelect();
        
        // Listen for changes
        const observer = new MutationObserver(() => {
            this.syncFromSelect();
        });
        observer.observe(selectEl, { childList: true, attributes: true });

        // Poll for value changes to sync dynamic JS updates
        setInterval(() => {
            if (selectEl.value !== this.selectedId) {
                this.syncFromSelect();
            }
        }, 100);
    },
    syncFromSelect() {
        const selectEl = this.$refs.selectEl;
        this.options = Array.from(selectEl.options).map(opt => ({
            id: opt.value,
            name: opt.text
        }));
        const selectedOpt = selectEl.options[selectEl.selectedIndex];
        if (selectedOpt) {
            this.selectedId = selectedOpt.value;
            this.selectedName = selectedOpt.text;
        } else {
            this.selectedId = '';
            this.selectedName = 'Pilih';
        }
    },
    get filteredOptions() {
        const list = this.options.filter(opt => opt.id !== '');
        if (!this.search) return list;
        return list.filter(opt => opt.name.toLowerCase().includes(this.search.toLowerCase()));
    },
    selectOption(opt) {
        this.selectedId = opt.id;
        this.selectedName = opt.name;
        this.$refs.selectEl.value = opt.id;
        this.$refs.selectEl.dispatchEvent(new Event('change'));
        this.open = false;
        this.search = '';
    }
}">
    @if($label)
        <label for="{{ $name }}" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ $label }}
            @if($required && $required !== 'false')
                <span class="text-error-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative bg-transparent" :class="open ? 'z-40' : 'z-20'">
        <select
            x-ref="selectEl"
            name="{{ $name }}"
            id="{{ $name }}"
            class="hidden"
            {{ ($required && $required !== 'false') ? 'required' : '' }}
            @change="syncFromSelect()"
        >
            {{ $slot }}
        </select>

        <button type="button" @click="open = !open" @click.outside="open = false" 
            class="h-11 w-full rounded-lg border {{ $errors->has($name) ? 'border-error-500' : 'border-gray-300 dark:border-gray-700' }} bg-transparent px-4 py-2.5 text-sm text-left text-gray-800 dark:text-white/90 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center dark:bg-white/[0.03]">
            <span x-text="selectedName" :class="selectedId ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-500'"></span>
            <svg class="w-5 h-5 text-gray-455 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
        
        <div x-show="open" x-transition 
            class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2"
            style="display: none;">
            <input type="text" x-model="search" placeholder="Cari..." 
                class="h-9 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                @click.stop>
            <div class="space-y-1">
                @if(!$required || $required === 'false')
                    <button type="button" @click="selectOption({id: '', name: '-- Kosongkan pilihan --'})" 
                        class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-400 dark:text-gray-500 block">
                        -- Kosongkan pilihan --
                    </button>
                @endif
                <template x-for="opt in filteredOptions" :key="opt.id">
                    <button type="button" @click="selectOption(opt)" 
                        class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-755 dark:text-gray-300 block"
                        x-text="opt.name">
                    </button>
                </template>
                <div x-show="filteredOptions.length === 0" class="py-2 text-center text-xs text-gray-400 dark:text-gray-500">
                    Tidak ditemukan data
                </div>
            </div>
        </div>
    </div>

    @if($helpText)
        <p class="text-xs text-gray-400 mt-1">{{ $helpText }}</p>
    @endif

    @error($name)
        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
    @enderror
</div>
