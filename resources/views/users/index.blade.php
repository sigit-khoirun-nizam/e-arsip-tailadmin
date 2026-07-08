@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Manajemen Pengguna" />

    <x-card title="Daftar Pengguna" subtitle="Kelola pengguna sistem, unit kerja, dan hak akses peran.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('users.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari pengguna..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('users.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
                @can('user.create')
                    <x-button variant="primary" onclick="window.location='{{ route('users.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Pengguna
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($users->isEmpty())
            <x-empty-state 
                title="Pengguna Tidak Ditemukan" 
                message="Kami tidak dapat menemukan pengguna yang cocok dengan kriteria pencarian Anda." 
                actionLabel="Tambah Pengguna" 
                actionUrl="{{ route('users.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Nama / NIK</th>
                        <th class="px-6 py-3 font-medium">Email</th>
                        <th class="px-6 py-3 font-medium">Divisi / Unit Kerja</th>
                        <th class="px-6 py-3 font-medium">Peran (Role)</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($users as $user)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800 dark:text-white">{{ $user->name }}</div>
                            <div class="text-xs text-gray-400 mt-0.5">NIK: {{ $user->nik ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $user->email }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $user->unit?->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            @foreach($user->roles as $role)
                                <x-badge color="blue">{{ $role->name }}</x-badge>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('user.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('users.edit', $user->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('user.delete')
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $user->name }}?')">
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
                {{ $users->links() }}
            </div>
        @endif
    </x-card>
@endsection
