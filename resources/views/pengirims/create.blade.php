@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Tambah Pengirim Eksternal" />

    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Pengirim Baru" subtitle="Tambah informasi kontak pengirim surat eksternal.">
            <form method="POST" action="{{ route('pengirims.store') }}" class="space-y-4">
                @csrf

                <x-input 
                    name="nama" 
                    label="Nama Pengirim / Institusi" 
                    placeholder="Contoh: PT. Sukses Sejahtera, Dinas Koperasi Jawa Barat" 
                    required="true"
                />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="email" 
                        label="Alamat Email" 
                        type="email" 
                        placeholder="kontak@perusahaan.com" 
                        required="false"
                    />

                    <x-input 
                        name="telepon" 
                        label="Nomor Telepon" 
                        placeholder="Contoh: 081234567890" 
                        required="false"
                    />
                </div>

                <div class="mb-4">
                    <label for="alamat" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Alamat Kantor
                    </label>
                    <textarea 
                        name="alamat" 
                        id="alamat" 
                        rows="4" 
                        placeholder="Masukkan alamat lengkap..."
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                    >{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('pengirims.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Pengirim
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
