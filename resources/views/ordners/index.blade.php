@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Data Master Ordner" />

    <div x-data="{ 
        showMoveModal: false, 
        actionUrl: '', 
        ordnerCode: '', 
        boxId: '',
        ordnerUnitId: '',
        isSuperAdmin: {{ auth()->user()->hasRole('Super Admin') ? 'true' : 'false' }},
        open: false,
        search: '',
        options: [
            @foreach($boxes as $box)
            { id: '{{ $box->id }}', name: '{{ addslashes($box->name) }} ({{ addslashes($box->code) }}) - Lokasi: {{ addslashes($box->archiveRack?->name ?? 'Gudang') }}', unitId: '{{ $box->unit_id }}' },
            @endforeach
        ],
        get selectedName() {
            if (!this.boxId) return '-- Pilih Box Arsip --';
            const match = this.options.find(opt => opt.id == this.boxId);
            return match ? match.name : '-- Pilih Box Arsip --';
        },
        get filteredOptions() {
            let list = this.options;
            if (this.ordnerUnitId && !this.isSuperAdmin) {
                list = list.filter(opt => opt.unitId == this.ordnerUnitId);
            }
            if (!this.search) return list;
            return list.filter(opt => opt.name.toLowerCase().includes(this.search.toLowerCase()));
        },
        selectOption(opt) {
            this.boxId = opt.id;
            this.open = false;
            this.search = '';
        },
        openMoveModal(url, code, boxId, unitId) {
            this.actionUrl = url;
            this.ordnerCode = code;
            this.boxId = boxId || '';
            this.ordnerUnitId = unitId || '';
            this.showMoveModal = true;
            this.open = false;
            this.search = '';
        }
    }">
        <x-card title="Daftar Ordner Dokumen" subtitle="Kelola map ordner tempat menaruh bundel arsip di dalam box kontainer gudang.">
            <x-slot:header>
                <div class="flex items-center gap-3">
                    <form method="GET" action="{{ route('ordners.index') }}" class="relative flex items-center">
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Cari ordner..." 
                            class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                        />
                        @if(request('search'))
                            <a href="{{ route('ordners.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </a>
                        @endif
                    </form>
                    @can('ordner.create')
                        <x-button variant="primary" onclick="window.location='{{ route('ordners.create') }}'">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Ordner
                        </x-button>
                    @endcan
                </div>
            </x-slot:header>

            @if($ordners->isEmpty())
                <x-empty-state 
                    title="Tidak Ada Ordner" 
                    message="Data map ordner belum dikonfigurasi." 
                    actionLabel="Tambah Ordner" 
                    actionUrl="{{ route('ordners.create') }}" 
                />
            @else
                <x-table>
                    <x-slot:thead>
                        <tr>
                            <th class="px-6 py-3 font-medium">Kode Ordner</th>
                            <th class="px-6 py-3 font-medium">Unit Kerja</th>
                            <th class="px-6 py-3 font-medium">Kategori</th>
                            <th class="px-6 py-3 font-medium">Periode</th>
                            <th class="px-6 py-3 font-medium">Total Arsip</th>
                            <th class="px-6 py-3 font-medium">Box Arsip</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </x-slot:thead>

                    @foreach($ordners as $ordner)
                        @php
                            $isExpired = $ordner->retention_expires_at && $ordner->retention_expires_at->isPast();
                        @endphp
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                                {{ $ordner->code }}
                            </td>
                            <td class="px-6 py-4 text-gray-800 dark:text-white font-medium">
                                {{ $ordner->unit?->short_name }}
                            </td>
                            <td class="px-6 py-4 text-gray-650 dark:text-gray-300">
                                {{ $ordner->category?->name }}
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300 font-mono">
                                {{ $ordner->period }}
                            </td>
                            <td class="px-6 py-4 text-gray-800 dark:text-white font-medium">
                                <a href="{{ route('archives.index', ['ordner_id' => $ordner->id]) }}" class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400 hover:bg-brand-100 dark:hover:bg-brand-500/20 transition-colors">
                                    {{ $ordner->archives_count }} berkas
                                </a>
                            </td>
                            <td class="px-6 py-4 text-gray-655 dark:text-gray-300">
                                <div class="flex flex-col">
                                    <div>
                                        @if($ordner->archiveBox)
                                            {{ $ordner->archiveBox->name }} ({{ $ordner->archiveBox->code }})
                                        @else
                                            <span class="text-xs px-2.5 py-0.5 rounded-full font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">
                                                Di Unit Kerja
                                            </span>
                                        @endif
                                    </div>
                                    @if($isExpired)
                                        <div class="mt-1 flex items-center gap-1.5 text-xs text-error-500 font-semibold" title="Retensi Kedaluwarsa: {{ $ordner->retention_expires_at->format('d M Y') }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            Retensi Lewat
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($ordner->status == 'Aktif' || $ordner->status == 'aktif')
                                    <x-badge color="green">Aktif</x-badge>
                                @else
                                    <x-badge color="red">{{ $ordner->status }}</x-badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                    @can('ordner.update')
                                        <x-button 
                                            variant="warning" 
                                            class="px-2.5 py-1 text-xs text-white whitespace-nowrap" 
                                            @click.prevent="openMoveModal('{{ route('ordners.move-box', $ordner->id) }}', '{{ $ordner->code }}', '{{ $ordner->archive_box_id }}', '{{ $ordner->unit_id }}')"
                                        >
                                            <svg class="w-3.5 h-3.5 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                            </svg>
                                            Pindah Box
                                        </x-button>
                                    @endcan
                                    <x-button variant="secondary" class="px-2.5 py-1 text-xs whitespace-nowrap" onclick="window.location='{{ route('ordners.show', $ordner->id) }}'">
                                        Detail
                                    </x-button>
                                    @can('ordner.update')
                                        <x-button variant="outline" class="px-2.5 py-1 text-xs whitespace-nowrap" onclick="window.location='{{ route('ordners.edit', $ordner->id) }}'">
                                            Edit
                                        </x-button>
                                    @endcan
                                    @can('ordner.delete')
                                        <form action="{{ route('ordners.destroy', $ordner->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ordner ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="danger" class="px-2.5 py-1 text-xs whitespace-nowrap">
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
                    {{ $ordners->links() }}
                </div>
            @endif
        </x-card>

        <!-- Modal Pemindahan Box (AlpineJS) -->
        <div
            x-show="showMoveModal"
            style="display: none;"
            class="fixed inset-0 z-99999 overflow-y-auto"
        >
            <!-- Backdrop -->
            <div x-show="showMoveModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 transition-opacity dark:bg-gray-900/80"></div>

            <!-- Modal Content wrapper -->
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div
                    x-show="showMoveModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg dark:bg-gray-900 border border-gray-200 dark:border-gray-800"
                >
                    <form :action="actionUrl" method="POST">
                        @csrf
                        <!-- Header -->
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pindahkan Box Arsip</h3>
                            <button type="button" @click="showMoveModal = false" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="px-6 py-4 space-y-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Masa retensi aktif untuk Ordner <span class="font-semibold text-gray-800 dark:text-white" x-text="ordnerCode"></span> telah berakhir. Silakan tentukan Box arsip baru untuk pemindahan lokasi fisik dokumen.
                            </p>

                             <div class="relative" :class="open ? 'z-45' : 'z-20'">
                                <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Pilih Box Baru <span class="text-error-500">*</span></label>
                                <input type="hidden" name="archive_box_id" :value="boxId" required>
                                
                                <button type="button" @click="open = !open" @click.outside="open = false" 
                                    class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-left text-gray-800 dark:text-white/90 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center dark:bg-white/[0.03]">
                                    <span x-text="selectedName" :class="boxId ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-500'"></span>
                                    <svg class="w-5 h-5 text-gray-455 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <div x-show="open" x-transition 
                                    class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2">
                                    <input type="text" x-model="search" placeholder="Cari box..." 
                                        class="h-8 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-2 py-1 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                        @click.stop>
                                    <div class="space-y-1">
                                        <template x-for="opt in filteredOptions" :key="opt.id">
                                            <button type="button" @click="selectOption(opt)" 
                                                class="w-full text-left px-2 py-1.5 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-770 dark:text-gray-300 block"
                                                x-text="opt.name">
                                            </button>
                                        </template>
                                        <div x-show="filteredOptions.length === 0" class="text-xs text-gray-400 p-2 text-center">Tidak ditemukan</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3">
                            <x-button type="button" variant="secondary" @click="showMoveModal = false">
                                Batal
                            </x-button>
                            <x-button type="submit" variant="primary">
                                Pindahkan Box
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
