@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Tambah Rak Arsip" />

    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Rak Baru" subtitle="Definisikan lokasi rak penyimpanan dokumen fisik baru di gudang.">
            <form method="POST" action="{{ route('racks.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="code" 
                        label="Kode Rak" 
                        placeholder="Contoh: RAK-A1, RAK-B2" 
                        required="true"
                    />

                    <x-input 
                        name="name" 
                        label="Nama Rak" 
                        placeholder="Contoh: Rak Keuangan Lantai 1" 
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="location" 
                        label="Lokasi Rak / Gudang" 
                        placeholder="Contoh: Gudang Barat Gedung A" 
                        required="true"
                    />

                    <x-input 
                        name="capacity" 
                        label="Kapasitas Maksimal (Box)" 
                        type="number" 
                        placeholder="Contoh: 50" 
                        required="true"
                    />
                </div>

                <x-select 
                    name="status" 
                    label="Status Rak" 
                    required="true"
                >
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Penuh" {{ old('status') == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                    <option value="Non-Aktif" {{ old('status') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                </x-select>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('racks.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Rak
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
