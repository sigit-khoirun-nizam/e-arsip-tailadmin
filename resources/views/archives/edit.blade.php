@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Arsip Digital" />

    <div class="max-w-4xl mx-auto">
        <x-card title="Edit Arsip" subtitle="Perbarui metadata dan lokasi fisik arsip.">
            <form id="archive-edit-form" method="POST" action="{{ route('archives.update', $archive->id) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    @push('scripts')
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            let errorHtml = '<ul style="text-align: left; list-style-type: disc; padding-left: 20px; font-size: 14px; line-height: 1.5; color: #ef4444;">';
                            @foreach ($errors->all() as $error)
                                errorHtml += '<li>{{ addslashes($error) }}</li>';
                            @endforeach
                            errorHtml += '</ul>';

                            Swal.fire({
                                icon: 'error',
                                title: 'Kesalahan Pengisian Form',
                                html: errorHtml,
                                confirmButtonColor: '#ef4444',
                                confirmButtonText: 'Perbaiki'
                            });
                        });
                    </script>
                    @endpush
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="code" 
                        label="Kode Arsip / Klasifikasi" 
                        value="{{ old('code', $archive->code) }}"
                        required="true"
                    />

                    <x-input 
                        name="title" 
                        label="Judul / Nama Dokumen" 
                        value="{{ old('title', $archive->title) }}"
                        required="true"
                    />
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi (Opsional)</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-2 text-sm text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-brand-500 focus:border-brand-500">{{ old('description', $archive->description) }}</textarea>
                </div>

                <div class="space-y-6 border-t border-gray-100 pt-5 mt-6 dark:border-gray-800">
                    <div>
                      <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Unggah Berkas Baru (Opsional, akan menjadi versi terbaru)
                      </label>
                      <input type="file" name="file" class="focus:border-ring-brand-300 shadow-theme-xs focus:file:ring-brand-300 h-11 w-full overflow-hidden rounded-lg border border-gray-300 bg-transparent text-sm text-gray-500 transition-colors file:mr-5 file:border-collapse file:cursor-pointer file:rounded-l-lg file:border-0 file:border-r file:border-solid file:border-gray-200 file:bg-gray-50 file:py-3 file:pr-3 file:pl-3.5 file:text-sm file:text-gray-700 placeholder:text-gray-400 hover:file:bg-gray-100 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400 dark:text-white/90 dark:file:border-gray-800 dark:file:bg-white/[0.03] dark:file:text-gray-400 dark:placeholder:text-gray-400">
                      <p class="text-xs text-gray-400 mt-2">Kosongkan jika Anda tidak ingin memperbarui berkas dokumen. File baru akan dicatat sebagai versi terbaru.</p>
                    </div>
                </div>

                <hr class="border-gray-200 dark:border-gray-700 my-4" />
                <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-2">Lokasi Fisik</h4>

                <!-- Ordner dan Rak Lokasi Fisik -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="ordner_id" 
                        id="ordner_id"
                        label="Pilih Map Ordner Fisik" 
                        required="true"
                        class="select2-searchable"
                    >
                        <option value="">-- Pilih Ordner --</option>
                        @foreach($ordners as $ordner)
                            <option value="{{ $ordner->id }}" 
                                    data-category="{{ $ordner->category_id }}" 
                                    data-unit="{{ $ordner->unit_id }}" 
                                    {{ old('ordner_id', $archive->ordner_id) == $ordner->id ? 'selected' : '' }}>
                                {{ $ordner->code }} (Kategori: {{ $ordner->category?->name }}, Divisi: {{ $ordner->unit?->short_name }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-input 
                        name="shelf_code" 
                        label="Kode Rak Lokasi Fisik (Opsional)" 
                        placeholder="Contoh: Baris A-1, Lemari 2" 
                        value="{{ old('shelf_code', $archive->shelf_code) }}"
                        required="false"
                    />
                </div>

                <!-- Kolom Kategori dan Divisi otomatis terisi ketika Ordner dipilih -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <x-select 
                        name="category_id" 
                        id="category_id"
                        label="Kategori Kearsipan (Otomatis)" 
                        required="true"
                        class="select2-searchable"
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $archive->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->code }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-select 
                        name="unit_id" 
                        id="unit_id"
                        label="Divisi Pemilik (Otomatis)" 
                        required="true"
                        class="select2-searchable"
                    >
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', $archive->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->code }})
                            </option>
                        @endforeach
                    </x-select>
                </div>

                <div class="flex justify-end gap-3 pt-4 mt-6 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('archives.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Perubahan
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ordnerSelect = document.getElementById('ordner_id');
        const categorySelect = document.getElementById('category_id');
        const unitSelect = document.getElementById('unit_id');

        function handleOrdnerChange() {
            const selectedOption = ordnerSelect.options[ordnerSelect.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const categoryId = selectedOption.getAttribute('data-category');
                const unitId = selectedOption.getAttribute('data-unit');
                
                if (categoryId) {
                    categorySelect.value = categoryId;
                    categorySelect.dispatchEvent(new Event('change'));
                    if(typeof $ !== 'undefined') {
                        $(categorySelect).trigger('change.select2');
                    }
                }
                if (unitId) {
                    unitSelect.value = unitId;
                    unitSelect.dispatchEvent(new Event('change'));
                    if(typeof $ !== 'undefined') {
                        $(unitSelect).trigger('change.select2');
                    }
                }
            }
        }

        if (ordnerSelect && categorySelect && unitSelect) {
            if(typeof $ !== 'undefined') {
                $(ordnerSelect).on('change', handleOrdnerChange);
            } else {
                ordnerSelect.addEventListener('change', handleOrdnerChange);
            }
        }
    });
</script>
@endpush
