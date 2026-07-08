@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Tambah Pengguna" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Detail Pengguna Baru" subtitle="Daftarkan pengguna sistem baru beserta peran dan unit kerjanya.">
            <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="name" 
                        label="Nama Lengkap" 
                        placeholder="John Doe" 
                        required="true"
                    />

                    <x-input 
                        name="email" 
                        label="Alamat Email" 
                        type="email" 
                        placeholder="john.doe@kkusb.co.id" 
                        required="true"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="nik" 
                        label="NIK (Nomor Induk Karyawan)" 
                        placeholder="12345678" 
                        required="false"
                    />

                    <x-select 
                        name="unit_id" 
                        label="Unit Kerja / Divisi" 
                        required="false"
                    >
                        <option value="">Pilih Divisi / Unit Kerja</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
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
                        <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </x-select>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input 
                        name="password" 
                        label="Password" 
                        type="password" 
                        placeholder="••••••••" 
                        required="true"
                    />

                    <x-input 
                        name="password_confirmation" 
                        label="Konfirmasi Password" 
                        type="password" 
                        placeholder="••••••••" 
                        required="true"
                    />
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('users.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Pengguna
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
