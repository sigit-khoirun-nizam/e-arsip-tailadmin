@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Data Master Rak Arsip" />

    <x-card title="Daftar Rak Arsip" subtitle="Kelola lokasi rak penyimpanan arsip fisik di gudang dokumen.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('racks.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari rak..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('racks.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
                @can('rack.create')
                    <x-button variant="primary" onclick="window.location='{{ route('racks.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Rak
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($racks->isEmpty())
            <x-empty-state 
                title="Tidak Ada Rak Arsip" 
                message="Data rak penyimpanan arsip belum dikonfigurasi." 
                actionLabel="Tambah Rak" 
                actionUrl="{{ route('racks.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Kode Rak</th>
                        <th class="px-6 py-3 font-medium">Nama Rak</th>
                        <th class="px-6 py-3 font-medium">Lokasi Gudang</th>
                        <th class="px-6 py-3 font-medium">Kapasitas Box</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($racks as $rack)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                            {{ $rack->code }}
                        </td>
                        <td class="px-6 py-4 text-gray-800 dark:text-white font-medium">
                            {{ $rack->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $rack->location }}
                        </td>
                        <td class="px-6 py-4 text-gray-655 dark:text-gray-300 font-mono">
                            {{ $rack->archive_boxes_count }} / {{ $rack->capacity }} Box
                        </td>
                        <td class="px-6 py-4">
                            @if($rack->status == 'Aktif' || $rack->status == 'aktif')
                                <x-badge color="green">Aktif</x-badge>
                            @else
                                <x-badge color="red">{{ $rack->status }}</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('rack.view')
                                    <x-button variant="primary" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('racks.show', $rack->id) }}'">
                                        Detail
                                    </x-button>
                                @endcan
                                @can('rack.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('racks.edit', $rack->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('rack.delete')
                                    <form action="{{ route('racks.destroy', $rack->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus rak ini?')">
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
                {{ $racks->links() }}
            </div>
        @endif
    </x-card>
@endsection
