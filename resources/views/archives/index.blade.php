@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Arsip Dokumen" />

    <x-card title="Daftar Arsip Digital" subtitle="Pencarian dan pengaksesan dokumen digital yang aman milik koperasi.">
        <x-slot:header>
            <div class="flex items-center justify-between w-full">
                <div></div>
                @can('archive.create')
                    <x-button variant="primary" onclick="window.location='{{ route('archives.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Unggah Arsip
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        <!-- Filter Panel -->
        <div class="mb-6 p-4 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-white/[0.01]">
            <form method="GET" action="{{ route('archives.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    <!-- Search Input -->
                    <div>
                        <label for="search" class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Cari Kata Kunci</label>
                        <input 
                            type="text" 
                            name="search" 
                            id="search"
                            value="{{ request('search') }}" 
                            placeholder="Cari kode/judul..." 
                            class="h-10 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-805 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                        />
                    </div>

                    <!-- Category Filter -->
                    <div x-data="{
                        open: false,
                        search: '',
                        selectedId: '{{ request('category_id') }}',
                        selectedName: '{{ request('category_id') ? $categories->firstWhere('id', request('category_id'))?->name : 'Semua Kategori' }}',
                        options: [
                            { id: '', name: 'Semua Kategori' },
                            @foreach($categories as $category)
                            { id: '{{ $category->id }}', name: '{{ addslashes($category->name) }}' },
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
                            $refs.catInput.value = opt.id;
                        }
                    }" class="relative">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Kategori</label>
                        <input type="hidden" name="category_id" x-ref="catInput" :value="selectedId">
                        <button type="button" @click="open = !open" @click.outside="open = false" 
                            class="h-10 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-left text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center">
                            <span x-text="selectedName"></span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition 
                            class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2">
                            <input type="text" x-model="search" placeholder="Cari kategori..." 
                                class="h-8 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-2 py-1 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                @click.stop>
                            <div class="space-y-1">
                                <template x-for="opt in filteredOptions" :key="opt.id">
                                    <button type="button" @click="selectOption(opt)" 
                                        class="w-full text-left px-2 py-1.5 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-700 dark:text-gray-300 block"
                                        x-text="opt.name">
                                    </button>
                                </template>
                                <div x-show="filteredOptions.length === 0" class="text-xs text-gray-400 p-2 text-center">Tidak ditemukan</div>
                            </div>
                        </div>
                    </div>

                    <!-- Unit Filter (if Super Admin) -->
                    @if(auth()->user()->hasRole('Super Admin'))
                        <div x-data="{
                            open: false,
                            search: '',
                            selectedId: '{{ request('unit_id') }}',
                            selectedName: '{{ request('unit_id') ? $units->firstWhere('id', request('unit_id'))?->name : 'Semua Divisi' }}',
                            options: [
                                { id: '', name: 'Semua Divisi' },
                                @foreach($units as $unit)
                                { id: '{{ $unit->id }}', name: '{{ addslashes($unit->name) }}' },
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
                                $refs.unitInput.value = opt.id;
                            }
                        }" class="relative">
                            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Divisi / Unit</label>
                            <input type="hidden" name="unit_id" x-ref="unitInput" :value="selectedId">
                            <button type="button" @click="open = !open" @click.outside="open = false" 
                                class="h-10 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-left text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open" x-transition 
                                class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2">
                                <input type="text" x-model="search" placeholder="Cari divisi..." 
                                    class="h-8 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-2 py-1 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                    @click.stop>
                                <div class="space-y-1">
                                    <template x-for="opt in filteredOptions" :key="opt.id">
                                        <button type="button" @click="selectOption(opt)" 
                                            class="w-full text-left px-2 py-1.5 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-700 dark:text-gray-300 block"
                                            x-text="opt.name">
                                        </button>
                                    </template>
                                    <div x-show="filteredOptions.length === 0" class="text-xs text-gray-400 p-2 text-center">Tidak ditemukan</div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Divisi / Unit</label>
                            <input type="text" disabled value="{{ auth()->user()->unit?->name }}" class="h-10 w-full rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-800/40 px-3 py-1.5 text-xs text-gray-400" />
                        </div>
                    @endif

                    <!-- Ordner Filter -->
                    <div x-data="{
                        open: false,
                        search: '',
                        selectedId: '{{ request('ordner_id') }}',
                        selectedName: '{{ request('ordner_id') ? $ordners->firstWhere('id', request('ordner_id'))?->code : 'Semua Ordner' }}',
                        options: [
                            { id: '', name: 'Semua Ordner' },
                            @foreach($ordners as $ordner)
                            { id: '{{ $ordner->id }}', name: '{{ addslashes($ordner->code) }}' },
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
                            $refs.ordnerInput.value = opt.id;
                        }
                    }" class="relative">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Ordner</label>
                        <input type="hidden" name="ordner_id" x-ref="ordnerInput" :value="selectedId">
                        <button type="button" @click="open = !open" @click.outside="open = false" 
                            class="h-10 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-left text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center">
                            <span x-text="selectedName"></span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition 
                            class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2">
                            <input type="text" x-model="search" placeholder="Cari ordner..." 
                                class="h-8 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-2 py-1 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                @click.stop>
                            <div class="space-y-1">
                                <template x-for="opt in filteredOptions" :key="opt.id">
                                    <button type="button" @click="selectOption(opt)" 
                                        class="w-full text-left px-2 py-1.5 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-700 dark:text-gray-300 block"
                                        x-text="opt.name">
                                    </button>
                                </template>
                                <div x-show="filteredOptions.length === 0" class="text-xs text-gray-400 p-2 text-center">Tidak ditemukan</div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div x-data="{
                        open: false,
                        search: '',
                        selectedId: '{{ request('status') }}',
                        selectedName: '{{ request('status') == '12' ? 'Draft / 12' : (request('status') == '19' ? 'Menunggu Persetujuan / 19' : (request('status') == '29' ? 'Disetujui / 29' : (request('status') == '30' ? 'Ditolak / 30' : 'Semua Status'))) }}',
                        options: [
                            { id: '', name: 'Semua Status' },
                            { id: '12', name: 'Draft / 12' },
                            { id: '19', name: 'Menunggu Persetujuan / 19' },
                            { id: '29', name: 'Disetujui / 29' },
                            { id: '30', name: 'Ditolak / 30' }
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
                            $refs.statusInput.value = opt.id;
                        }
                    }" class="relative">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Status</label>
                        <input type="hidden" name="status" x-ref="statusInput" :value="selectedId">
                        <button type="button" @click="open = !open" @click.outside="open = false" 
                            class="h-10 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-left text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center">
                            <span x-text="selectedName"></span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition 
                            class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2">
                            <input type="text" x-model="search" placeholder="Cari status..." 
                                class="h-8 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-2 py-1 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                @click.stop>
                            <div class="space-y-1">
                                <template x-for="opt in filteredOptions" :key="opt.id">
                                    <button type="button" @click="selectOption(opt)" 
                                        class="w-full text-left px-2 py-1.5 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-700 dark:text-gray-300 block"
                                        x-text="opt.name">
                                    </button>
                                </template>
                                <div x-show="filteredOptions.length === 0" class="text-xs text-gray-400 p-2 text-center">Tidak ditemukan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end items-center gap-3 pt-2 border-t border-gray-100 dark:border-gray-800">
                    @if(request()->anyFilled(['search', 'category_id', 'unit_id', 'status', 'ordner_id']))
                        <a href="{{ route('archives.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white">
                            Bersihkan Filter
                        </a>
                    @endif
                    <x-button type="submit" variant="secondary" class="h-9 py-1 px-4 text-xs">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Terapkan Filter
                    </x-button>
                </div>
            </form>
        </div>

        @if($archives->isEmpty())
            <x-empty-state 
                title="Arsip Tidak Ditemukan" 
                message="Tidak ada dokumen digital yang cocok dengan filter atau kriteria pencarian Anda." 
                actionLabel="Unggah Arsip" 
                actionUrl="{{ route('archives.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Kode Arsip</th>
                        <th class="px-6 py-3 font-medium">Judul Dokumen</th>
                        <th class="px-6 py-3 font-medium">Kategori</th>
                        <th class="px-6 py-3 font-medium">Divisi</th>
                        <th class="px-6 py-3 font-medium">Lokasi Penyimpanan</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium">Berkas</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($archives as $archive)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300 text-xs">
                            {{ $archive->code }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-800 dark:text-white text-sm">{{ $archive->title }}</div>
                            @if($archive->description)
                                <div class="text-xs text-gray-400 mt-0.5">{{ Str::limit($archive->description, 50) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-650 dark:text-gray-355">
                            {{ $archive->category?->name }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 dark:text-gray-300">
                            {{ $archive->unit?->name }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 dark:text-gray-300">
                            @if($archive->ordner)
                                <div class="font-medium text-gray-700 dark:text-gray-200">Ordner: {{ $archive->ordner->code }}</div>
                                @if($archive->ordner->archiveBox)
                                    <div class="text-[10px] text-gray-400">Box: {{ $archive->ordner->archiveBox->code }}</div>
                                    @if($archive->ordner->archiveBox->archiveRack)
                                        <div class="text-[10px] text-gray-400">Rak: {{ $archive->ordner->archiveBox->archiveRack->code }}</div>
                                    @endif
                                @endif
                            @endif
                            @if($archive->shelf_code)
                                <div class="text-gray-400 mt-0.5">Custom Lokasi: {{ $archive->shelf_code }}</div>
                            @endif
                            @if(!$archive->ordner && !$archive->shelf_code)
                                <span class="text-gray-400">Hanya Digital</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($archive->status == '12')
                                <x-badge color="gray">Draft / 12</x-badge>
                            @elseif($archive->status == '19')
                                <x-badge color="yellow">Menunggu Persetujuan / 19</x-badge>
                            @elseif($archive->status == '29')
                                <x-badge color="green">Disetujui / 29</x-badge>
                            @elseif($archive->status == '30')
                                <x-badge color="red">Ditolak / 30</x-badge>
                            @else
                                <x-badge color="purple">{{ $archive->status }}</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $latestFile = $archive->archiveFiles->sortByDesc('created_at')->first();
                            @endphp
                            @if($latestFile)
                                <a href="{{ asset('storage/' . $latestFile->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                    Lihat File
                                </a>
                            @else
                                <span class="text-gray-400 italic text-[11px]">Tidak ada berkas</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('archives.show', $archive->id) }}'">
                                    Detail
                                </x-button>
                                @can('archive.update')
                                    <x-button variant="secondary" class="px-2.5 py-1 text-xs bg-yellow-500 hover:bg-yellow-600 text-white border-transparent" onclick="window.location='{{ route('archives.edit', $archive->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('archive.delete')
                                    <form action="{{ route('archives.destroy', $archive->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin memindahkan arsip ini ke sampah?')">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="danger" class="px-2.5 py-1 text-xs">
                                            Hapus
                                        </x-button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="mt-4">
                {{ $archives->links() }}
            </div>
        @endif
    </x-card>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Select2 Custom Styling to Match TailAdmin and Tailwind */
        .select2-container {
            width: 100% !important;
        }
        
        .select2-container--default .select2-selection--single {
            background-color: transparent !important;
            border: 1px solid #d1d5db !important; /* border-gray-300 */
            border-radius: 0.5rem !important; /* rounded-lg */
            height: 2.5rem !important; /* h-10 */
            font-size: 0.75rem !important; /* text-xs */
            display: flex;
            align-items: center;
            outline: none !important;
            transition: all 0.2s ease;
        }
        
        .dark .select2-container--default .select2-selection--single {
            border-color: #374151 !important; /* border-gray-700 */
        }
        
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #465fff !important; /* brand-500 */
            box-shadow: 0 0 0 1px #465fff !important;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1f2937 !important; /* text-gray-800 */
            padding-left: 0.75rem !important;
            padding-right: 2rem !important;
        }
        
        .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #e5e7eb !important; /* text-gray-200 */
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 2.5rem !important;
            right: 8px !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #6b7280 transparent transparent transparent !important; /* gray-500 */
            border-width: 5px 4px 0 4px !important;
        }
        
        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #6b7280 transparent !important;
            border-width: 0 4px 5px 4px !important;
        }
        
        /* Dropdown Box styling */
        .select2-dropdown {
            background-color: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 0.5rem !important;
            font-size: 0.75rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
            z-index: 1000 !important;
            overflow: hidden;
            margin-top: 4px !important;
        }
        
        .dark .select2-dropdown {
            background-color: #1e293b !important; /* slate-800 */
            border-color: #334155 !important; /* slate-700 */
        }
        
        /* Search Box inside Dropdown */
        .select2-container--default .select2-search--dropdown {
            padding: 8px !important;
        }
        
        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #d1d5db !important;
            border-radius: 0.375rem !important;
            padding: 6px 10px !important;
            outline: none !important;
            font-size: 0.75rem !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        
        .dark .select2-container--default .select2-search--dropdown .select2-search__field {
            border-color: #374151 !important;
            background-color: #0f172a !important; /* slate-900 */
            color: #ffffff !important;
        }
        
        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #465fff !important;
        }
        
        /* Options List styling */
        .select2-results__options {
            max-height: 200px !important;
            padding: 4px !important;
        }
        
        .select2-results__option {
            padding: 6px 10px !important;
            border-radius: 0.375rem !important;
            margin-bottom: 2px !important;
            transition: background 0.15s ease;
        }
        
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #f1f5f9 !important; /* slate-100 */
            color: #1f2937 !important;
        }
        
        .dark .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: #334155 !important; /* slate-700 */
            color: #ffffff !important;
        }
        
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #465fff !important; /* brand-500 */
            color: #ffffff !important;
        }
        
        .select2-results__option {
            color: #1f2937 !important;
        }
        
        .dark .select2-results__option {
            color: #cbd5e1 !important;
        }
    </style>
@endpush

@push('scripts')
    <!-- jQuery and Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            const config = {
                minimumResultsForSearch: 0, // Show search box always
                width: 'resolve'
            };
            
            if ($('#category_id').length) $('#category_id').select2(config);
            if ($('#unit_id').length) $('#unit_id').select2(config);
            if ($('#ordner_id').length) $('#ordner_id').select2(config);
            if ($('#status').length) $('#status').select2(config);
        });
    </script>
@endpush
