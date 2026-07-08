@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Box Arsip" />

    <div class="max-w-2xl mx-auto">
        <x-card title="Ubah Box Arsip" subtitle="Perbarui pemetaan rak atau detail nama kontainer box terpilih.">
            <form method="POST" action="{{ route('boxes.update', $box->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-select 
                        name="unit_id" 
                        label="Unit Kerja" 
                        required="true"
                        disabled="disabled"
                        class="bg-gray-100 dark:bg-gray-800/50 cursor-not-allowed opacity-80"
                    >
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', $box->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->short_name }})
                            </option>
                        @endforeach
                    </x-select>

                    <input type="hidden" name="unit_id" value="{{ $box->unit_id }}">

                    <x-input 
                        name="code" 
                        label="Kode Box" 
                        value="{{ $box->code }}" 
                        required="true"
                        readonly="readonly"
                        class="bg-gray-100 dark:bg-gray-800/50 cursor-not-allowed opacity-80"
                    />
                </div>

                <x-input 
                    name="name" 
                    label="Nama Box" 
                    value="{{ $box->name }}" 
                    required="true"
                />

                <x-select 
                    name="archive_rack_id" 
                    label="Pilih Rak Penyimpanan (Opsional)" 
                    required="false"
                >
                    <option value="">-- Pilih Rak (Opsional) --</option>
                    @foreach($racks as $rack)
                        <option value="{{ $rack->id }}" {{ old('archive_rack_id', $box->archive_rack_id) == $rack->id ? 'selected' : '' }}>
                            {{ $rack->name }} ({{ $rack->code }})
                        </option>
                    @endforeach
                </x-select>

                <x-select 
                    name="status" 
                    label="Status Box" 
                    required="true"
                >
                    <option value="Aktif" {{ old('status', $box->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Penuh" {{ old('status', $box->status) == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                    <option value="Non-Aktif" {{ old('status', $box->status) == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                </x-select>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('boxes.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Box
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
