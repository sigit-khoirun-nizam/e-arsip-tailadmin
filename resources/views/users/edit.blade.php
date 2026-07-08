@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Pengguna" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Edit Detail Pengguna" subtitle="Ubah informasi kredensial, divisi, atau peran pengguna. Biarkan password kosong jika tidak ingin diubah.">
            <form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="name" 
                        label="Nama Lengkap" 
                        value="{{ $user->name }}" 
                        required="true"
                    />

                    <x-input 
                        name="email" 
                        label="Alamat Email" 
                        type="email" 
                        value="{{ $user->email }}" 
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="nik" 
                        label="NIK (Nomor Induk Karyawan)" 
                        value="{{ $user->nik }}" 
                        required="false"
                    />

                    <x-select 
                        name="unit_id" 
                        label="Unit Kerja / Divisi" 
                        required="false"
                    >
                        <option value="">Pilih Divisi / Unit Kerja</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', $user->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->code }})
                            </option>
                        @endforeach
                    </x-select>
                </div>

                <x-select 
                    name="role" 
                    label="Peran Sistem" 
                    required="true"
                >
                    <option value="">Pilih Peran (Role)</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ old('role', $userRole) == $role->name ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </x-select>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="password" 
                        label="Password Baru" 
                        type="password" 
                        placeholder="Biarkan kosong jika tidak diubah" 
                        required="false"
                    />

                    <x-input 
                        name="password_confirmation" 
                        label="Konfirmasi Password Baru" 
                        type="password" 
                        placeholder="Biarkan kosong jika tidak diubah" 
                        required="false"
                    />
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('users.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Pengguna
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
