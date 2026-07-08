@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Registrasi Surat Masuk" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Informasi Surat" subtitle="Catat surat masuk dengan detail fisik dan instruksi awal.">
            <form method="POST" action="{{ route('incoming-letters.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="no_surat" 
                        label="Nomor Surat" 
                        placeholder="Contoh: 001/INV/KKUSB/VI/2026" 
                        required="true"
                    />

                    <x-input 
                        name="tanggal" 
                        label="Tanggal Diterima" 
                        type="date" 
                        value="{{ date('Y-m-d') }}" 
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
                            <option value="{{ $sender->id }}" {{ old('pengirim_id') == $sender->id ? 'selected' : '' }}>
                                {{ $sender->nama }}
                            </option>
                        @endforeach
                    </x-select>

                    <x-input 
                        name="referensi" 
                        label="Referensi / Kode (Opsional)" 
                        placeholder="Contoh: PO-12345" 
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
                        placeholder="Ringkasan tentang isi surat..."
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                        required
                    >{{ old('tentang') }}</textarea>
                    @error('tentang')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <x-select 
                    name="status" 
                    label="Status" 
                    required="true"
                >
                    <option value="baru" {{ old('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ old('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </x-select>

                <div class="mb-4">
                    <label for="disposisi" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Catatan Disposisi / Instruksi Awal
                    </label>
                    <textarea 
                        name="disposisi" 
                        id="disposisi" 
                        rows="3" 
                        placeholder="Contoh: Teruskan ke Manajer HRD untuk ditinjau."
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    >{{ old('disposisi') }}</textarea>
                    @error('disposisi')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <x-file-upload 
                    name="attachment" 
                    label="PDF atau Berkas Hasil Pindai" 
                    required="false"
                />

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('incoming-letters.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Surat Masuk
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
