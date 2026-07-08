@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Surat Masuk" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Edit Informasi Surat" subtitle="Perbarui log, status, atau unggah salinan berkas pengganti.">
            <form method="POST" action="{{ route('incoming-letters.update', $incomingLetter->id) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="no_surat" 
                        label="Nomor Surat" 
                        value="{{ $incomingLetter->no_surat }}" 
                        required="true"
                    />

                    <x-input 
                        name="tanggal" 
                        label="Tanggal Diterima" 
                        type="date" 
                        value="{{ \Carbon\Carbon::parse($incomingLetter->tanggal)->format('Y-m-d') }}" 
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="pengirim_id" 
                        label="Pengirim / Sumber" 
                        required="true"
                    >
                        <option value="">Pilih Pengirim</option>
                        @foreach($senders as $sender)
                            <option value="{{ $sender->id }}" {{ old('pengirim_id', $incomingLetter->pengirim_id) == $sender->id ? 'selected' : '' }}>
                                {{ $sender->nama }}
                            </option>
                        @endforeach
                    </x-select>

                    <x-input 
                        name="referensi" 
                        label="Referensi / Kode (Opsional)" 
                        value="{{ $incomingLetter->referensi }}" 
                        required="false"
                    />
                </div>

                <div class="mb-4">
                    <label for="tentang" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Perihal / Tentang <span class="text-error-500">*</span>
                    </label>
                    <textarea 
                        name="tentang" 
                        id="tentang" 
                        rows="3" 
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                        required
                    >{{ old('tentang', $incomingLetter->tentang) }}</textarea>
                    @error('tentang')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <x-select 
                    name="status" 
                    label="Status" 
                    required="true"
                >
                    <option value="baru" {{ old('status', $incomingLetter->status) == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ old('status', $incomingLetter->status) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ old('status', $incomingLetter->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </x-select>

                <div class="mb-4">
                    <label for="disposisi" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Catatan Disposisi / Instruksi
                    </label>
                    <textarea 
                        name="disposisi" 
                        id="disposisi" 
                        rows="3" 
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    >{{ old('disposisi', $incomingLetter->disposisi) }}</textarea>
                    @error('disposisi')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                @if($incomingLetter->letterAttachments->isNotEmpty())
                    @php $att = $incomingLetter->letterAttachments->first(); @endphp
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
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('incoming-letters.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Surat Masuk
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
