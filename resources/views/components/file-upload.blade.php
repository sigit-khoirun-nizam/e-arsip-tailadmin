@props(['name', 'label' => null, 'required' => false])

<div class="mb-4" x-data="{ 
    files: [],
    handleFileChange(e) {
        this.files = Array.from(e.target.files).map(file => ({
            name: file.name,
            size: (file.size / 1024 / 1024).toFixed(2) + ' MB',
            type: file.type
        }));
    }
}">
    @if($label)
        <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ $label }}
            @if($required && $required !== 'false')
                <span class="text-error-500">*</span>
            @endif
        </label>
    @endif

    <div class="flex items-center justify-center w-full">
        <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer bg-transparent border-gray-300 hover:border-brand-500 dark:border-gray-700 dark:hover:border-brand-500 transition-colors">
            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                <!-- Upload Icon -->
                <svg class="w-8 h-8 mb-3 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                    <span class="font-semibold">Klik untuk mengunggah</span> atau seret dan lepas berkas
                </p>
                <p class="text-xs text-gray-400">PDF, Word, Excel, atau Gambar (Maks 20MB per berkas)</p>
            </div>
            <input type="file" name="{{ $name }}" class="hidden" @change="handleFileChange" {{ ($required && $required !== 'false') ? 'required' : '' }} {{ $attributes }} />
        </label>
    </div>

    <!-- Preview details for multiple files -->
    <div class="space-y-2 mt-4" x-show="files.length > 0">
        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Berkas Terpilih:</p>
        <template x-for="(file, index) in files" :key="index">
            <div class="p-3 bg-gray-50 dark:bg-gray-800/30 border border-gray-200 dark:border-gray-800 rounded-xl flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-brand-50 text-brand-500 rounded-lg dark:bg-brand-500/10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200" x-text="file.name"></p>
                        <p class="text-xs text-gray-400" x-text="file.size"></p>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @error($name)
        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
    @enderror
</div>
