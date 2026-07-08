@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Jenis Dokumen" />

    <div class="max-w-2xl mx-auto">
        <x-card title="Edit Detail Jenis Dokumen" subtitle="Perbarui rincian untuk jenis dokumen terpilih.">
            <form method="POST" action="{{ route('document-types.update', $documentType->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="name" 
                        label="Nama Jenis Dokumen" 
                        value="{{ $documentType->name }}" 
                        required="true"
                    />

                    <x-input 
                        name="code" 
                        label="Singkatan / Kode Jenis" 
                        value="{{ $documentType->code }}" 
                        placeholder="Contoh: UND, SK, SP" 
                        required="false"
                    />
                </div>

                <x-select 
                    name="unit_id" 
                    label="Milik Unit Kerja / Divisi (Opsional)" 
                    required="false"
                >
                    <option value="">-- Semua Unit (Global) --</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id', $documentType->unit_id) == $unit->id ? 'selected' : '' }}>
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
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    >{{ old('description', $documentType->description) }}</textarea>
                    @error('description')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('document-types.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Jenis Dokumen
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
