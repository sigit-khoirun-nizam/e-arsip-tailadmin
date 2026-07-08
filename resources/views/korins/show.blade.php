@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <x-breadcrumb title="Detail Korin: {{ $korin->nomor_surat }}" />
        
        <div class="flex items-center gap-2">
            <x-button variant="outline" onclick="window.location='{{ route('korins.index') }}'">
                Kembali ke Daftar
            </x-button>
            <x-button variant="outline" onclick="window.open('{{ route('korins.pdf', $korin->id) }}', '_blank')">
                <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak PDF
            </x-button>
            @if($korin->status != 'Selesai')
                @can('korin.update')
                    <x-button variant="outline" onclick="window.location='{{ route('korins.edit', $korin->id) }}'">
                        Edit
                    </x-button>
                @endcan
            @endif
            @if($korin->status == 'Baru' && (Auth::id() == $korin->dibuat_oleh || Auth::user()->hasAnyRole(['Super Admin', 'Admin'])))
                <form action="{{ route('korins.review', $korin->id) }}" method="POST" class="inline-block">
                    @csrf
                    <x-button type="submit" variant="primary">
                        Ajukan untuk Ditinjau
                    </x-button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{ activeTab: 'details' }">
        <!-- Main Content (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tabs Navigation -->
            <div class="flex border-b border-gray-200 dark:border-gray-800">
                <button 
                    @click="activeTab = 'details'" 
                    :class="activeTab === 'details' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                    class="py-3 px-6 border-b-2 font-medium text-sm focus:outline-none transition-colors"
                >
                    Konten & Detail
                </button>
                <button 
                    @click="activeTab = 'disposisi'" 
                    :class="activeTab === 'disposisi' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                    class="py-3 px-6 border-b-2 font-medium text-sm focus:outline-none transition-colors"
                >
                    Riwayat Disposisi ({{ $korin->korinDisposisis->count() }})
                </button>
                <button 
                    @click="activeTab = 'timeline'" 
                    :class="activeTab === 'timeline' ? 'border-brand-500 text-brand-500 font-semibold dark:text-brand-400 dark:border-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                    class="py-3 px-6 border-b-2 font-medium text-sm focus:outline-none transition-colors"
                >
                    Log Alur Kerja
                </button>
            </div>

            <!-- Tab Content: Details -->
            <div x-show="activeTab === 'details'" class="space-y-6">
                <x-card title="Metadata Memo">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Nomor Surat</span>
                            <span class="font-mono text-base font-bold text-gray-800 dark:text-white mt-1 block">{{ $korin->nomor_surat }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Tanggal Surat</span>
                            <span class="text-gray-800 dark:text-white font-medium mt-1 block">{{ \Carbon\Carbon::parse($korin->tanggal_surat)->format('d M Y') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Divisi Pengirim</span>
                            <span class="text-gray-800 dark:text-white font-medium mt-1 block">{{ $korin->unitPengirim?->name }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Pembuat</span>
                            <span class="text-gray-800 dark:text-white font-medium mt-1 block">{{ $korin->pembuat?->name }}</span>
                        </div>
                        <div class="md:col-span-2">
                            <span class="text-xs text-gray-400 uppercase tracking-wider block font-semibold">Divisi Tujuan</span>
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @foreach($korin->korinTujuans as $tujuan)
                                    <span class="px-3 py-1 bg-gray-100 dark:bg-gray-800 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300">
                                        {{ $tujuan->unitTujuan?->name }} ({{ $tujuan->unitTujuan?->code }})
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </x-card>

                @if($hasTujuanPengurus)
                    <x-card title="Disposisi Pengurus">
                        @php
                            $ketuaId = \App\Models\SystemSetting::where('key', 'ketua_pengurus_id')->value('value');
                            $bendaharaId = \App\Models\SystemSetting::where('key', 'bendahara_pengurus_id')->value('value');
                            $sekretarisId = \App\Models\SystemSetting::where('key', 'sekretaris_pengurus_id')->value('value');

                            $dispKetua = $korin->korinDisposisis->sortByDesc('tanggal_disposisi')->first(fn($d) => $d->dari_user_id == $ketuaId);
                            $dispBendahara = $korin->korinDisposisis->sortByDesc('tanggal_disposisi')->first(fn($d) => $d->dari_user_id == $bendaharaId);
                            $dispSekretaris = $korin->korinDisposisis->sortByDesc('tanggal_disposisi')->first(fn($d) => $d->dari_user_id == $sekretarisId);
                        @endphp

                        <div class="space-y-4 text-sm">
                            <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3">
                                <span class="font-semibold text-gray-750 dark:text-gray-300">1. Ketua Pengurus</span>
                                <div class="mt-1 md:mt-0 text-left md:text-right">
                                    @if($dispKetua)
                                        @if($dispKetua->status === 'Setuju')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500">
                                                Setuju
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500">
                                                Tidak Setuju
                                            </span>
                                        @endif
                                        @if($dispKetua->catatan)
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5 italic font-medium">"{{ $dispKetua->catatan }}"</p>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-450 dark:text-gray-500 font-medium">Belum memberikan keputusan</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-3">
                                <span class="font-semibold text-gray-750 dark:text-gray-300">2. Bendahara Pengurus</span>
                                <div class="mt-1 md:mt-0 text-left md:text-right">
                                    @if($dispBendahara)
                                        @if($dispBendahara->status === 'Setuju')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500">
                                                Setuju
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500">
                                                Tidak Setuju
                                            </span>
                                        @endif
                                        @if($dispBendahara->catatan)
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5 italic font-medium">"{{ $dispBendahara->catatan }}"</p>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-450 dark:text-gray-500 font-medium">Belum memberikan keputusan</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-col md:flex-row md:items-center justify-between pb-1">
                                <span class="font-semibold text-gray-750 dark:text-gray-300">3. Sekretaris Pengurus</span>
                                <div class="mt-1 md:mt-0 text-left md:text-right">
                                    @if($dispSekretaris)
                                        @if($dispSekretaris->status === 'Setuju')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500">
                                                Setuju
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500">
                                                Tidak Setuju
                                            </span>
                                        @endif
                                        @if($dispSekretaris->catatan)
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5 italic font-medium">"{{ $dispSekretaris->catatan }}"</p>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-450 dark:text-gray-500 font-medium">Belum memberikan keputusan</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </x-card>
                @endif

                <x-card title="Perihal & Isi Memo">
                    <div class="border-b border-gray-150 pb-4 mb-4 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-white">{{ $korin->perihal }}</h2>
                    </div>
                    <div class="prose dark:prose-invert max-w-none text-gray-750 dark:text-gray-300 font-sans text-sm leading-relaxed font-normal">
                        {!! $korin->isi !!}
                    </div>

                    @if($korin->is_esign && $korin->file_path)
                        <div class="mt-6 p-4 rounded-xl border border-success-200 bg-success-50/50 dark:border-success-800/30 dark:bg-success-500/5 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400 rounded-lg">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Ditandatangani secara Digital & Aman</h4>
                                    <p class="text-xs text-gray-500">Persetujuan pengurus selesai. PDF verifikasi telah dihasilkan.</p>
                                </div>
                            </div>
                            <x-button variant="success" onclick="window.open('{{ asset('storage/' . $korin->file_path) }}', '_blank')">
                                Lihat PDF TTD
                            </x-button>
                        </div>
                    @endif
                </x-card>
            </div>

            <!-- Tab Content: Disposisi -->
            <div x-show="activeTab === 'disposisi'">
                <x-card title="Catatan Disposisi" subtitle="Pelacakan instruksi penerusan internal.">
                    @if($korin->korinDisposisis->isEmpty())
                        <div class="py-8 text-center text-gray-400 dark:text-gray-500 text-sm">
                            Belum ada instruksi pendelegasian yang dicatat untuk memo ini.
                        </div>
                    @else
                        <x-table>
                            <x-slot:thead>
                                <tr>
                                    <th class="px-6 py-3 font-medium">Tanggal Diteruskan</th>
                                    <th class="px-6 py-3 font-medium">Dari Pengguna</th>
                                    <th class="px-6 py-3 font-medium">Didelegasikan Kepada</th>
                                    <th class="px-6 py-3 font-medium">Urgensi</th>
                                    <th class="px-6 py-3 font-medium">Catatan</th>
                                </tr>
                            </x-slot:thead>
                            @foreach($korin->korinDisposisis as $disp)
                                <tr>
                                    <td class="px-6 py-4 text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($disp->tanggal_disposisi)->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-white">
                                        {{ $disp->dariUser?->name }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                        {{ $disp->keUser?->name }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <x-badge color="{{ $disp->status == 'Segera' ? 'red' : ($disp->status == 'Penting' ? 'yellow' : 'blue') }}">
                                            {{ $disp->status }}
                                        </x-badge>
                                    </td>
                                    <td class="px-6 py-4 text-gray-650 dark:text-gray-300 italic text-xs">
                                        "{{ $disp->catatan ?? 'Tidak ada catatan' }}"
                                    </td>
                                </tr>
                            @endforeach
                        </x-table>
                    @endif
                </x-card>
            </div>

            <!-- Tab Content: Timeline/Logs -->
            <div x-show="activeTab === 'timeline'">
                <x-card title="Audit Trail Korespondensi">
                    <div class="flow-root">
                        <ul role="list" class="-mb-8">
                            @foreach($korin->korinHistories as $log)
                                <li>
                                    <div class="relative pb-8">
                                        @if(!$loop->last)
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-800" aria-hidden="true"></span>
                                        @endif
                                        <div class="relative flex space-x-3">
                                            <div>
                                                <span class="h-8 w-8 rounded-full bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-400 flex items-center justify-center ring-8 ring-white dark:ring-gray-900">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                                </span>
                                            </div>
                                            <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                                <div>
                                                    <p class="text-sm text-gray-700 dark:text-gray-300">
                                                        <span class="font-semibold text-gray-850 dark:text-white">{{ $log->user?->name ?? 'Sistem' }}</span>
                                                        melakukan tindakan: <span class="font-semibold text-brand-600 dark:text-brand-400">{{ $log->action }}</span>
                                                    </p>
                                                    @if($log->notes)
                                                        <p class="text-xs text-gray-400 mt-1 italic">"{{ $log->notes }}"</p>
                                                    @endif
                                                </div>
                                                <div class="text-right text-xs whitespace-nowrap text-gray-400">
                                                    {{ \Carbon\Carbon::parse($log->created_at)->format('d M, H:i') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </x-card>
            </div>
        </div>

        <!-- Sidebar Actions (1 col) -->
        <div class="space-y-6">
            <!-- Current Status -->
            <x-card title="Status Korespondensi">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Status:</span>
                    @if($korin->status == 'Baru')
                        <x-badge color="blue">Baru</x-badge>
                    @elseif($korin->status == 'Pending')
                        <x-badge color="yellow">Menunggu Persetujuan</x-badge>
                    @elseif($korin->status == 'Selesai')
                        <x-badge color="green">Selesai (Ditandatangani)</x-badge>
                    @else
                        <x-badge color="red">Ditolak</x-badge>
                    @endif
                </div>

                <div class="text-xs text-gray-400 border-t border-gray-100 dark:border-gray-800 pt-3">
                    <div class="flex justify-between py-1">
                        <span>Dibuat Oleh:</span>
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $korin->pembuat?->name }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span>Dibuat Pada:</span>
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ \Carbon\Carbon::parse($korin->created_at)->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </x-card>

            <!-- Board / Admin Approval Panel -->
            @php
                $ketuaId = \App\Models\SystemSetting::where('key', 'ketua_pengurus_id')->value('value');
                $bendaharaId = \App\Models\SystemSetting::where('key', 'bendahara_pengurus_id')->value('value');
                $sekretarisId = \App\Models\SystemSetting::where('key', 'sekretaris_pengurus_id')->value('value');
                $isPengurusConfigured = in_array(Auth::id(), [$ketuaId, $bendaharaId, $sekretarisId]);
                $isAuthorizedBoard = $isPengurusConfigured || Auth::user()->hasAnyRole(['Super Admin', 'Admin']);
            @endphp

            @if($hasTujuanPengurus && $isAuthorizedBoard && $korin->status !== 'Baru')
                <x-card title="Tindakan Pengurus / Persetujuan" subtitle="Tentukan persetujuan Anda atau perbarui catatan keputusan yang telah dibuat sebelumnya.">
                    <form action="{{ route('korins.approve', $korin->id) }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="notes" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Catatan Persetujuan / Penolakan
                            </label>
                            <textarea 
                                name="notes" 
                                id="notes" 
                                rows="3" 
                                placeholder="Masukkan alasan persetujuan/penolakan..."
                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-850 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                            >{{ $korin->korinDisposisis->where('dari_user_id', Auth::id())->first()?->catatan ?? '' }}</textarea>
                        </div>

                        <div class="flex gap-2">
                            <x-button type="submit" name="action" value="approve" variant="success" class="flex-1 justify-center">
                                Setujui & Tanda Tangani
                            </x-button>
                            <x-button type="submit" name="action" value="reject" variant="danger" class="flex-1 justify-center">
                                Tolak
                            </x-button>
                        </div>
                    </form>
                </x-card>
            @endif

            <!-- Disposisi delegation Form -->
            <x-card title="Teruskan / Delegasikan Memo" subtitle="Disposisi memo ke bawahan/staf.">
                <form action="{{ route('korins.disposisi', $korin->id) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <x-select 
                        name="ke_user_id" 
                        label="Teruskan ke Staf" 
                        required="true"
                    >
                        <option value="">Pilih Staf</option>
                        @foreach($users as $user)
                            @if($user->id !== Auth::id())
                                <option value="{{ $user->id }}" {{ old('ke_user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->roles->first()?->name ?? 'Staf' }})
                                </option>
                            @endif
                        @endforeach
                    </x-select>

                    <x-select 
                        name="status" 
                        label="Tingkat Urgensi" 
                        required="true"
                    >
                        <option value="Biasa" {{ old('status') == 'Biasa' ? 'selected' : '' }}>Biasa</option>
                        <option value="Penting" {{ old('status') == 'Penting' ? 'selected' : '' }}>Penting</option>
                        <option value="Segera" {{ old('status') == 'Segera' ? 'selected' : '' }}>Segera</option>
                    </x-select>

                    <div class="mb-4">
                        <label for="catatan" class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Catatan Instruksi
                        </label>
                        <textarea 
                            name="catatan" 
                            id="catatan" 
                            rows="3" 
                            placeholder="Contoh: Mohon tindaklanjuti dan siapkan laporannya."
                            class="w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-gray-855 dark:text-gray-200 outline-hidden dark:bg-white/[0.03] focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                        ></textarea>
                    </div>

                    <x-button type="submit" variant="primary" class="w-full justify-center">
                        Teruskan / Delegasikan
                    </x-button>
                </form>
            </x-card>
        </div>
    </div>
@endsection
