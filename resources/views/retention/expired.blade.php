@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <x-breadcrumb title="Arsip Kedaluwarsa Retensi" />

        <div class="flex items-center gap-2">
            <x-button variant="outline" onclick="window.location='{{ route('retention.index') }}'">
                Kembali ke Aturan
            </x-button>
        </div>
    </div>

    <x-card title="Arsip Melebihi Batas Retensi" subtitle="Daftar arsip yang telah disetujui sistem dan telah melewati masa retensinya sehingga membutuhkan tindakan.">
        @if($expiredArchives->isEmpty())
            <div class="py-12 text-center text-gray-405 dark:text-gray-500 text-sm">
                Tidak ada arsip yang kedaluwarsa saat ini. Semua dokumen masih dalam batas jadwal retensi.
            </div>
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium">Kode Arsip</th>
                        <th class="px-6 py-3 font-medium">Judul</th>
                        <th class="px-6 py-3 font-medium">Batas Kategori</th>
                        <th class="px-6 py-3 font-medium">Tanggal Diunggah</th>
                        <th class="px-6 py-3 font-medium">Umur</th>
                        <th class="px-6 py-3 font-medium text-right">Jalankan Tindakan Retensi</th>
                    </tr>
                </x-slot:thead>

                @foreach($expiredArchives as $archive)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300 text-xs">
                            {{ $archive->code }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-800 dark:text-white">
                            {{ $archive->title }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-650 dark:text-gray-350">
                            {{ $archive->category?->name }} (Batas: {{ $archive->category?->retention_years ?? 5 }} Tahun)
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($archive->created_at)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-xs text-error-600 font-semibold">
                            {{ \Carbon\Carbon::parse($archive->created_at)->diffInYears(now()) }} Tahun
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('retention.action', $archive->id) }}" method="POST" class="inline-flex gap-1.5 items-center justify-end">
                                @csrf
                                <select name="action" class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-2 py-1 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden">
                                    <option value="destroy">Musnahkan (Hapus)</option>
                                    <option value="permanent">Jadikan Permanen</option>
                                    <option value="review">Kembalikan ke Draf</option>
                                </select>
                                <x-button type="submit" variant="danger" class="px-2.5 py-1 text-xs">
                                    Terapkan
                                </x-button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="mt-4">
                {{ $expiredArchives->links() }}
            </div>
        @endif
    </x-card>
@endsection
