@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Tambah Ordner Baru" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Detail Ordner Baru" subtitle="Tambahkan map ordner fisik baru untuk pengelompokan bundel dokumen.">
            <form method="POST" action="{{ route('ordners.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="code" 
                        label="Kode Ordner" 
                        placeholder="Pilih kategori untuk generate otomatis" 
                        required="true"
                        readonly="readonly"
                        class="bg-gray-100 dark:bg-gray-800/50 cursor-not-allowed opacity-80"
                    />

                    <x-input 
                        name="period" 
                        label="Periode / Tahun" 
                        placeholder="Contoh: 2026" 
                        value="{{ date('Y') }}"
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="unit_id" 
                        label="Pilih Unit Pemilik" 
                        required="true"
                    >
                        <option value="">-- Pilih Unit Kerja --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', auth()->user()->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->code }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-select 
                        name="category_id" 
                        label="Pilih Kategori Kearsipan" 
                        required="true"
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" data-retention="{{ $cat->retention_years ?? 5 }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->code }})
                            </option>
                        @endforeach
                    </x-select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="retention_expires_at" 
                        label="Tanggal Kedaluwarsa Retensi" 
                        type="date" 
                        required="true"
                        readonly="readonly"
                    />

                    <x-select 
                        name="status" 
                        label="Status Ordner" 
                        required="true"
                    >
                        <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Penuh" {{ old('status') == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                        <option value="Non-Aktif" {{ old('status') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </x-select>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('ordners.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Ordner
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('category_id');
        const periodInput = document.getElementById('period');
        const codeInput = document.getElementById('code');
        const retentionInput = document.getElementById('retention_expires_at');

        function updateRetentionDate() {
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            if (!selectedOption || !selectedOption.value) {
                retentionInput.value = '';
                return;
            }
            const retentionYears = parseInt(selectedOption.getAttribute('data-retention')) || 0;
            if (retentionYears > 0) {
                const currentDate = new Date();
                currentDate.setFullYear(currentDate.getFullYear() + retentionYears);
                
                const yyyy = currentDate.getFullYear();
                let mm = currentDate.getMonth() + 1;
                let dd = currentDate.getDate();
                
                if (dd < 10) dd = '0' + dd;
                if (mm < 10) mm = '0' + mm;
                
                retentionInput.value = yyyy + '-' + mm + '-' + dd;
            } else {
                retentionInput.value = '';
            }
        }

        function updateOrdnerCode() {
            const categoryId = categorySelect.value;
            const period = periodInput.value;

            if (categoryId && period) {
                codeInput.placeholder = 'Sedang men-generate...';
                
                fetch(`{{ route('ordners.next-code') }}?category_id=${categoryId}&period=${encodeURIComponent(period)}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data && data.code) {
                            codeInput.value = data.code;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching ordner code:', error);
                        codeInput.placeholder = 'Gagal men-generate kode';
                    });
            } else {
                codeInput.value = '';
                codeInput.placeholder = 'Pilih kategori untuk generate otomatis';
            }
        }

        if (categorySelect && periodInput && codeInput) {
            categorySelect.addEventListener('change', function() {
                updateOrdnerCode();
                updateRetentionDate();
            });
            periodInput.addEventListener('input', updateOrdnerCode);
            
            // Run on initial load if category is already selected
            if (categorySelect.value && periodInput.value) {
                updateOrdnerCode();
            }
            if (categorySelect.value && !retentionInput.value) {
                updateRetentionDate();
            }
        }
    });
</script>
@endpush
