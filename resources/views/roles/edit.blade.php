@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Edit Peran (Role)" />

    <div class="max-w-3xl mx-auto">
        <x-card title="Edit Detail Peran" subtitle="Perbarui nama peran sistem dan sesuaikan kembali distribusi hak aksesnya.">
            <form method="POST" action="{{ route('roles.update', $role->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <x-input 
                    name="name" 
                    label="Nama Peran (Role)" 
                    value="{{ $role->name }}"
                    required="true"
                    :disabled="$role->name === 'Super Admin'"
                />

                <div>
                    <label class="block mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Distribusi Hak Akses / Izin (Permissions)
                    </label>
                    
                    @if($role->name === 'Super Admin')
                        <div class="p-4 rounded-xl border border-blue-200 dark:border-blue-800 bg-blue-50/50 dark:bg-blue-500/10 text-sm text-blue-700 dark:text-blue-400">
                            Peran Super Admin selalu memiliki semua hak akses sistem secara default dan tidak dapat dikurangi.
                        </div>
                    @else
                        @php
                            $moduleNames = [
                                'user' => 'Manajemen Pengguna',
                                'role' => 'Peran & Izin (Role)',
                                'unit' => 'Unit Kerja / Divisi',
                                'category' => 'Kategori Kearsipan',
                                'ordner' => 'Map Ordner',
                                'box' => 'Box Arsip',
                                'rack' => 'Rak Arsip',
                                'incoming' => 'Surat Masuk',
                                'outgoing' => 'Surat Keluar',
                                'korin' => 'Korespondensi Internal (Korin)',
                                'archive' => 'Arsip Dokumen',
                                'pengirim' => 'Daftar Pengirim',
                                'document_type' => 'Jenis Kategori Surat',
                                'loan' => 'Peminjaman Arsip',
                                'retention' => 'Manajemen Retensi',
                                'audit' => 'Log Audit',
                                'setting' => 'Pengaturan Sistem',
                            ];
                            $actionNames = [
                                'create' => 'Tambah (Create)',
                                'update' => 'Ubah (Update)',
                                'delete' => 'Hapus (Delete)',
                                'view' => 'Lihat (View)',
                            ];
                        @endphp
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-white/[0.01]">
                            @foreach($permissions->groupBy(function($item) {
                                return explode('.', $item->name)[0];
                            }) as $group => $groupPermissions)
                                <div class="space-y-2">
                                    <h4 class="text-xs font-bold uppercase text-brand-600 dark:text-brand-400 tracking-wider mb-2">
                                        Modul {{ $moduleNames[$group] ?? ucfirst($group) }}
                                    </h4>
                                    @foreach($groupPermissions as $permission)
                                        @php
                                            $parts = explode('.', $permission->name);
                                            $action = isset($parts[1]) ? $parts[1] : '';
                                            $readableAction = isset($actionNames[$action]) ? $actionNames[$action] : $permission->name;
                                            if ($permission->name === 'setting.view') {
                                                $readableAction = 'Kelola Pengaturan';
                                            }
                                        @endphp
                                        <label class="flex items-center gap-2 cursor-pointer select-none text-sm text-gray-650 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                                            <input 
                                                type="checkbox" 
                                                name="permissions[]" 
                                                value="{{ $permission->name }}"
                                                {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}
                                                class="rounded border-gray-300 dark:border-gray-700 text-brand-500 focus:ring-brand-500"
                                            />
                                            <span>{{ $readableAction }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <x-button type="button" variant="secondary" onclick="window.location='{{ route('roles.index') }}'">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Peran
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
