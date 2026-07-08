@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Detail Rak & Daftar Box" />

    <div class="space-y-6">
        <!-- Rack Details Card -->
        <x-card title="Informasi Rak Arsip" subtitle="Informasi penempatan fisik rak penyimpanan kearsipan di dalam gudang.">
            <x-slot:header>
                <x-button variant="secondary" class="px-3 py-1.5 text-xs" onclick="window.location='{{ route('racks.index') }}'">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </x-button>
            </x-slot:header>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-6 p-2 text-sm">
                <div>
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode Rak</span>
                    <span class="block mt-1 font-mono text-base font-bold text-gray-800 dark:text-white">{{ $rack->code }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Rak</span>
                    <span class="block mt-1 text-base font-medium text-gray-800 dark:text-white">{{ $rack->name }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Lokasi Gudang</span>
                    <span class="block mt-1 text-base font-medium text-gray-800 dark:text-white">{{ $rack->location }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Kapasitas Rak</span>
                    <span class="block mt-1 text-base font-medium text-gray-800 dark:text-white font-mono">
                        {{ $rack->archiveBoxes->count() }} / {{ $rack->capacity }} Box
                    </span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Status Rak</span>
                    <span class="inline-block mt-1">
                        @if($rack->status == 'Aktif' || $rack->status == 'aktif')
                            <x-badge color="green">Aktif</x-badge>
                        @else
                            <x-badge color="red">{{ $rack->status }}</x-badge>
                        @endif
                    </span>
                </div>
            </div>
        </x-card>

        <!-- Dynamic Grid Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left side: Box list in this Rack -->
            <div class="lg:col-span-2">
                <x-card title="Daftar Box di Dalam Rak" subtitle="Daftar box kontainer arsip yang ditempatkan pada rak ini.">
                    @if($rack->archiveBoxes->isEmpty())
                        <div class="py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Rak Kosong</h3>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Belum ada box yang dimasukkan ke dalam rak penyimpanan ini.</p>
                        </div>
                    @else
                        <x-table>
                            <x-slot:thead>
                                <tr>
                                    <th class="px-6 py-3 font-medium">Kode Box</th>
                                    <th class="px-6 py-3 font-medium">Nama Box</th>
                                    <th class="px-6 py-3 font-medium">Total Ordner</th>
                                    <th class="px-6 py-3 font-medium">Status</th>
                                    <th class="px-6 py-3 font-medium text-right">Aksi</th>
                                </tr>
                            </x-slot:thead>

                            @foreach($rack->archiveBoxes as $box)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                                    <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                                        {{ $box->code }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-800 dark:text-white font-medium">
                                        {{ $box->name }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                        <a href="{{ route('boxes.show', $box->id) }}" class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400 hover:bg-brand-100 dark:hover:bg-brand-500/20 transition-colors">
                                            {{ $box->ordners_count }} ordner
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($box->status == 'Aktif' || $box->status == 'aktif')
                                            <x-badge color="green">Aktif</x-badge>
                                        @elseif($box->status == 'Penuh')
                                            <x-badge color="yellow">Penuh</x-badge>
                                        @else
                                            <x-badge color="red">{{ $box->status }}</x-badge>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @can('rack.update')
                                                <form action="{{ route('racks.remove-box', [$rack->id, $box->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin mengeluarkan box ini dari Rak?')">
                                                    @csrf
                                                    <x-button type="submit" variant="danger" class="px-2.5 py-1 text-xs">
                                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                                        </svg>
                                                        Keluarkan
                                                    </x-button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </x-table>
                    @endif
                </x-card>
            </div>

            <!-- Right side: Assign Box Form -->
            @can('rack.update')
            <div>
                @if($rack->archiveBoxes->count() < $rack->capacity)
                    <x-card title="Tempatkan Box di Rak" subtitle="Masukkan box yang belum memiliki rak ke dalam rak ini.">
                        @if($availableBoxes->isEmpty())
                            <div class="py-6 text-center text-gray-500 dark:text-gray-400">
                                <p class="text-xs">Tidak ada box arsip yang tersedia untuk ditempatkan. Semua box sudah berada di dalam rak.</p>
                            </div>
                        @else
                            <form action="{{ route('racks.add-box', $rack->id) }}" method="POST" class="space-y-4">
                                @csrf
                                <x-select name="archive_box_id" label="Pilih Box Arsip" required="true">
                                    <option value="">-- Pilih Box --</option>
                                    @foreach($availableBoxes as $box)
                                        <option value="{{ $box->id }}">
                                            {{ $box->code }} - {{ $box->name }} ({{ $box->ordners()->count() }} ordner)
                                        </option>
                                    @endforeach
                                </x-select>

                                <x-button type="submit" variant="primary" class="w-full justify-center">
                                    Masukkan ke Rak
                                </x-button>
                            </form>
                        @endif
                    </x-card>
                @else
                    <x-card title="Tempatkan Box di Rak" subtitle="Rak ini sudah penuh.">
                        <div class="p-4 bg-error-55 dark:bg-error-500/10 rounded-lg text-error-700 dark:text-error-400 text-xs font-medium">
                            Kapasitas rak penyimpanan ini telah penuh (Maksimal {{ $rack->capacity }} Box). Silakan keluarkan box yang ada terlebih dahulu untuk menempatkan box baru.
                        </div>
                    </x-card>
                @endif
            </div>
            @endcan
        </div>
    </div>
@endsection
