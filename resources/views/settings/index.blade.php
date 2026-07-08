@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Pengaturan Sistem" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Pengaturan Aplikasi & Umum" subtitle="Konfigurasi detail koperasi, format penomoran dokumen, dan aturan retensi default.">
            <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Company Name -->
                <x-input 
                    name="company_name" 
                    label="Nama Koperasi / Perusahaan" 
                    value="{{ $settings['company_name'] ?? '' }}" 
                    required="true"
                />

                <!-- Default Letter Format -->
                <x-input 
                    name="letter_format" 
                    label="Format Penomoran Memo Internal (Korin)" 
                    value="{{ $settings['letter_format'] ?? '' }}" 
                    helpText="Placeholder template: {SEQ} untuk urutan nomor, {YEAR} untuk tahun saat ini, {MONTH} untuk bulan romawi, {UNIT} untuk kode divisi (Contoh: KKUSB/KORIN/{UNIT}/{SEQ}/{YEAR})"
                    required="true"
                />

                <!-- Default Retention period -->
                <x-input 
                    name="retention_default" 
                    label="Masa Retensi Dokumen Default (Tahun)" 
                    type="number" 
                    value="{{ $settings['retention_default'] ?? '5' }}" 
                    helpText="Masa retensi default dalam satuan tahun sebelum arsip masuk ke dalam alur pemusnahan jika tidak diklasifikasikan lain."
                    required="true"
                />

                <!-- Logo Upload -->
                <div class="mb-4">
                    <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Logo Koperasi / Perusahaan
                    </label>
                    @if(isset($settings['logo']))
                        <div class="mb-3 flex items-center gap-3 p-3 border border-gray-200 dark:border-gray-800 rounded-xl bg-gray-50 dark:bg-gray-800/20 max-w-sm">
                            <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="h-12 object-contain" />
                            <span class="text-xs text-gray-400">Logo Saat Ini</span>
                        </div>
                    @endif
                    <div class="mt-2">
                        <input type="file" name="logo" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 dark:file:bg-brand-500/10 dark:file:text-brand-400 hover:file:bg-brand-100" />
                        @error('logo')
                            <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
 
                <!-- Pengurus Configuration -->
                <div class="border-t border-gray-100 dark:border-gray-800 pt-6 space-y-4">
                    <h4 class="text-sm font-semibold text-gray-850 dark:text-white">Jabatan Pengurus Koperasi</h4>
                    <p class="text-xs text-gray-500">Tentukan pengguna yang bertindak sebagai Ketua, Bendahara, dan Sekretaris Pengurus untuk kebutuhan disposisi.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Ketua Pengurus -->
                        <div x-data="{
                            open: false,
                            search: '',
                            selectedId: '{{ $settings['ketua_pengurus_id'] ?? '' }}',
                            selectedName: '{{ $settings['ketua_pengurus_id'] ?? '' ? (\App\Models\User::find($settings['ketua_pengurus_id'])?->name ?? 'Pilih Ketua') : 'Pilih Ketua' }}',
                            options: [
                                @foreach($users as $user)
                                { id: '{{ $user->id }}', name: '{{ addslashes($user->name) }} (NIK: {{ $user->nik ?? '-' }})' },
                                @endforeach
                            ],
                            get filteredOptions() {
                                if (!this.search) return this.options;
                                return this.options.filter(opt => opt.name.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            selectOption(opt) {
                                this.selectedId = opt.id;
                                this.selectedName = opt.name;
                                this.open = false;
                                this.search = '';
                            }
                        }" class="relative">
                            <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Ketua Pengurus</label>
                            <input type="hidden" name="ketua_pengurus_id" :value="selectedId">
                            
                            <button type="button" @click="open = !open" @click.outside="open = false" 
                                class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-left text-gray-800 dark:text-white/90 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center dark:bg-white/[0.03]">
                                <span x-text="selectedName" :class="selectedId ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-500'"></span>
                                <svg class="w-5 h-5 text-gray-450 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div x-show="open" x-transition 
                                class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2"
                                style="display: none;">
                                <input type="text" x-model="search" placeholder="Cari nama..." 
                                    class="h-9 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                    @click.stop>
                                <div class="space-y-1">
                                    <button type="button" @click="selectOption({id: '', name: 'Pilih Ketua'})" 
                                        class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-400 dark:text-gray-500 block">
                                        -- Kosongkan / Pilih Ketua --
                                    </button>
                                    <template x-for="opt in filteredOptions" :key="opt.id">
                                        <button type="button" @click="selectOption(opt)" 
                                            class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-755 dark:text-gray-300 block"
                                            x-text="opt.name">
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Bendahara Pengurus -->
                        <div x-data="{
                            open: false,
                            search: '',
                            selectedId: '{{ $settings['bendahara_pengurus_id'] ?? '' }}',
                            selectedName: '{{ $settings['bendahara_pengurus_id'] ?? '' ? (\App\Models\User::find($settings['bendahara_pengurus_id'])?->name ?? 'Pilih Bendahara') : 'Pilih Bendahara' }}',
                            options: [
                                @foreach($users as $user)
                                { id: '{{ $user->id }}', name: '{{ addslashes($user->name) }} (NIK: {{ $user->nik ?? '-' }})' },
                                @endforeach
                            ],
                            get filteredOptions() {
                                if (!this.search) return this.options;
                                return this.options.filter(opt => opt.name.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            selectOption(opt) {
                                this.selectedId = opt.id;
                                this.selectedName = opt.name;
                                this.open = false;
                                this.search = '';
                            }
                        }" class="relative">
                            <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Bendahara Pengurus</label>
                            <input type="hidden" name="bendahara_pengurus_id" :value="selectedId">
                            
                            <button type="button" @click="open = !open" @click.outside="open = false" 
                                class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-left text-gray-800 dark:text-white/90 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center dark:bg-white/[0.03]">
                                <span x-text="selectedName" :class="selectedId ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-500'"></span>
                                <svg class="w-5 h-5 text-gray-455 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div x-show="open" x-transition 
                                class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2"
                                style="display: none;">
                                <input type="text" x-model="search" placeholder="Cari nama..." 
                                    class="h-9 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                    @click.stop>
                                <div class="space-y-1">
                                    <button type="button" @click="selectOption({id: '', name: 'Pilih Bendahara'})" 
                                        class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-400 dark:text-gray-500 block">
                                        -- Kosongkan / Pilih Bendahara --
                                    </button>
                                    <template x-for="opt in filteredOptions" :key="opt.id">
                                        <button type="button" @click="selectOption(opt)" 
                                            class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-755 dark:text-gray-300 block"
                                            x-text="opt.name">
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Sekretaris Pengurus -->
                        <div x-data="{
                            open: false,
                            search: '',
                            selectedId: '{{ $settings['sekretaris_pengurus_id'] ?? '' }}',
                            selectedName: '{{ $settings['sekretaris_pengurus_id'] ?? '' ? (\App\Models\User::find($settings['sekretaris_pengurus_id'])?->name ?? 'Pilih Sekretaris') : 'Pilih Sekretaris' }}',
                            options: [
                                @foreach($users as $user)
                                { id: '{{ $user->id }}', name: '{{ addslashes($user->name) }} (NIK: {{ $user->nik ?? '-' }})' },
                                @endforeach
                            ],
                            get filteredOptions() {
                                if (!this.search) return this.options;
                                return this.options.filter(opt => opt.name.toLowerCase().includes(this.search.toLowerCase()));
                            },
                            selectOption(opt) {
                                this.selectedId = opt.id;
                                this.selectedName = opt.name;
                                this.open = false;
                                this.search = '';
                            }
                        }" class="relative">
                            <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Sekretaris Pengurus</label>
                            <input type="hidden" name="sekretaris_pengurus_id" :value="selectedId">
                            
                            <button type="button" @click="open = !open" @click.outside="open = false" 
                                class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-left text-gray-800 dark:text-white/90 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center dark:bg-white/[0.03]">
                                <span x-text="selectedName" :class="selectedId ? 'text-gray-880 dark:text-white' : 'text-gray-400 dark:text-gray-500'"></span>
                                <svg class="w-5 h-5 text-gray-455 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div x-show="open" x-transition 
                                class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2"
                                style="display: none;">
                                <input type="text" x-model="search" placeholder="Cari nama..." 
                                    class="h-9 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                    @click.stop>
                                <div class="space-y-1">
                                    <button type="button" @click="selectOption({id: '', name: 'Pilih Sekretaris'})" 
                                        class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-400 dark:text-gray-500 block">
                                        -- Kosongkan / Pilih Sekretaris --
                                    </button>
                                    <template x-for="opt in filteredOptions" :key="opt.id">
                                        <button type="button" @click="selectOption(opt)" 
                                            class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-755 dark:text-gray-300 block"
                                            x-text="opt.name">
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="submit" variant="primary">
                        Simpan Pengaturan
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
