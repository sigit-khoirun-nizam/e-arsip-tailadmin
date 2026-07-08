@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Detail Ordner" />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <!-- Main Details -->
        <div class="xl:col-span-2 space-y-6">
            <x-card title="Informasi Detail Ordner" subtitle="Detail master data map ordner serta lokasi penyimpanan fisiknya.">
                <x-slot:header>
                    <div class="flex items-center gap-2">
                        <x-button variant="primary" onclick="window.open('{{ route('ordners.print', $ordner->id) }}', '_blank')">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Cetak Label Ordner
                        </x-button>
                        <x-button variant="secondary" onclick="window.location='{{ route('ordners.index') }}'">
                            Kembali
                        </x-button>
                    </div>
                </x-slot:header>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div class="space-y-4">
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Kode Ordner</span>
                            <span class="text-base font-mono font-bold text-gray-800 dark:text-white">{{ $ordner->code }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Kategori Dokumen</span>
                            <span class="text-base font-semibold text-gray-750 dark:text-gray-300">{{ $ordner->category?->name }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Unit Kerja</span>
                            <span class="text-base font-semibold text-gray-750 dark:text-gray-300">{{ $ordner->unit?->name }} ({{ $ordner->unit?->short_name }})</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Periode / Tahun</span>
                            <span class="text-base font-mono font-semibold text-gray-750 dark:text-gray-300">{{ $ordner->period }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider font-sans">Box Penyimpanan</span>
                            <span class="text-base font-semibold text-gray-750 dark:text-gray-300">
                                @if($ordner->archiveBox)
                                    {{ $ordner->archiveBox->name }} ({{ $ordner->archiveBox->code }}) - Rak: {{ $ordner->archiveBox->archiveRack?->name ?? 'Gudang' }}
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">
                                        Di Unit Kerja
                                    </span>
                                @endif
                            </span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Masa Retensi Berakhir</span>
                            <span class="text-base font-semibold text-gray-750 dark:text-gray-300 font-mono">
                                {{ $ordner->retention_expires_at ? $ordner->retention_expires_at->format('d M Y') : 'Tidak ditentukan' }}
                            </span>
                        </div>
                    </div>
                </div>
            </x-card>

            <!-- Contents of Ordner (Archives list) -->
            <x-card title="Daftar Berkas di dalam Ordner" subtitle="Menampilkan semua dokumen arsip yang tersimpan di dalam map ordner ini.">
                @if($ordner->archives->isEmpty())
                    <div class="text-center py-8 text-gray-400 text-sm">
                        Belum ada berkas arsip yang terdaftar di dalam ordner ini.
                    </div>
                @else
                    <x-table>
                        <x-slot:thead>
                            <tr>
                                <th class="px-6 py-3 font-medium">Nomor Arsip</th>
                                <th class="px-6 py-3 font-medium">Judul/Tentang</th>
                                <th class="px-6 py-3 font-medium">Tanggal</th>
                                <th class="px-6 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </x-slot:thead>
                        @foreach($ordner->archives as $archive)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors text-sm">
                                <td class="px-6 py-4 font-mono font-semibold text-gray-800 dark:text-white">
                                    {{ $archive->code }}
                                </td>
                                <td class="px-6 py-4 text-gray-650 dark:text-gray-350">
                                    {{ $archive->title }}
                                </td>
                                <td class="px-6 py-4 font-mono text-gray-600 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($archive->tanggal)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('archives.show', $archive->id) }}" class="text-xs text-brand-500 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </x-card>
        </div>

        <!-- Sidebar Summary / Visual representation -->
        <div class="space-y-6">
            <x-card title="Preview Label Spine" subtitle="Visualisasi label punggung ordner fisik.">
                <div class="flex justify-center p-6 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-150 dark:border-gray-800">
                    <!-- Mini spine representation simulating the print label -->
                    <div class="w-24 h-80 bg-white border border-gray-300 shadow-lg flex flex-row relative font-sans text-gray-800" style="width: 90px; height: 320px;">
                        <!-- Left Green bar -->
                        <div class="w-6 flex items-center justify-center relative overflow-hidden" style="width: 22px; background-color: {{ $ordner->unit?->color ?? '#10b981' }};">
                            <div class="text-[12px] font-bold text-white tracking-widest text-center whitespace-nowrap uppercase" style="transform: rotate(270deg); width: 280px;">
                                {{ $ordner->unit?->short_name }}
                            </div>
                        </div>
                        <!-- Right main content -->
                        <div class="flex-1 flex flex-col items-center justify-between p-2 text-center">
                            <!-- Logo -->
                            <img src="{{ asset('images/kkusb/logo.png') }}" class="w-10 h-10 object-contain mt-1" style="width: 32px; height: 32px;" />

                            <!-- ORDNER Text -->
                            <div class="font-mono text-xs font-bold mt-2" style="color: {{ $ordner->unit?->color ?? '#10b981' }}; letter-spacing: 0.1em;">
                                ORDNER
                            </div>

                            <!-- Category -->
                            <div class="my-auto px-1">
                                <div class="text-[5px] text-gray-400 tracking-wider uppercase">KATEGORI</div>
                                <div class="text-[7.5px] font-bold leading-tight mt-0.5 text-gray-800">
                                    {{ $ordner->category?->code }}
                                </div>
                            </div>

                            <!-- Period -->
                            <div class="mb-4">
                                <div class="text-[5px] text-gray-400 tracking-wider uppercase">PERIODE</div>
                                <div class="text-[7px] font-bold uppercase font-mono mt-0.5" style="color: {{ $ordner->unit?->color ?? '#10b981' }};">
                                    {{ $ordner->period }}
                                </div>
                            </div>

                            <!-- Bottom code box -->
                            <div class="w-full text-white rounded-md py-1 px-0.5 font-mono text-[7px] leading-tight font-bold mb-1" style="background-color: {{ $ordner->unit?->color ?? '#10b981' }};">
                                @php
                                    $parts = explode('/', $ordner->code);
                                    $codeLine1 = isset($parts[0]) && isset($parts[1]) ? $parts[0] . ' - ' . $parts[1] : $ordner->code;
                                    $codeLine2 = isset($parts[2]) ? $parts[2] : '';
                                @endphp
                                <div>{{ $codeLine1 }}</div>
                                @if($codeLine2)
                                    <div class="mt-0.5">{{ $codeLine2 }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection
