@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Profil Saya" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Side: User Card -->
        <div class="lg:col-span-1 space-y-6">
            <x-card class="text-center p-6 flex flex-col items-center">
                <div class="relative w-28 h-28 mb-4">
                    <img 
                        id="avatar-preview" 
                        src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=465fff&color=fff&size=128' }}" 
                        alt="Foto Profil" 
                        class="w-full h-full object-cover rounded-full border-4 border-gray-100 dark:border-gray-800 shadow-sm"
                    />
                </div>
                
                <h3 class="text-lg font-bold text-gray-800 dark:text-white/90">{{ $user->name }}</h3>
                <p class="text-xs font-medium font-mono text-gray-500 dark:text-gray-400 mt-0.5">NIK: {{ $user->nik ?? '-' }}</p>
                
                <div class="mt-4 w-full border-t border-gray-100 dark:border-gray-800 pt-4 space-y-3 text-left text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-450">Unit Kerja:</span>
                        <span class="font-semibold text-gray-800 dark:text-white">{{ $user->unit?->name ?? 'Tidak ada' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 dark:text-gray-450">Peran (Role):</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400">
                            {{ $user->roles->pluck('name')->join(', ') ?: 'User' }}
                        </span>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Right Side: Edit Form -->
        <div class="lg:col-span-2">
            <x-card title="Pengaturan Akun" subtitle="Perbarui detail personal, ubah sandi masuk, atau perbarui foto profil Anda.">
                @if(session('success'))
                    <div class="mb-4 p-4 rounded-xl border border-success-200 bg-success-50/50 text-sm text-success-700 dark:border-success-800 dark:bg-success-500/10 dark:text-success-400">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input 
                            name="nik" 
                            label="Nomor Induk Karyawan (NIK)" 
                            value="{{ $user->nik }}" 
                            disabled="true"
                        />

                        <x-input 
                            name="name" 
                            label="Nama Lengkap" 
                            value="{{ old('name', $user->name) }}" 
                            required="true"
                        />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input 
                            name="email" 
                            label="Alamat Email" 
                            type="email" 
                            value="{{ old('email', $user->email) }}" 
                            required="true"
                        />

                        <div>
                            <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Foto Profil / Avatar
                            </label>
                            <input 
                                type="file" 
                                name="avatar" 
                                id="avatar-input"
                                accept="image/*"
                                class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 dark:file:bg-brand-500/10 dark:file:text-brand-400"
                                onchange="previewImage(event)"
                            />
                            @error('avatar')
                                <p class="text-xs text-error-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Ubah Kata Sandi (Kosongkan jika tidak diubah)</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input 
                                name="password" 
                                label="Kata Sandi Baru" 
                                type="password"
                            />

                            <x-input 
                                name="password_confirmation" 
                                label="Konfirmasi Kata Sandi Baru" 
                                type="password"
                            />
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                        <x-button type="submit" variant="primary">
                            Simpan Perubahan
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('avatar-preview');
                output.src = reader.result;
            };
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
@endsection
