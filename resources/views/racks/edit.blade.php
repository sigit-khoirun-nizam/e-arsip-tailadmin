@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Rak Arsip" />

    <div class="max-w-2xl mx-auto">
        <x-card title="Ubah Rak Arsip" subtitle="Perbarui detail lokasi atau kapasitas rak penyimpanan terpilih.">
            <form method="POST" action="{{ route('racks.update', $rack->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="code" 
                        label="Kode Rak" 
                        value="{{ $rack->code }}" 
                        required="true"
                    />

                    <x-input 
                        name="name" 
                        label="Nama Rak" 
                        value="{{ $rack->name }}" 
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="location" 
                        label="Lokasi Rak / Gudang" 
                        value="{{ $rack->location }}" 
                        required="true"
                    />

                    <x-input 
                        name="capacity" 
                        label="Kapasitas Maksimal (Box)" 
                        type="number" 
                        value="{{ $rack->capacity }}" 
                        required="true"
                    />
                </div>

                <x-select 
                    name="status" 
                    label="Status Rak" 
                    required="true"
                >
                    <option value="Aktif" {{ old('status', $rack->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Penuh" {{ old('status', $rack->status) == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                    <option value="Non-Aktif" {{ old('status', $rack->status) == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                </x-select>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('racks.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Rak
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
