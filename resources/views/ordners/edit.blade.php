@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Ordner" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Ubah Ordner" subtitle="Perbarui detail data ordner, unit kearsipan, atau pemetaan box terpilih.">
            <form method="POST" action="{{ route('ordners.update', $ordner->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="code" 
                        label="Kode Ordner" 
                        value="{{ $ordner->code }}" 
                        required="true"
                        readonly="readonly"
                        class="bg-gray-100 dark:bg-gray-800/50 cursor-not-allowed opacity-80"
                    />

                    <x-input 
                        name="period" 
                        label="Periode / Tahun" 
                        value="{{ $ordner->period }}" 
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
                            <option value="{{ $unit->id }}" {{ old('unit_id', $ordner->unit_id) == $unit->id ? 'selected' : '' }}>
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
                            <option value="{{ $cat->id }}" data-retention="{{ $cat->retention_years ?? 5 }}" {{ old('category_id', $ordner->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->code }})
                            </option>
                        @endforeach
                    </x-select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="archive_box_id" 
                        label="Tempatkan di Box (Opsional)" 
                        required="false"
                    >
                        <option value="">-- Pilih Box Arsip (Opsional) --</option>
                        @foreach($boxes as $box)
                            <option value="{{ $box->id }}" {{ old('archive_box_id', $ordner->archive_box_id) == $box->id ? 'selected' : '' }}>
                                {{ $box->name }} ({{ $box->code }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-input 
                        name="retention_expires_at" 
                        label="Tanggal Kedaluwarsa Retensi" 
                        type="date" 
                        value="{{ $ordner->retention_expires_at ? \Carbon\Carbon::parse($ordner->retention_expires_at)->format('Y-m-d') : '' }}" 
                        required="true"
                        readonly="readonly"
                    />
                </div>

                <x-select 
                    name="status" 
                    label="Status Ordner" 
                    required="true"
                >
                    <option value="Aktif" {{ old('status', $ordner->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Penuh" {{ old('status', $ordner->status) == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                    <option value="Non-Aktif" {{ old('status', $ordner->status) == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                </x-select>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('ordners.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Ordner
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

        if (categorySelect && retentionInput) {
            categorySelect.addEventListener('change', updateRetentionDate);
        }
    });
</script>
@endpush
