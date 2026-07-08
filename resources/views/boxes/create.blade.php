@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Tambah Box Arsip" />

    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Box Baru" subtitle="Tambahkan box penyimpanan dokumen fisik baru dan petakan ke dalam Rak.">
            <form method="POST" action="{{ route('boxes.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="unit_id" 
                        label="Pilih Unit Kerja" 
                        required="true"
                        id="unit_id"
                    >
                        <option value="">-- Pilih Unit Kerja --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', auth()->user()->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->short_name }})
                            </option>
                        @endforeach
                    </x-select>

                    <x-input 
                        name="code" 
                        label="Kode Box" 
                        placeholder="Pilih unit untuk generate otomatis" 
                        required="true"
                        readonly="readonly"
                        id="code"
                        class="bg-gray-100 dark:bg-gray-800/50 cursor-not-allowed opacity-80"
                    />
                </div>

                <x-input 
                    name="name" 
                    label="Nama Box" 
                    placeholder="Contoh: Box Dokumen Transaksi 2026" 
                    required="true"
                />

                <x-select 
                    name="archive_rack_id" 
                    label="Pilih Rak Penyimpanan (Opsional)" 
                    required="false"
                >
                    <option value="">-- Pilih Rak (Opsional) --</option>
                    @foreach($racks as $rack)
                        <option value="{{ $rack->id }}" {{ old('archive_rack_id') == $rack->id ? 'selected' : '' }}>
                            {{ $rack->name }} ({{ $rack->code }})
                        </option>
                    @endforeach
                </x-select>

                <x-select 
                    name="status" 
                    label="Status Box" 
                    required="true"
                >
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Penuh" {{ old('status') == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                    <option value="Non-Aktif" {{ old('status') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                </x-select>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('boxes.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Box
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const unitSelect = document.getElementById('unit_id');
        const codeInput = document.getElementById('code');

        function updateBoxCode() {
            const unitId = unitSelect.value;

            if (unitId) {
                codeInput.placeholder = 'Sedang men-generate...';
                
                fetch(`{{ route('boxes.next-code') }}?unit_id=${unitId}`)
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
                        console.error('Error fetching box code:', error);
                        codeInput.placeholder = 'Gagal men-generate kode';
                    });
            } else {
                codeInput.value = '';
                codeInput.placeholder = 'Pilih unit untuk generate otomatis';
            }
        }

        if (unitSelect && codeInput) {
            unitSelect.addEventListener('change', updateBoxCode);
            
            // Run on initial load if unit is already selected
            if (unitSelect.value) {
                updateBoxCode();
            }
        }
    });
</script>
@endpush
