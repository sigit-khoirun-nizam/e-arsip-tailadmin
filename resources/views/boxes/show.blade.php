@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Detail Box & Daftar Ordner" />

    <div class="space-y-6">
        <!-- Box Details Card -->
        <x-card title="Informasi Box Arsip" subtitle="Informasi penempatan fisik box di gudang kearsipan.">
            <x-slot:header>
                <div class="flex items-center gap-2">
                    <x-button variant="secondary" class="px-3 py-1.5 text-xs" onclick="window.location='{{ route('boxes.index') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali
                    </x-button>
                    <x-button variant="primary" class="px-3 py-1.5 text-xs" onclick="window.open('{{ route('boxes.print', $box->id) }}', '_blank')">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Cetak Label (Tanpa Kode Arsip)
                    </x-button>
                    <x-button variant="success" class="px-3 py-1.5 text-xs text-white" onclick="window.open('{{ route('boxes.print', $box->id) }}?with_archives=1', '_blank')">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Cetak Label + Kode Arsip
                    </x-button>
                </div>
            </x-slot:header>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 p-2">
                <div>
                    <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider dark:text-gray-400">Kode Box</span>
                    <span class="block mt-1 font-mono text-base font-bold text-gray-800 dark:text-white">{{ $box->code }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider dark:text-gray-400">Nama Box</span>
                    <span class="block mt-1 text-base font-medium text-gray-800 dark:text-white">{{ $box->name }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider dark:text-gray-400">Rak Penyimpanan</span>
                    <span class="block mt-1 text-base font-medium text-gray-800 dark:text-white">
                        {{ $box->archiveRack?->name }} ({{ $box->archiveRack?->code }})
                    </span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider dark:text-gray-400">Status Box</span>
                    <span class="inline-block mt-1">
                        @if($box->status == 'Aktif' || $box->status == 'aktif')
                            <x-badge color="green">Aktif</x-badge>
                        @elseif($box->status == 'Penuh')
                            <x-badge color="yellow">Penuh</x-badge>
                        @else
                            <x-badge color="red">{{ $box->status }}</x-badge>
                        @endif
                    </span>
                </div>
            </div>
        </x-card>
 
        <!-- Add Ordner to Box Card (Only visible to box editors) -->
        @can('box.update')
            @if($availableOrdners->isNotEmpty())
                <x-card title="Tambah Ordner ke Box" subtitle="Pilih ordner yang belum ditempatkan ke dalam box ini.">
                    <form method="POST" action="{{ route('boxes.add-ordner', $box->id) }}" class="flex flex-col sm:flex-row items-end gap-4">
                        @csrf
                        <div class="flex-1 min-w-0">
                            <x-select 
                                name="ordner_id" 
                                label="Pilih Ordner" 
                                required="true"
                                class="select2-searchable"
                            >
                                <option value="">-- Pilih Ordner --</option>
                                @foreach($availableOrdners as $available)
                                    <option value="{{ $available->id }}">
                                        {{ $available->code }} (Kategori: {{ $available->category?->name }}, Divisi: {{ $available->unit?->short_name }})
                                    </option>
                                @endforeach
                            </x-select>
                        </div>
                        <div class="pb-4">
                            <x-button type="submit" variant="primary" class="h-11">
                                Tambahkan ke Box
                            </x-button>
                        </div>
                    </form>
                </x-card>
            @endif
        @endcan
 
        <!-- Ordner List Card -->
        <x-card title="Daftar Ordner di Dalam Box" subtitle="Daftar map ordner yang tersimpan di dalam box kontainer ini.">
            @if($box->ordners->isEmpty())
                <div class="py-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Box Kosong</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Belum ada ordner yang ditempatkan di dalam box ini.</p>
                </div>
            @else
                <div x-data="{ searchQuery: '' }">
                    <div class="mb-4">
                        <input 
                            type="text" 
                            x-model="searchQuery" 
                            placeholder="Cari kode ordner / kategori..." 
                            class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-xs text-gray-805 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                        />
                    </div>
                    
                    <x-table>
                        <x-slot:thead>
                            <tr>
                                <th class="px-6 py-3 font-medium">Kode Ordner</th>
                                <th class="px-6 py-3 font-medium">Unit Kerja</th>
                                <th class="px-6 py-3 font-medium">Kategori</th>
                                <th class="px-6 py-3 font-medium">Periode</th>
                                <th class="px-6 py-3 font-medium">Tanggal Retensi</th>
                                <th class="px-6 py-3 font-medium">Total Arsip</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </x-slot:thead>
 
                        @foreach($box->ordners as $ordner)
                            <tr x-show="searchQuery === '' || '{{ strtolower($ordner->code) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($ordner->category?->name) }}'.includes(searchQuery.toLowerCase())" class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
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
                            <td class="px-6 py-4 text-gray-650 dark:text-gray-300 font-mono">
                                {{ $ordner->retention_expires_at ? $ordner->retention_expires_at->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-800 dark:text-white font-medium">
                                <a href="{{ route('archives.index', ['ordner_id' => $ordner->id]) }}" class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400 hover:bg-brand-100 dark:hover:bg-brand-500/20 transition-colors">
                                    {{ $ordner->archives_count }} berkas
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                @if($ordner->status == 'Aktif' || $ordner->status == 'aktif')
                                    <x-badge color="green">Aktif</x-badge>
                                @else
                                    <x-badge color="red">{{ $ordner->status }}</x-badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @can('box.update')
                                        <form action="{{ route('boxes.remove-ordner', [$box->id, $ordner->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin mengeluarkan ordner ini dari Box?')">
                                            @csrf
                                            <x-button type="submit" variant="danger" class="px-2.5 py-1 text-xs">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                                </svg>
                                                Keluarkan dari Box
                                            </x-button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                </div>
            @endif
        </x-card>
    </div>
@endsection
