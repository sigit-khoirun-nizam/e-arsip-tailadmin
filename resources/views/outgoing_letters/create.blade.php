@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Registrasi Surat Keluar" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Informasi Surat" subtitle="Catat surat keluar baru. Nomor surat akan dibuat secara otomatis oleh sistem.">
            <form method="POST" action="{{ route('outgoing-letters.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="mb-4">
                    <x-input 
                        name="nomor_surat_preview" 
                        id="nomor_surat_preview"
                        label="Nomor Surat (Otomatis)" 
                        value="{{ $nextNumberFormatted ?? '001' }}..." 
                        readonly="true"
                        class="bg-gray-50 text-gray-500 cursor-not-allowed dark:bg-gray-800"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="tanggal" 
                        label="Tanggal Surat" 
                        type="date" 
                        value="{{ date('Y-m-d') }}" 
                        required="true"
                    />

                    <x-input 
                        name="kepada" 
                        label="Penerima (Kepada)" 
                        placeholder="Contoh: PT. Global Niaga, Bpk. Ahmad (Manager)" 
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="tanggal_pengiriman" 
                        label="Tanggal Pengiriman (Opsional)" 
                        type="date" 
                        value="{{ old('tanggal_pengiriman') }}" 
                        required="false"
                    />

                    <x-input 
                        name="tanggal_penerimaan" 
                        label="Tanggal Penerimaan (Opsional)" 
                        type="date" 
                        value="{{ old('tanggal_penerimaan') }}" 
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
                            <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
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
                            <option value="{{ $docType->id }}" {{ old('document_type_id') == $docType->id ? 'selected' : '' }}>
                                {{ $docType->name }} ({{ $docType->code }})
                            </option>
                        @endforeach
                    </x-select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="perihal" 
                        label="Perihal (Subjek)" 
                        placeholder="Contoh: Penawaran Kerja Sama Pengadaan ATK" 
                        required="true"
                    />

                    <x-input 
                        name="referensi" 
                        label="Nomor Referensi (Opsional)" 
                        placeholder="Contoh: PO-456/VI/2026" 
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
                        placeholder="Masukkan detail mengenai tujuan surat atau instruksi..."
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    >{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <x-file-upload 
                    name="attachment" 
                    label="PDF atau Berkas Hasil Pindai" 
                    required="false"
                />

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('outgoing-letters.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan dan Generate Nomor
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection

@push('scripts')
    @if(isset($previousLetterNumber))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Peringatan Berkas Surat',
                    text: 'Nomor surat sebelumnya ({{ $previousLetterNumber }}) belum mengisi/mengunggah berkas. Apakah Anda yakin ingin mendaftarkan nomor surat baru?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#465fff', /* brand-500 */
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Tetap Lanjutkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        window.location.href = "{{ route('outgoing-letters.index') }}";
                    }
                });
            });
        </script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const units = @json($units);
            const documentTypes = @json($documentTypes);
            const nextNumber = "{{ $nextNumberFormatted ?? '001' }}";

            function updateNomorSurat() {
                const tanggalInput = document.querySelector('input[name="tanggal"]');
                const unitSelect = document.querySelector('select[name="unit_id"]');
                const docTypeSelect = document.querySelector('select[name="document_type_id"]');

                if (!tanggalInput || !unitSelect || !docTypeSelect) return;

                const tanggal = tanggalInput.value;
                const unitId = unitSelect.value;
                const docTypeId = docTypeSelect.value;

                if (!tanggal) return;

                const dateObj = new Date(tanggal);
                const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                const year = dateObj.getFullYear();

                let unitCode = '...';
                if (unitId) {
                    const unit = units.find(u => u.id == unitId);
                    if (unit) unitCode = unit.code;
                }

                let docCode = 'GEN';
                if (docTypeId) {
                    const doc = documentTypes.find(d => d.id == docTypeId);
                    if (doc && doc.code) docCode = doc.code;
                }

                const preview = `${nextNumber}.${unitCode}/${docCode}/${month}.${year}`;
                const previewInput = document.getElementById('nomor_surat_preview');
                if (previewInput) {
                    previewInput.value = preview;
                }
            }

            document.querySelector('input[name="tanggal"]').addEventListener('change', updateNomorSurat);
            document.querySelector('select[name="unit_id"]').addEventListener('change', updateNomorSurat);
            document.querySelector('select[name="document_type_id"]').addEventListener('change', updateNomorSurat);

            // Run once on load
            updateNomorSurat();
        });
    </script>
@endpush
