@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Kategori Arsip" />

    <x-card title="Daftar Kategori" subtitle="Kelola kategori pengindeksan dokumen dan masa retensi default.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('categories.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari kategori..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('categories.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
                @can('category.create')
                    <x-button variant="primary" onclick="window.location='{{ route('categories.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Kategori
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($categories->isEmpty())
            <x-empty-state 
                title="Kategori Tidak Ditemukan" 
                message="Belum ada kategori arsip yang dibuat." 
                actionLabel="Tambah Kategori" 
                actionUrl="{{ route('categories.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Kode</th>
                        <th class="px-6 py-3 font-medium">Nama Kategori</th>
                        <th class="px-6 py-3 font-medium">Masa Retensi</th>
                        <th class="px-6 py-3 font-medium">Unit Kerja / Divisi</th>
                        <th class="px-6 py-3 font-medium">Dibuat Oleh</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($categories as $category)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                            {{ $category->code }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800 dark:text-white">{{ $category->name }}</div>
                            @if($category->description)
                                <div class="text-xs text-gray-400 mt-0.5">{{ Str::limit($category->description, 60) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <x-badge color="{{ $category->retention_years > 5 ? 'red' : 'blue' }}">
                                {{ $category->retention_years }} Tahun
                            </x-badge>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $category->unit?->name ?? 'Global / Semua' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $category->creator?->name ?? 'Sistem' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('category.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('categories.edit', $category->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('category.delete')
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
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
                {{ $categories->links() }}
            </div>
        @endif
    </x-card>
@endsection
