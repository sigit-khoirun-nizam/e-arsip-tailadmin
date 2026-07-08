@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Surat Keluar" />

    <x-card title="Daftar Surat Keluar" subtitle="Lacak dan daftarkan surat keluar yang dikirim ke organisasi eksternal dengan penomoran otomatis.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <!-- Search form -->
                <form method="GET" action="{{ route('outgoing-letters.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari nomor/perihal/penerima..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('outgoing-letters.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>

                @can('outgoing.create')
                    <x-button variant="primary" onclick="window.location='{{ route('outgoing-letters.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Registrasi Surat Keluar
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($letters->isEmpty())
            <x-empty-state 
                title="Surat Keluar Tidak Ditemukan" 
                message="Tidak ada surat keluar yang cocok dengan kriteria pencarian Anda atau belum ada yang didaftarkan." 
                actionLabel="Registrasi Surat Keluar Baru" 
                actionUrl="{{ route('outgoing-letters.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Nomor Surat</th>
                        <th class="px-6 py-3 font-medium">Penerima</th>
                        <th class="px-6 py-3 font-medium">Perihal</th>
                        <th class="px-6 py-3 font-medium">Divisi</th>
                        <th class="px-6 py-3 font-medium">Jenis Dokumen</th>
                        <th class="px-6 py-3 font-medium">Berkas</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($letters as $letter)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                            <div>{{ $letter->nomor_surat }}</div>
                            <div class="text-xs text-gray-400 font-sans font-normal mt-0.5">Tanggal: {{ \Carbon\Carbon::parse($letter->tanggal)->format('d M Y') }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-800 dark:text-white font-medium">
                            {{ $letter->kepada }}
                        </td>
                        <td class="px-6 py-4 text-gray-650 dark:text-gray-300">
                            {{ Str::limit($letter->perihal, 50) }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $letter->unit?->short_name }}
                        </td>
                        <td class="px-6 py-4">
                            <x-badge color="blue">{{ $letter->documentType?->code ?? '-' }}</x-badge>
                        </td>
                        <td class="px-6 py-4">
                            @if($letter->letterAttachments->isNotEmpty())
                                @php $att = $letter->letterAttachments->first(); @endphp
                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-xs text-brand-500 hover:underline">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Lihat
                                </a>
                            @else
                                <span class="text-xs text-gray-405">Tidak ada berkas</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('outgoing.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('outgoing-letters.edit', $letter->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('outgoing.delete')
                                    <form action="{{ route('outgoing-letters.destroy', $letter->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat keluar ini?')">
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
