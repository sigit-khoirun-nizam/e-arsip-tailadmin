@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Memo Internal (Korin)" />

    <x-card title="Daftar Memo Internal (Korin)" subtitle="Lacak surat internal dan memo di seluruh divisi serta persetujuan pengurus koperasi.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('korins.index') }}" class="flex items-center gap-2">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari nomor/perihal..." 
                        class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden"
                    />

                    <select name="status" class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200">
                        <option value="">Semua Status</option>
                        <option value="Baru" {{ request('status') == 'Baru' ? 'selected' : '' }}>Baru</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    <x-button type="submit" variant="secondary" class="py-1 px-3 text-xs">
                        Filter
                    </x-button>
                    @if(request()->anyFilled(['search', 'status']))
                        <a href="{{ route('korins.index') }}" class="text-xs text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white">Bersihkan</a>
                    @endif
                </form>

                @can('korin.create')
                    <x-button variant="primary" onclick="window.location='{{ route('korins.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Draft Korin
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($korins->isEmpty())
            <x-empty-state 
                title="Memo Internal Tidak Ditemukan" 
                message="Tidak ada surat internal yang cocok dengan kriteria pencarian Anda atau belum ada draf yang dibuat." 
                actionLabel="Draft Korin" 
                actionUrl="{{ route('korins.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Info Surat</th>
                        <th class="px-6 py-3 font-medium">Unit Pengirim</th>
                        <th class="px-6 py-3 font-medium">Perihal</th>
                        <th class="px-6 py-3 font-medium">Unit Tujuan</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($korins as $korin)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                            <div>{{ $korin->nomor_surat }}</div>
                            <div class="text-xs text-gray-450 dark:text-gray-400 font-sans font-normal mt-0.5">Tanggal: {{ \Carbon\Carbon::parse($korin->tanggal_surat)->format('d M Y') }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-650 dark:text-gray-300 font-medium">
                            {{ $korin->unitPengirim?->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-800 dark:text-gray-200">
                            {{ Str::limit($korin->perihal, 50) }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($korin->korinTujuans as $tujuan)
                                    <x-badge color="gray">{{ $tujuan->unitTujuan?->short_name }}</x-badge>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($korin->status == 'Baru')
                                <x-badge color="blue">Baru</x-badge>
                            @elseif($korin->status == 'Pending')
                                <x-badge color="yellow">Menunggu Persetujuan</x-badge>
                            @elseif($korin->status == 'Selesai')
                                <x-badge color="green">Selesai (Ditandatangani)</x-badge>
                            @else
                                <x-badge color="red">Ditolak</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('korins.show', $korin->id) }}'">
                                    Lihat
                                </x-button>
                                <x-button variant="outline" class="px-2.5 py-1 text-xs text-brand-600 border-brand-200 hover:bg-brand-50" onclick="window.open('{{ route('korins.pdf', $korin->id) }}', '_blank')">
                                    Cetak
                                </x-button>
                                @if($korin->status != 'Selesai')
                                    @can('korin.update')
                                        <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('korins.edit', $korin->id) }}'">
                                            Edit
                                        </x-button>
                                    @endcan
                                    @can('korin.delete')
                                        <form action="{{ route('korins.destroy', $korin->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus korin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="danger" class="px-2.5 py-1 text-xs">
                                                Hapus
                                            </x-button>
                                        </form>
                                    @endcan
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="mt-4">
                {{ $korins->links() }}
            </div>
        @endif
    </x-card>
@endsection
