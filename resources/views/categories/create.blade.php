@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Tambah Kategori" />

    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Kategori Baru" subtitle="Tambah kategori arsip baru beserta parameter masa retensinya.">
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="code" 
                        label="Kode Kategori" 
                        placeholder="Contoh: KEU, SDM, HUK" 
                        required="true"
                    />

                    <x-input 
                        name="retention_years" 
                        label="Masa Retensi (Tahun)" 
                        type="number" 
                        placeholder="Contoh: 5" 
                        required="true"
                    />
                </div>

                <x-input 
                    name="name" 
                    label="Nama Kategori" 
                    placeholder="Contoh: Laporan Keuangan Tahunan" 
                    required="true"
                />

                <x-select 
                    name="unit_id" 
                    label="Unit Pemilik (Kontrol Akses)" 
                    required="false"
                >
                    <option value="">Global / Semua Unit</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                            {{ $unit->name }} ({{ $unit->code }})
                        </option>
                    @endforeach
                </x-select>

                <div class="mb-4">
                    <label for="description" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Deskripsi
                    </label>
                    <textarea 
                        name="description" 
                        id="description" 
                        rows="4" 
                        placeholder="Masukkan deskripsi dokumen yang masuk dalam kategori ini..."
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('categories.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Kategori
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
