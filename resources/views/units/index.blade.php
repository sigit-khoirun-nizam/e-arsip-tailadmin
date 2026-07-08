@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Unit Kerja / Divisi" />

    <x-card title="Daftar Unit Kerja" subtitle="Kelola divisi organisasi dan unit kerja sistem.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('units.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari unit kerja..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('units.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
                @can('unit.create')
                    <x-button variant="primary" onclick="window.location='{{ route('units.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Unit Kerja
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($units->isEmpty())
            <x-empty-state 
                title="Unit Kerja Tidak Ditemukan" 
                message="Belum ada divisi atau unit kerja yang dikonfigurasi." 
                actionLabel="Tambah Unit Kerja" 
                actionUrl="{{ route('units.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Kode</th>
                        <th class="px-6 py-3 font-medium">Nama</th>
                        <th class="px-6 py-3 font-medium">Nama Singkat</th>
                        <th class="px-6 py-3 font-medium">Kepala Unit</th>
                        <th class="px-6 py-3 font-medium">Warna Label</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($units as $unit)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                            {{ $unit->code }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800 dark:text-white">{{ $unit->name }}</div>
                            @if($unit->description)
                                <div class="text-xs text-gray-450 dark:text-gray-400 mt-0.5">{{ Str::limit($unit->description, 60) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $unit->short_name }}
                        </td>
                        <td class="px-6 py-4 text-gray-650 dark:text-gray-300">
                            @if($unit->kepalaUnit)
                                <span class="font-medium">{{ $unit->kepalaUnit->name }}</span>
                            @else
                                <span class="text-xs text-gray-400 dark:text-gray-500">Belum Ditentukan</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($unit->color)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold" style="background-color: {{ $unit->color }}20; color: {{ $unit->color }}">
                                    {{ $unit->short_name }}
                                </span>
                            @else
                                <x-badge color="gray">Tidak Ada</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('unit.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('units.edit', $unit->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('unit.delete')
                                    <form action="{{ route('units.destroy', $unit->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit kerja ini?')">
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
                {{ $units->links() }}
            </div>
        @endif
    </x-card>
@endsection
