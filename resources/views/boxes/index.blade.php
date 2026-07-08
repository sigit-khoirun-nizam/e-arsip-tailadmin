@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Data Master Box Arsip" />

    <x-card title="Daftar Box Arsip" subtitle="Kelola box kontainer fisik pembungkus ordner berkas arsip.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('boxes.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari box..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('boxes.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
                @can('box.create')
                    <x-button variant="primary" onclick="window.location='{{ route('boxes.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Box
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($boxes->isEmpty())
            <x-empty-state 
                title="Tidak Ada Box Arsip" 
                message="Data kontainer box penyimpanan arsip belum dikonfigurasi." 
                actionLabel="Tambah Box" 
                actionUrl="{{ route('boxes.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Kode Box</th>
                        <th class="px-6 py-3 font-medium">Nama Box</th>
                        <th class="px-6 py-3 font-medium">Ditempatkan di Rak</th>
                        <th class="px-6 py-3 font-medium">Total Ordner</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($boxes as $box)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                            {{ $box->code }}
                        </td>
                        <td class="px-6 py-4 text-gray-800 dark:text-white font-medium">
                            {{ $box->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            @if($box->archiveRack)
                                {{ $box->archiveRack->name }} ({{ $box->archiveRack->code }})
                            @else
                                <span class="text-xs px-2.5 py-0.5 rounded-full font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">
                                    Belum Di Rak
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400">
                                {{ $box->ordners_count }} ordner
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($box->status == 'Aktif' || $box->status == 'aktif')
                                <x-badge color="green">Aktif</x-badge>
                            @else
                                <x-badge color="red">{{ $box->status }}</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('box.view')
                                    <x-button variant="primary" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('boxes.show', $box->id) }}'">
                                        Detail
                                    </x-button>
                                @endcan
                                @can('box.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('boxes.edit', $box->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('box.delete')
                                    <form action="{{ route('boxes.destroy', $box->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus box ini?')">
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
                {{ $boxes->links() }}
            </div>
        @endif
    </x-card>
@endsection
