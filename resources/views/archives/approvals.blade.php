@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Persetujuan Arsip Dokumen" />

    <x-card title="Daftar Menunggu Persetujuan" subtitle="Tinjau dan setujui arsip digital yang masuk sebelum diarsipkan secara resmi.">
        <x-slot:header>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('archives.pending-approvals') }}" class="flex flex-wrap items-center gap-2">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari kode/judul..." 
                        class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden"
                    />

                    <x-button type="submit" variant="secondary" class="py-1 px-3 text-xs">
                        Cari
                    </x-button>
                    @if(request('search'))
                        <a href="{{ route('archives.pending-approvals') }}" class="text-xs text-gray-500 hover:text-gray-700 dark:text-gray-400">Bersihkan</a>
                    @endif
                </form>
            </div>
        </x-slot:header>

        @if($archives->isEmpty())
            <div class="py-12 text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-success/10 text-success mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Tidak Ada Arsip Pending</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Semua dokumen digital dari unit kerja Anda telah diproses.</p>
            </div>
        @else
            <x-table>
                <x-slot:thead>
                    <tr>
                        <th class="px-6 py-3 font-medium text-left">Kode Arsip</th>
                        <th class="px-6 py-3 font-medium text-left">Judul Dokumen</th>
                        <th class="px-6 py-3 font-medium text-left">Kategori</th>
                        <th class="px-6 py-3 font-medium text-left">Divisi</th>
                        <th class="px-6 py-3 font-medium text-left">Pengunggah</th>
                        <th class="px-6 py-3 font-medium text-left">Tanggal Masuk</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </x-slot:thead>

                @foreach($archives as $archive)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300 text-xs">
                            {{ $archive->code }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-800 dark:text-white text-sm">{{ $archive->title }}</div>
                            @if($archive->description)
                                <div class="text-xs text-gray-400 mt-0.5">{{ Str::limit($archive->description, 50) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-650 dark:text-gray-355">
                            {{ $archive->category?->name }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 dark:text-gray-300">
                            {{ $archive->unit?->name }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-650 dark:text-gray-355">
                            {{ $archive->uploader?->name }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($archive->created_at)->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <x-button variant="outline" class="px-2.5 py-1 text-xs" onclick="window.location='{{ route('archives.show', $archive->id) }}'">
                                    Tinjau Detail
                                </x-button>
                                
                                <form action="{{ route('archives.approve', $archive->id) }}" method="POST" class="inline-block approval-form" data-action="setuju" data-title="{{ $archive->title }}">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <x-button type="submit" variant="success" class="px-2.5 py-1 text-xs">
                                        Setuju
                                    </x-button>
                                </form>
                                
                                <form action="{{ route('archives.approve', $archive->id) }}" method="POST" class="inline-block approval-form" data-action="tolak" data-title="{{ $archive->title }}">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <x-button type="submit" variant="danger" class="px-2.5 py-1 text-xs">
                                        Tolak
                                    </x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="mt-4">
                {{ $archives->links() }}
            </div>
        @endif
    </x-card>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('.approval-form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const action = form.getAttribute('data-action');
                const title = form.getAttribute('data-title');
                
                const isApprove = action === 'setuju';
                const confirmButtonText = isApprove ? 'Ya, Setujui!' : 'Ya, Tolak!';
                const confirmButtonColor = isApprove ? '#10b981' : '#ef4444';
                const swalTitle = isApprove ? 'Setujui Dokumen?' : 'Tolak Dokumen?';
                const swalText = isApprove 
                    ? `Apakah Anda yakin ingin menyetujui dokumen "${title}"?`
                    : `Apakah Anda yakin ingin menolak dokumen "${title}"?`;
                
                Swal.fire({
                    title: swalTitle,
                    text: swalText,
                    icon: isApprove ? 'question' : 'warning',
                    showCancelButton: true,
                    confirmButtonColor: confirmButtonColor,
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: confirmButtonText,
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
