@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Jenis Dokumen" />

    <x-card title="Daftar Jenis Dokumen" subtitle="Kelola klasifikasi dokumen spesifik (contoh: Faktur, Laporan, Kontrak).">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('document-types.index') }}" class="relative flex items-center">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari jenis dokumen..." 
                        class="w-60 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    />
                    @if(request('search'))
                        <a href="{{ route('document-types.index') }}" class="absolute right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </form>
                @can('document_type.create')
                    <x-button variant="primary" onclick="window.location='{{ route('document-types.create') }}'">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Jenis Dokumen
                    </x-button>
                @endcan
            </div>
        </x-slot:header>

        @if($documentTypes->isEmpty())
            <x-empty-state 
                title="Jenis Dokumen Tidak Ditemukan" 
                message="Belum ada jenis dokumen yang dikonfigurasi." 
                actionLabel="Tambah Jenis Dokumen" 
                actionUrl="{{ route('document-types.create') }}" 
            />
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Nama Jenis Dokumen</th>
                        <th class="px-6 py-3 font-medium">Singkatan / Kode</th>
                        <th class="px-6 py-3 font-medium">Milik Unit Kerja</th>
                        <th class="px-6 py-3 font-medium">Deskripsi</th>
                        <th class="px-6 py-3 font-medium">Dibuat Oleh</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($documentTypes as $documentType)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-800 dark:text-white">
                            {{ $documentType->name }}
                        </td>
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                            {{ $documentType->code ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            @if($documentType->unit)
                                {{ $documentType->unit->name }} ({{ $documentType->unit->code }})
                            @else
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300 font-medium">Global</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $documentType->description ?? 'Tidak ada deskripsi.' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $documentType->creator?->name ?? 'Sistem' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @can('document_type.update')
                                    <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('document-types.edit', $documentType->id) }}'">
                                        Edit
                                    </x-button>
                                @endcan
                                @can('document_type.delete')
                                    <form action="{{ route('document-types.destroy', $documentType->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis dokumen ini?')">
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
                {{ $documentTypes->links() }}
            </div>
        @endif
    </x-card>
@endsection
