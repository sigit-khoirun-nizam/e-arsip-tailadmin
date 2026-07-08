@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Surat Keluar" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Edit Informasi Surat" subtitle="Ubah informasi terdaftar. Catatan: Nomor surat yang dibuat tidak dapat diubah.">
            <form method="POST" action="{{ route('outgoing-letters.update', $outgoingLetter->id) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="p-4 rounded-xl bg-gray-55 border border-gray-200 dark:bg-gray-800/10 dark:border-gray-800 mb-2">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400">Nomor Surat yang Dihasilkan:</p>
                    <p class="text-base font-mono font-bold text-gray-800 dark:text-white mt-1">{{ $outgoingLetter->nomor_surat }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="tanggal" 
                        label="Tanggal Surat" 
                        type="date" 
                        value="{{ \Carbon\Carbon::parse($outgoingLetter->tanggal)->format('Y-m-d') }}" 
                        required="true"
                    />

                    <x-input 
                        name="kepada" 
                        label="Penerima (Kepada)" 
                        value="{{ $outgoingLetter->kepada }}" 
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="tanggal_pengiriman" 
                        label="Tanggal Pengiriman (Opsional)" 
                        type="date" 
                        value="{{ old('tanggal_pengiriman', $outgoingLetter->tanggal_pengiriman ? \Carbon\Carbon::parse($outgoingLetter->tanggal_pengiriman)->format('Y-m-d') : '') }}" 
                        required="false"
                    />

                    <x-input 
                        name="tanggal_penerimaan" 
                        label="Tanggal Penerimaan (Opsional)" 
                        type="date" 
                        value="{{ old('tanggal_penerimaan', $outgoingLetter->tanggal_penerimaan ? \Carbon\Carbon::parse($outgoingLetter->tanggal_penerimaan)->format('Y-m-d') : '') }}" 
                        required="false"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="unit_id" 
                        label="Unit / Divisi Pengirim" 
                        required="true"
                    >
                        <option value="">Pilih Divisi / Unit Kerja</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', $outgoingLetter->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->code }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-select 
                        name="document_type_id" 
                        label="Jenis Dokumen" 
                        required="true"
                    >
                        <option value="">Pilih Jenis Dokumen</option>
                        @foreach($documentTypes as $docType)
                            <option value="{{ $docType->id }}" {{ old('document_type_id', $outgoingLetter->document_type_id) == $docType->id ? 'selected' : '' }}>
                                {{ $docType->name }} ({{ $docType->code }})
                            </option>
                        @endforeach
                    </x-select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="perihal" 
                        label="Perihal (Subjek)" 
                        value="{{ $outgoingLetter->perihal }}" 
                        required="true"
                    />

                    <x-input 
                        name="referensi" 
                        label="Nomor Referensi (Opsional)" 
                        value="{{ $outgoingLetter->referensi }}" 
                        required="false"
                    />
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Catatan / Keterangan
                    </label>
                    <textarea 
                        name="keterangan" 
                        id="keterangan" 
                        rows="3" 
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    >{{ old('keterangan', $outgoingLetter->keterangan) }}</textarea>
                    @error('keterangan')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                @if($outgoingLetter->letterAttachments->isNotEmpty())
                    @php $att = $outgoingLetter->letterAttachments->first(); @endphp
                    <div class="p-3 border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/10 rounded-xl mb-4 max-w-md">
                        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400">Lampiran Saat Ini:</p>
                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 mt-1 text-sm text-brand-500 hover:underline">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            {{ $att->file_name }} ({{ number_format($att->file_size / 1024, 2) }} KB)
                        </a>
                    </div>
                @endif

                <x-file-upload 
                    name="attachment" 
                    label="Unggah Salinan Pengganti (Biarkan kosong untuk mempertahankan berkas saat ini)" 
                    required="false"
                />

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('outgoing-letters.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Surat Keluar
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
