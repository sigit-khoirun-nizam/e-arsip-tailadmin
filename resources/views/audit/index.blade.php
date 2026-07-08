@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Log Audit Sistem & Keamanan" />

    <div class="space-y-6" x-data="{ activeTab: '{{ request()->has('logins_page') ? 'logins' : (request()->has('imports_page') ? 'imports' : 'activities') }}' }">
        <!-- Tab navigation -->
        <div class="flex border-b border-gray-200 dark:border-gray-800">
            <button 
                @click="activeTab = 'activities'" 
                :class="activeTab === 'activities' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                class="py-3 px-6 border-b-2 font-medium text-sm focus:outline-none transition-colors"
            >
                Log Tindakan Sistem
            </button>
            <button 
                @click="activeTab = 'logins'" 
                :class="activeTab === 'logins' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                class="py-3 px-6 border-b-2 font-medium text-sm focus:outline-none transition-colors"
            >
                Riwayat Login Pengguna
            </button>
            <button 
                @click="activeTab = 'imports'" 
                :class="activeTab === 'imports' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                class="py-3 px-6 border-b-2 font-medium text-sm focus:outline-none transition-colors"
            >
                Log Impor CSV
            </button>
        </div>

        <!-- TAB CONTENT: System Action Logs -->
        <div x-show="activeTab === 'activities'">
            <x-card title="Audit Tindakan Sistem" subtitle="Jejak audit terperinci dari semua tindakan pembuatan, pembaruan, dan penghapusan dalam aplikasi.">
                @if($activities->isEmpty())
                    <div class="py-12 text-center text-gray-400 dark:text-gray-500 text-sm">
                        Tidak ada catatan aktivitas yang ditemukan.
                    </div>
                @else
                    <x-table>
                        <x-slot:thead>
                            <tr>
                                <th class="px-6 py-3 font-medium">Waktu Tindakan</th>
                                <th class="px-6 py-3 font-medium">Pengguna</th>
                                <th class="px-6 py-3 font-medium">Modul / Model</th>
                                <th class="px-6 py-3 font-medium">Tindakan</th>
                                <th class="px-6 py-3 font-medium">Alamat IP</th>
                            </tr>
                        </x-slot:thead>

                        @foreach($activities as $act)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($act->created_at)->timezone('Asia/Jakarta')->format('d M Y H:i:s') }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-805 dark:text-white">
                                    {{ $act->user?->name ?? 'Sistem / Anonim' }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300 text-xs">
                                    {{ class_basename($act->auditable_type) }} (ID: {{ $act->auditable_id }})
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-250">
                                    {{ $act->action }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400 font-mono">
                                    {{ $act->ip_address }}
                                </td>
                            </tr>
                        @endforeach
                    </x-table>

                    <div class="mt-4">
                        {{ $activities->links() }}
                    </div>
                @endif
            </x-card>
        </div>

        <!-- TAB CONTENT: User Login History -->
        <div x-show="activeTab === 'logins'">
            <x-card title="Sesi Login" subtitle="Log audit login pegawai, alamat IP, dan peramban yang digunakan.">
                @if($logins->isEmpty())
                    <div class="py-12 text-center text-gray-400 dark:text-gray-500 text-sm">
                        Tidak ada catatan sesi login yang ditemukan.
                    </div>
                @else
                    <x-table>
                        <x-slot:thead>
                            <tr>
                                <th class="px-6 py-3 font-medium">Waktu Sesi</th>
                                <th class="px-6 py-3 font-medium">Nama Pegawai</th>
                                <th class="px-6 py-3 font-medium">Alamat IP</th>
                                <th class="px-6 py-3 font-medium">Perangkat & Peramban</th>
                            </tr>
                        </x-slot:thead>

                        @foreach($logins as $login)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($login->login_at)->timezone('Asia/Jakarta')->format('d M Y H:i:s') }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-850 dark:text-white">
                                    {{ $login->user?->name }}
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-gray-600 dark:text-gray-300">
                                    {{ $login->ip_address }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-550 dark:text-gray-400">
                                    {{ Str::limit($login->device, 80) }}
                                </td>
                            </tr>
                        @endforeach
                    </x-table>

                    <div class="mt-4">
                        {{ $logins->links() }}
                    </div>
                @endif
            </x-card>
        </div>

        <!-- TAB CONTENT: CSV Import Logs -->
        <div x-show="activeTab === 'imports'">
            <x-card title="Riwayat Impor Massal" subtitle="Log audit yang mendetailkan unggahan lembar Excel/CSV.">
                @if($imports->isEmpty())
                    <div class="py-12 text-center text-gray-400 dark:text-gray-500 text-sm">
                        Tidak ada catatan impor massal yang ditemukan.
                    </div>
                @else
                    <x-table>
                        <x-slot:thead>
                            <tr>
                                <th class="px-6 py-3 font-medium">Tanggal Unggah</th>
                                <th class="px-6 py-3 font-medium">Nama Berkas</th>
                                <th class="px-6 py-3 font-medium text-center">Jumlah Baris</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium">Pengunggah</th>
                                <th class="px-6 py-3 font-medium">Catatan Log</th>
                            </tr>
                        </x-slot:thead>

                        @foreach($imports as $imp)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($imp->created_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800 dark:text-white">
                                    {{ $imp->original_file_name }}
                                </td>
                                <td class="px-6 py-4 text-center text-gray-700 dark:text-gray-300 text-sm font-mono">
                                    {{ $imp->row_count ?? 0 }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($imp->status === 'success')
                                        <x-badge color="green">SUKSES</x-badge>
                                    @else
                                        <x-badge color="red">GAGAL</x-badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $imp->uploader?->name }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400 italic">
                                    {{ Str::limit($imp->log_message ?? '-', 50) }}
                                </td>
                            </tr>
                        @endforeach
                    </x-table>

                    <div class="mt-4">
                        {{ $imports->links() }}
                    </div>
                @endif
            </x-card>
        </div>
    </div>
@endsection
