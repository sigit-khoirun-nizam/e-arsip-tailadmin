@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <x-breadcrumb title="Detail Arsip Dokumen" />

        <div class="flex items-center gap-2">
            <x-button variant="outline" onclick="window.location='{{ route('archives.index') }}'">
                Kembali ke Daftar
            </x-button>
            @if($archive->status === '12' || $archive->status === '30')
                <form action="{{ route('archives.submit-approval', $archive->id) }}" method="POST" class="inline-block">
                    @csrf
                    <x-button type="submit" variant="primary">
                        Ajukan Persetujuan
                    </x-button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{ activeTab: 'info' }">
        <!-- Left Side: Interactive tabs & content (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tabs Menu -->
            <div class="flex border-b border-gray-200 dark:border-gray-800">
                <button 
                    @click="activeTab = 'info'" 
                    :class="activeTab === 'info' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                    class="py-3 px-4 border-b-2 font-medium text-sm focus:outline-none transition-colors"
                >
                    Informasi Umum
                </button>
                <button 
                    @click="activeTab = 'files'" 
                    :class="activeTab === 'files' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                    class="py-3 px-4 border-b-2 font-medium text-sm focus:outline-none transition-colors"
                >
                    Berkas & Versi ({{ $archive->archiveFiles->count() }})
                </button>
                <button 
                    @click="activeTab = 'approval'" 
                    :class="activeTab === 'approval' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                    class="py-3 px-4 border-b-2 font-medium text-sm focus:outline-none transition-colors"
                >
                    Daftar Persetujuan
                </button>
                <button 
                    @click="activeTab = 'permissions'" 
                    :class="activeTab === 'permissions' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                    class="py-3 px-4 border-b-2 font-medium text-sm focus:outline-none transition-colors"
                >
                    Aturan Hak Akses
                </button>
            </div>

            <!-- TAB 1: General Info -->
            <div x-show="activeTab === 'info'" class="space-y-6">
                <x-card title="Metadata Umum">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Kode Arsip / Klasifikasi</span>
                            <span class="font-mono text-base font-bold text-gray-800 dark:text-white mt-1 block">{{ $archive->code }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Judul Dokumen</span>
                            <span class="text-gray-850 dark:text-white font-medium mt-1 block">{{ $archive->title }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Kategori Arsip</span>
                            <span class="text-gray-800 dark:text-white font-medium mt-1 block">{{ $archive->category?->name }} ({{ $archive->category?->code }})</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Jenis Dokumen</span>
                            <span class="text-gray-800 dark:text-white font-medium mt-1 block">{{ $archive->documentType?->name }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Divisi Pemilik</span>
                            <span class="text-gray-800 dark:text-white font-medium mt-1 block">{{ $archive->unit?->name }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Pengunggah</span>
                            <span class="text-gray-800 dark:text-white font-medium mt-1 block">{{ $archive->uploader?->name }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Penanggung Jawab (PIC)</span>
                            <span class="text-gray-800 dark:text-white font-medium mt-1 block">{{ $archive->pic?->name ?? 'Tidak Ada' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Lokasi Penyimpanan Fisik</span>
                            <span class="text-gray-850 dark:text-white font-medium mt-1 block">
                                @if($archive->ordner)
                                    <div>Map Ordner: {{ $archive->ordner->code }} (Periode: {{ $archive->ordner->period }})</div>
                                    @if($archive->ordner->archiveBox)
                                        <div>Box Kontainer: {{ $archive->ordner->archiveBox->name }} ({{ $archive->ordner->archiveBox->code }})</div>
                                        @if($archive->ordner->archiveBox->archiveRack)
                                            <div>Rak Lokasi: {{ $archive->ordner->archiveBox->archiveRack->name }} (Gudang: {{ $archive->ordner->archiveBox->archiveRack->location }})</div>
                                        @endif
                                    @endif
                                @endif
                                @if($archive->shelf_code)
                                    <div>Rak Custom: {{ $archive->shelf_code }}</div>
                                @endif
                                @if(!$archive->ordner && !$archive->shelf_code)
                                    Hanya Digital
                                @endif
                            </span>
                        </div>
                    </div>
                </x-card>

                <x-card title="Abstrak & Deskripsi Arsip">
                    <p class="text-sm text-gray-650 dark:text-gray-300 leading-relaxed whitespace-pre-wrap">
                        {{ $archive->description ?? 'Tidak ada abstrak atau deskripsi berkas.' }}
                    </p>
                </x-card>

                <!-- PDF Viewer for current version -->
                @php
                    $latestFile = $archive->archiveFiles->sortByDesc('created_at')->first();
                @endphp
                @if($latestFile && strtolower($latestFile->extension) === 'pdf')
                    <x-card title="Penampil Dokumen Digital (Terbaru)">
                        <div class="border border-gray-250 dark:border-gray-800 rounded-xl overflow-hidden shadow-inner bg-gray-50">
                            <iframe src="{{ asset('storage/' . $latestFile->file_path) }}" class="w-full h-150" frameborder="0"></iframe>
                        </div>
                    </x-card>
                @endif
            </div>

            <!-- TAB 2: Files & Versions -->
            <div x-show="activeTab === 'files'" class="space-y-6">
                <x-card title="Daftar Versi Berkas" subtitle="Lacak revisi dokumen kearsipan dan unduh berkas versi sebelumnya.">
                    <x-table>
                        <x-slot:thead>
                            <tr>
                                <th class="px-6 py-3 font-medium">Ver</th>
                                <th class="px-6 py-3 font-medium">Detail Berkas</th>
                                <th class="px-6 py-3 font-medium">Diunggah Oleh</th>
                                <th class="px-6 py-3 font-medium">Tanggal Unggah</th>
                                <th class="px-6 py-3 font-medium text-right">Unduh</th>
                            </tr>
                        </x-slot:thead>
                        @foreach($archive->archiveFiles as $file)
                            @foreach($file->archiveVersions as $ver)
                                <tr>
                                    <td class="px-6 py-4 font-bold text-brand-600 dark:text-brand-400">
                                        {{ $ver->version }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-800 dark:text-white">{{ $file->original_name }}</div>
                                        <div class="text-xs text-gray-400 mt-1 font-mono">SHA256: {{ Str::limit($file->checksum_sha256, 12) }}... ({{ number_format($file->file_size / 1024 / 1024, 2) }} MB)</div>
                                        @if($ver->notes)
                                            <div class="text-xs text-gray-500 italic mt-0.5">Catatan: "{{ $ver->notes }}"</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                        {{ $ver->creator?->name }}
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($ver->created_at)->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <x-button variant="outline" class="px-2 py-1 text-xs" onclick="window.open('{{ asset('storage/' . $file->file_path) }}', '_blank')">
                                            Unduh
                                        </x-button>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </x-table>
                </x-card>

                <!-- Add New Version Form -->
                <x-card title="Unggah Revisi Versi Baru" subtitle="Unggah berkas salinan revisi. Versi counter akan bertambah secara otomatis.">
                    <form action="{{ route('archives.add-version', $archive->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        
                        <x-input 
                            name="notes" 
                            label="Catatan Revisi" 
                            placeholder="Contoh: Pembaruan tanda tangan pengurus, perbaikan kesalahan ketik." 
                            required="true"
                        />

                        <x-file-upload 
                            name="file" 
                            label="Pilih dokumen revisi baru" 
                            required="true"
                        />

                        <div class="flex justify-end pt-2">
                            <x-button type="submit" variant="primary">
                                Unggah Revisi
                            </x-button>
                        </div>
                    </form>
                </x-card>
            </div>

            <!-- TAB 3: Approvals -->
            <div x-show="activeTab === 'approval'" class="space-y-6">
                <x-card title="Riwayat Persetujuan">
                    @if($archive->archiveApprovals->isEmpty())
                        <div class="py-8 text-center text-gray-400 dark:text-gray-500 text-sm">
                            Belum ada riwayat keputusan persetujuan.
                        </div>
                    @else
                        <x-table>
                            <x-slot:thead>
                                <tr>
                                    <th class="px-6 py-3 font-medium">Tanggal</th>
                                    <th class="px-6 py-3 font-medium">Pemberi Persetujuan</th>
                                    <th class="px-6 py-3 font-medium">Keputusan</th>
                                    <th class="px-6 py-3 font-medium">Catatan / Komentar</th>
                                </tr>
                            </x-slot:thead>
                            @foreach($archive->archiveApprovals as $appr)
                                <tr>
                                    <td class="px-6 py-4 text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($appr->approved_at)->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-white">
                                        {{ $appr->approver?->name }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <x-badge color="{{ $appr->status === 'approved' ? 'green' : 'red' }}">
                                            {{ $appr->status === 'approved' ? 'DISETUJUI' : 'DITOLAK' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-6 py-4 text-gray-650 dark:text-gray-300 text-sm italic">
                                        "{{ $appr->note ?? 'Tidak ada catatan' }}"
                                    </td>
                                </tr>
                            @endforeach
                        </x-table>
                    @endif
                </x-card>
            </div>

            <!-- TAB 4: Permissions Grid & Form -->
            <div x-show="activeTab === 'permissions'" class="space-y-6">
                <x-card title="Pengaturan Hak Akses Khusus" subtitle="Kelola hak akses spesifik untuk pegawai atau unit tertentu.">
                    @if($archive->archivePermissions->isEmpty())
                        <div class="py-8 text-center text-gray-400 dark:text-gray-500 text-sm">
                            Belum ada hak akses khusus yang didaftarkan.
                        </div>
                    @else
                        <x-table>
                            <x-slot:thead>
                                <tr>
                                    <th class="px-6 py-3 font-medium">Pegawai</th>
                                    <th class="px-6 py-3 font-medium">Unit Kerja</th>
                                    <th class="px-6 py-3 font-medium text-center">Lihat</th>
                                    <th class="px-6 py-3 font-medium text-center">Unduh</th>
                                    <th class="px-6 py-3 font-medium text-center">Cetak</th>
                                </tr>
                            </x-slot:thead>
                            @foreach($archive->archivePermissions as $perm)
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-white">
                                        {{ $perm->user?->name ?? 'Semua / Publik' }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                        {{ $perm->unit?->name ?? 'Semua / Publik' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($perm->can_view)
                                            <span class="text-success-600 font-bold">✔</span>
                                        @else
                                            <span class="text-error-600">✘</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($perm->can_download)
                                            <span class="text-success-600 font-bold">✔</span>
                                        @else
                                            <span class="text-error-600">✘</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($perm->can_print)
                                            <span class="text-success-600 font-bold">✔</span>
                                        @else
                                            <span class="text-error-600">✘</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </x-table>
                    @endif
                </x-card>

                <!-- Grant Permission Form -->
                <x-card title="Tambah / Perbarui Hak Akses" subtitle="Tentukan izin lihat/unduh/cetak dokumen untuk pegawai atau divisi kerja.">
                    <form action="{{ route('archives.permission', $archive->id) }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-select name="user_id" label="Pilih Pegawai (Opsional)">
                                <option value="">Semua Pegawai (atau kosongkan)</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </x-select>

                            <x-select name="unit_id" label="Pilih Unit Kerja / Divisi (Opsional)">
                                <option value="">Semua Divisi (atau kosongkan)</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->code }})</option>
                                @endforeach
                            </x-select>
                        </div>

                        <!-- Checkboxes for permissions -->
                        <div class="flex flex-wrap gap-6 py-2 border-t border-b border-gray-100 dark:border-gray-800">
                            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                                <input type="checkbox" name="can_view" value="1" checked class="rounded border-gray-300 dark:border-gray-700 text-brand-500 focus:ring-brand-500" />
                                Dapat Melihat Dokumen
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                                <input type="checkbox" name="can_download" value="1" class="rounded border-gray-300 dark:border-gray-700 text-brand-500 focus:ring-brand-500" />
                                Dapat Mengunduh Berkas
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                                <input type="checkbox" name="can_print" value="1" class="rounded border-gray-300 dark:border-gray-700 text-brand-500 focus:ring-brand-500" />
                                Dapat Mencetak Dokumen
                            </label>
                        </div>

                        <div class="flex justify-end">
                            <x-button type="submit" variant="primary">
                                Simpan Hak Akses
                            </x-button>
                        </div>
                    </form>
                </x-card>
            </div>
        </div>

        <!-- Right Side: Status and QR Code (1 col) -->
        <div class="space-y-6">
            <!-- Current Approval State -->
            <x-card title="Status Dokumen">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Status Persetujuan:</span>
                    @if($archive->status == '12')
                        <x-badge color="gray">Draft / 12</x-badge>
                    @elseif($archive->status == '19')
                        <x-badge color="yellow">Menunggu Persetujuan / 19</x-badge>
                    @elseif($archive->status == '29')
                        <x-badge color="green">Disetujui / 29</x-badge>
                    @elseif($archive->status == '30')
                        <x-badge color="red">Ditolak / 30</x-badge>
                    @else
                        <x-badge color="purple">{{ $archive->status }}</x-badge>
                    @endif
                </div>

                <div class="text-xs text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-3">
                    <div class="flex justify-between py-1">
                        <span>Divisi Pemilik:</span>
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $archive->unit?->name }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span>Didaftarkan Oleh:</span>
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $archive->uploader?->name }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span>Tanggal Daftar:</span>
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ \Carbon\Carbon::parse($archive->created_at)->format('d M Y') }}</span>
                    </div>
                </div>
            </x-card>

            <!-- Board / Admin Approval actions -->
            @if($archive->status == '19')
                @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin']) || (auth()->user()->hasRole('Kepala Unit') && auth()->user()->unit_id === $archive->unit_id))
                    <x-card title="Persetujuan Arsip Kerja">
                        <form action="{{ route('archives.approve', $archive->id) }}" method="POST" class="space-y-4" id="show-approval-form">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="note" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Catatan / Ulasan Persetujuan
                                </label>
                                <textarea 
                                    name="note" 
                                    id="note" 
                                    rows="3" 
                                    placeholder="Tulis alasan disetujui atau ditolak..."
                                    class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-850 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                ></textarea>
                            </div>

                            <div class="flex gap-2">
                                <x-button type="button" onclick="confirmShowApproval('approved')" variant="success" class="flex-1 justify-center">
                                    Setujui
                                </x-button>
                                <x-button type="button" onclick="confirmShowApproval('rejected')" variant="danger" class="flex-1 justify-center">
                                    Tolak
                                </x-button>
                            </div>
                            <input type="hidden" name="status" id="show-approval-status" value="">
                        </form>
                    </x-card>
                @endif
            @endif

            <!-- QR Code -->
            <x-card title="Label QR Gudang Fisik" class="flex flex-col items-center text-center">
                <div class="p-4 bg-white border border-gray-200 rounded-2xl inline-block shadow-sm">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ urlencode($archive->qr_code) }}" alt="QR Code" class="w-[140px] h-[140px]" />
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-3 leading-relaxed">
                    Pindai kode QR di atas menggunakan pemindai seluler untuk memverifikasi metadata arsip secara instan.
                </p>
            </x-card>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    window.confirmShowApproval = function(status) {
        const isApprove = status === 'approved';
        const confirmButtonText = isApprove ? 'Ya, Setujui!' : 'Ya, Tolak!';
        const confirmButtonColor = isApprove ? '#10b981' : '#ef4444';
        const swalTitle = isApprove ? 'Setujui Dokumen?' : 'Tolak Dokumen?';
        const swalText = isApprove 
            ? 'Apakah Anda yakin ingin menyetujui dokumen arsip ini?'
            : 'Apakah Anda yakin ingin menolak dokumen arsip ini?';
        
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
                document.getElementById('show-approval-status').value = status;
                document.getElementById('show-approval-form').submit();
            }
        });
    };
</script>
@endpush
