@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Pengirim Eksternal (Kontak)" />

    <x-card title="Daftar Pengirim" subtitle="Kelola kontak dan organisasi eksternal yang mengirimkan surat masuk.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('pengirims.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari pengirim..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('pengirims.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
                @can('incoming.create')
                    <x-button variant="primary" onclick="window.location='{{ route('pengirims.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Pengirim
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($pengirims->isEmpty())
            <x-empty-state 
                title="Pengirim Tidak Ditemukan" 
                message="Belum ada pengirim eksternal yang terdaftar." 
                actionLabel="Tambah Pengirim" 
                actionUrl="{{ route('pengirims.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Nama Pengirim</th>
                        <th class="px-6 py-3 font-medium">Email</th>
                        <th class="px-6 py-3 font-medium">Telepon</th>
                        <th class="px-6 py-3 font-medium">Alamat</th>
                        <th class="px-6 py-3 font-medium">Dibuat Oleh</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($pengirims as $pengirim)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-800 dark:text-white">
                            {{ $pengirim->nama }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $pengirim->email ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $pengirim->telepon ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ Str::limit($pengirim->alamat ?? '-', 50) }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $pengirim->creator?->name ?? 'Sistem' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('incoming.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('pengirims.edit', $pengirim->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('incoming.delete')
                                    <form action="{{ route('pengirims.destroy', $pengirim->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengirim ini?')">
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
                {{ $pengirims->links() }}
            </div>
        @endif
    </x-card>
@endsection
