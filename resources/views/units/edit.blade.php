@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Unit Kerja" />

    <div class="max-w-2xl mx-auto">
        <x-card title="Edit Detail Unit Kerja" subtitle="Perbarui rincian untuk departemen atau divisi terpilih.">
            <form method="POST" action="{{ route('units.update', $unit->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="code" 
                        label="Kode Unit" 
                        value="{{ $unit->code }}" 
                        required="true"
                    />

                    <x-input 
                        name="short_name" 
                        label="Nama Singkat / Inisial" 
                        value="{{ $unit->short_name }}" 
                        required="true"
                    />
                </div>

                <x-input 
                    name="name" 
                    label="Nama Unit Kerja" 
                    value="{{ $unit->name }}" 
                    required="true"
                />

                <x-input 
                    name="color" 
                    label="Warna Label (Hex)" 
                    type="color" 
                    value="{{ $unit->color ?? '#4f46e5' }}" 
                    required="false"
                />

                <x-select 
                    name="kepala_unit_id" 
                    label="Kepala Unit (Pemberi Persetujuan)" 
                    required="false"
                >
                    <option value="">-- Pilih Kepala Unit (Opsional) --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('kepala_unit_id', $unit->kepala_unit_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} (NIK: {{ $user->nik ?? '-' }})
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
                    >{{ old('description', $unit->description) }}</textarea>
                    @error('description')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('units.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Unit Kerja
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
