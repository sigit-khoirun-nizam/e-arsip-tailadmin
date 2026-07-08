@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Surat Masuk" />

    <x-card title="Daftar Surat Masuk" subtitle="Lacak dan indeks surat menyurat yang diterima dari organisasi eksternal.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <!-- Filters form -->
                <form method="GET" action="{{ route('incoming-letters.index') }}" class="flex flex-wrap items-center gap-2">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari nomor/perihal..." 
                        class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden"
                    />

                    <select name="status" class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200">
                        <option value="">Semua Status</option>
                        <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>

                    <div class="relative flex items-center">
                        <input 
                            type="date" 
                            name="tanggal" 
                            value="{{ request('tanggal') }}" 
                            class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent pl-8 pr-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden"
                            onclick="this.showPicker()"
                        />
                        <div class="absolute left-2.5 text-gray-400 pointer-events-none">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>

                    <x-button type="submit" variant="secondary" class="py-1 px-3 text-xs">
                        Filter
                    </x-button>
                    @if(request()->anyFilled(['search', 'status', 'tanggal']))
                        <a href="{{ route('incoming-letters.index') }}" class="text-xs text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white">Clear</a>
                    @endif
                </form>

                @can('incoming.create')
                    <x-button variant="primary" onclick="window.location='{{ route('incoming-letters.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Registrasi Surat Masuk
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($letters->isEmpty())
            <x-empty-state 
                title="Surat Masuk Tidak Ditemukan" 
                message="Tidak ada surat masuk yang cocok dengan kriteria pencarian Anda atau belum ada yang terdaftar." 
                actionLabel="Registrasi Surat Masuk Baru" 
                actionUrl="{{ route('incoming-letters.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Info Surat</th>
                        <th class="px-6 py-3 font-medium">Pengirim</th>
                        <th class="px-6 py-3 font-medium">Perihal (Tentang)</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium">Lampiran Berkas</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($letters as $letter)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-800 dark:text-white">{{ $letter->no_surat }}</div>
                            <div class="text-xs text-gray-455 dark:text-gray-400 mt-0.5">Tanggal: {{ \Carbon\Carbon::parse($letter->tanggal)->format('d M Y') }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $letter->pengirim?->nama }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-800 dark:text-gray-200 font-medium">{{ Str::limit($letter->tentang, 50) }}</div>
                            @if($letter->referensi)
                                <div class="text-xs text-gray-405 mt-0.5">Ref: {{ $letter->referensi }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($letter->status == 'baru')
                                <x-badge color="blue">Baru</x-badge>
                            @elseif($letter->status == 'diproses')
                                <x-badge color="yellow">Diproses</x-badge>
                            @else
                                <x-badge color="green">Selesai</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($letter->letterAttachments->isNotEmpty())
                                @php $att = $letter->letterAttachments->first(); @endphp
                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-brand-500 hover:underline">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Lihat Berkas
                                </a>
                            @else
                                <span class="text-xs text-gray-400">Tidak ada berkas</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('incoming.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('incoming-letters.edit', $letter->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('incoming.delete')
                                    <form action="{{ route('incoming-letters.destroy', $letter->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat masuk ini?')">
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
                {{ $letters->links() }}
            </div>
        @endif
    </x-card>
@endsection
