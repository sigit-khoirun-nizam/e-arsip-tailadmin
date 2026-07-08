@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Draf Memo Internal (Korin)" />

    <div class="max-w-4xl mx-auto">
        <x-card title="Detail Korin Baru" subtitle="Buat draf memo atau surat internal dengan target unit tujuan dan alur persetujuan tanda tangan.">
            <form method="POST" action="{{ route('korins.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="nomor_surat" 
                        label="Nomor Referensi Surat" 
                        placeholder="Contoh: KKUSB/KORIN/IT/001/2026" 
                        required="true"
                    />

                    <x-input 
                        name="tanggal_surat" 
                        label="Tanggal Surat" 
                        type="date" 
                        value="{{ date('Y-m-d') }}" 
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="unit_pengirim_id" 
                        label="Unit Pengirim (Asal)" 
                        required="true"
                    >
                        <option value="">Pilih Unit Asal</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_pengirim_id') == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->code }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-input 
                        name="perihal" 
                        label="Perihal (Subjek)" 
                        placeholder="Contoh: Koordinasi Rapat Pleno Semesteran" 
                        required="true"
                    />
                </div>

                <!-- Multiple Target Units Checkboxes -->
                <div class="mb-4">
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Unit Kerja Tujuan (Tujuan) <span class="text-error-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-4 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-white/[0.01]">
                        @foreach($units as $unit)
                            <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:text-brand-500">
                                <input 
                                    type="checkbox" 
                                    name="tujuan_unit_ids[]" 
                                    value="{{ $unit->id }}"
                                    class="rounded border-gray-300 dark:border-gray-700 text-brand-500 focus:ring-brand-500"
                                    {{ is_array(old('tujuan_unit_ids')) && in_array($unit->id, old('tujuan_unit_ids')) ? 'checked' : '' }}
                                />
                                {{ $unit->short_name }} - {{ $unit->name }}
                            </label>
                        @endforeach
                    </div>
                    @error('tujuan_unit_ids')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Letter Body (isi) -->
                <div class="mb-4">
                    <label for="isi" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Isi Surat (Konten) <span class="text-error-500">*</span>
                    </label>
                    <textarea 
                        name="isi" 
                        id="isi" 
                        rows="8" 
                        placeholder="Tuliskan isi surat atau memo internal di sini..."
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500 font-sans"
                        required
                    >{{ old('isi') }}</textarea>
                    @error('isi')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('korins.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Draf
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/classic/ckeditor.js"></script>
    <style>
        .ck-editor__editable_inline {
            min-height: 300px;
        }
        .ck-editor {
            color: #1f2937;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.querySelector('#isi');
            if (textarea) {
                textarea.removeAttribute('required');
                ClassicEditor
                    .create(textarea, {
                        toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo' ]
                    })
                    .catch(error => {
                        console.error(error);
                    });
            }
        });
    </script>
@endpush
