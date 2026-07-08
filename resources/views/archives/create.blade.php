@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Unggah Arsip Digital Baru" />

    <div class="max-w-4xl mx-auto">
        <x-card title="Registrasi Arsip Baru" subtitle="Unggah berkas digital dokumen kearsipan dan petakan lokasi fisiknya.">
            <form id="archive-upload-form" method="POST" action="{{ route('archives.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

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

                <!-- Ordner dan Rak Lokasi Fisik -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="ordner_id" 
                        label="Pilih Map Ordner Fisik" 
                        required="true"
                        class="select2-searchable"
                    >
                        <option value="">-- Pilih Ordner --</option>
                        @foreach($ordners as $ordner)
                            <option value="{{ $ordner->id }}" 
                                    data-category="{{ $ordner->category_id }}" 
                                    data-unit="{{ $ordner->unit_id }}" 
                                    {{ old('ordner_id') == $ordner->id ? 'selected' : '' }}>
                                {{ $ordner->code }} (Kategori: {{ $ordner->category?->name }}, Divisi: {{ $ordner->unit?->short_name }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-input 
                        name="shelf_code" 
                        label="Kode Rak Lokasi Fisik (Opsional)" 
                        placeholder="Contoh: Baris A-1, Lemari 2" 
                        required="false"
                    />
                </div>

                <!-- Kolom Kategori dan Divisi otomatis terisi ketika Ordner dipilih -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="category_id" 
                        label="Kategori Kearsipan (Otomatis)" 
                        required="true"
                        class="select2-searchable"
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->code }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-select 
                        name="unit_id" 
                        label="Divisi Pemilik (Otomatis)" 
                        required="true"
                        class="select2-searchable"
                    >
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->code }})
                            </option>
                        @endforeach
                    </x-select>
                </div>

                <!-- Input Dinamis untuk Unggah Banyak Arsip Sekaligus -->
                <div class="border border-gray-200 dark:border-gray-800 rounded-xl overflow-hidden mt-6 bg-white dark:bg-gray-900 shadow-xs">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-800 flex justify-between items-center bg-gray-50/50 dark:bg-white/[0.01]">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">Daftar Arsip Dokumen</h3>
                            <p class="text-xs text-gray-400">Tambahkan baris untuk mengunggah banyak arsip sekaligus ke dalam ordner terpilih.</p>
                        </div>
                        <button type="button" id="add-row-btn" class="inline-flex items-center px-2.5 py-1.5 border border-brand-500 text-xs font-semibold rounded-lg text-brand-650 bg-transparent hover:bg-brand-50 dark:hover:bg-brand-500/10 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Baris Dokumen
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-white/[0.02] text-gray-500 dark:text-gray-400 font-semibold border-b border-gray-200 dark:border-gray-800">
                                    <th class="px-4 py-3 w-1/3">Kode Arsip / Klasifikasi</th>
                                    <th class="px-4 py-3 w-1/3">Judul / Nama Dokumen</th>
                                    <th class="px-4 py-3 w-1/3">Unggah Berkas (PDF, Word, Gambar)</th>
                                    <th class="px-4 py-3 text-center w-[80px]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="archive-rows-body">
                                <tr id="row-0" class="border-b border-gray-150 dark:border-gray-800 hover:bg-gray-50/30 dark:hover:bg-white/[0.01]">
                                    <td class="px-4 py-3">
                                        <input type="text" name="items[0][code]" required placeholder="Contoh: KKUSB-IT-2026-0001" 
                                               class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 font-mono font-semibold" />
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" name="items[0][title]" required placeholder="Judul / Nama Dokumen" 
                                               class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500" />
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="file" name="items[0][file]" required 
                                               class="w-full text-xs text-gray-500 dark:text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 dark:file:bg-brand-500/10 dark:file:text-brand-400 hover:file:bg-brand-100 cursor-pointer" />
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="text-gray-400 italic text-[10px]">Utama</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('archives.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Semua Arsip (Draft)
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
                    $(categorySelect).trigger('change.select2');
                }
                if (unitId) {
                    unitSelect.value = unitId;
                    unitSelect.dispatchEvent(new Event('change'));
                    $(unitSelect).trigger('change.select2');
                }
            }
        }

        if (ordnerSelect && categorySelect && unitSelect) {
            $(ordnerSelect).on('change', handleOrdnerChange);
            
            // Trigger on page load if ordner is pre-selected
            if (ordnerSelect.value) {
                handleOrdnerChange();
            }
        }

        // Dynamic Rows Logic
        let rowIndex = 1;
        const addRowBtn = document.getElementById('add-row-btn');
        const rowsBody = document.getElementById('archive-rows-body');

        if (addRowBtn && rowsBody) {
            addRowBtn.addEventListener('click', function() {
                const tr = document.createElement('tr');
                tr.className = 'border-b border-gray-150 dark:border-gray-800 hover:bg-gray-50/30 dark:hover:bg-white/[0.01]';
                tr.id = `row-${rowIndex}`;
                
                tr.innerHTML = `
                    <td class="px-4 py-3">
                        <input type="text" name="items[${rowIndex}][code]" required placeholder="Contoh: KKUSB-IT-2026-0001" 
                               class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 font-mono font-semibold" />
                    </td>
                    <td class="px-4 py-3">
                        <input type="text" name="items[${rowIndex}][title]" required placeholder="Judul / Nama Dokumen" 
                               class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500" />
                    </td>
                    <td class="px-4 py-3">
                        <input type="file" name="items[${rowIndex}][file]" required 
                               class="w-full text-xs text-gray-500 dark:text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 dark:file:bg-brand-500/10 dark:file:text-brand-400 hover:file:bg-brand-100 cursor-pointer" />
                    </td>
                    <td class="px-4 py-3 text-center">
                        <button type="button" onclick="removeRow(${rowIndex})" class="text-error-500 hover:text-error-750 font-medium text-xs">
                            Hapus
                        </button>
                    </td>
                `;
                rowsBody.appendChild(tr);
                rowIndex++;
            });
        }

        window.removeRow = function(index) {
            const row = document.getElementById(`row-${index}`);
            if (row) {
                row.remove();
            }
        };

        // Form Submit Validation for files
        const form = document.getElementById('archive-upload-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const fileInputs = form.querySelectorAll('input[type="file"]');
                let allFilled = true;
                
                fileInputs.forEach(input => {
                    if (input.files.length === 0) {
                        allFilled = false;
                    }
                });
                
                if (!allFilled) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Berkas Belum Diisi',
                        text: 'Harap unggah berkas dokumen pada setiap baris sebelum menyimpan arsip!',
                        confirmButtonColor: '#4f46e5'
                    });
                }
            });
        }
    });
</script>
@endpush

