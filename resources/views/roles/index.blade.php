@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Peran & Izin (Role)" />

    <x-card title="Daftar Peran Sistem" subtitle="Kelola peran pengguna (Role) dan distribusi izin akses modul secara granular.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('roles.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari peran..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('roles.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
                @can('user.create')
                    <x-button variant="primary" onclick="window.location='{{ route('roles.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Peran
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($roles->isEmpty())
            <x-empty-state 
                title="Peran Tidak Ditemukan" 
                message="Kami tidak dapat menemukan peran sistem yang cocok dengan kriteria pencarian Anda." 
                actionLabel="Tambah Peran" 
                actionUrl="{{ route('roles.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Nama Peran (Role)</th>
                        <th class="px-6 py-3 font-medium">Jumlah Pengguna</th>
                        <th class="px-6 py-3 font-medium">Hak Akses Modul / Izin (Permissions)</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($roles as $role)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-800 dark:text-white">
                            {{ $role->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                                {{ $role->users_count }} Pengguna
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5 max-w-xl">
                                @forelse($role->permissions as $perm)
                                    <span class="inline-block text-[10px] px-2 py-0.5 font-mono rounded bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400 border border-brand-100 dark:border-brand-500/20">
                                        {{ $perm->name }}
                                    </span>
                                @empty
                                    <span class="text-xs text-gray-400 italic">Tidak ada izin spesifik (kosong)</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('user.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('roles.edit', $role->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @if($role->name !== 'Super Admin')
                                    @can('user.delete')
                                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peran {{ $role->name }}?')">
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
                {{ $roles->links() }}
            </div>
        @endif
    </x-card>
@endsection
