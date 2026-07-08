@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Operasi Massal & Pelaporan" />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left: CSV Import Panel -->
        <div class="space-y-6">
            <x-card title="Impor Arsip via CSV/Excel" subtitle="Unggah arsip digital secara massal dari catatan lama menggunakan spreadsheet.">
                <div class="p-4 rounded-xl border border-warning-200 bg-warning-50/50 dark:border-warning-800/30 dark:bg-warning-500/5 text-xs text-warning-700 dark:text-warning-500 mb-4 leading-relaxed">
                    <span class="font-bold uppercase block mb-1">Format Impor Standar</span>
                    Untuk menghindari kesalahan impor, silakan atur file CSV Anda dengan kolom: <strong>Code, Title, Category, DocType, Unit, ShelfCode</strong>. Baris pertama harus berisi header kolom. Ukuran file maksimal: 10MB.
                </div>

                <form method="POST" action="{{ route('excel.import') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <x-file-upload 
                        name="file" 
                        label="Pilih Spreadsheet CSV atau Excel" 
                        required="true"
                    />

                    <div class="flex justify-between items-center pt-2">
                        {{-- Sample Template Download helper --}}
                        <a href="data:text/csv;charset=utf-8,Code,Title,Category,DocType,Unit,ShelfCode%0AA-001,Sample%20Contract,KEU,Invoice,IT,Cabinet%20A" download="e_arsip_import_template.csv" class="text-xs text-brand-500 hover:underline inline-flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Unduh Templat Impor
                        </a>
                        <x-button type="submit" variant="primary">
                            Unggah dan Impor
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>

        <!-- Right: Export & PDF Reports -->
        <div class="space-y-6">
            <x-card title="Ekspor & Cetak Laporan PDF" subtitle="Hasilkan kompilasi arsip digital, register surat-menyurat, dan log transaksi.">
                <div class="space-y-4">
                    <!-- CSV Excel Export -->
                    <div class="p-4 rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50/30 dark:bg-white/[0.01] flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-800 dark:text-white">Ekspor Semua Metadata Arsip</h4>
                            <p class="text-xs text-gray-450 dark:text-gray-400 mt-1">Unduh catatan indeks lengkap dalam format CSV.</p>
                        </div>
                        <x-button variant="outline" onclick="window.location='{{ route('excel.export') }}'">
                            Ekspor CSV
                        </x-button>
                    </div>

                    <!-- PDF Reports grid -->
                    <div class="border-t border-gray-100 dark:border-gray-800 pt-4">
                        <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Pelaporan PDF Terkompilasi</h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <a href="{{ route('pdf.report', 'archive') }}" target="_blank" class="p-3 rounded-xl border border-gray-200 dark:border-gray-800 hover:border-brand-500 dark:hover:border-brand-500 hover:shadow-sm bg-transparent transition-all flex items-center gap-3">
                                <div class="p-2 bg-error-50 text-error-600 rounded-lg dark:bg-error-500/10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-gray-800 dark:text-white">Pustaka Arsip</div>
                                    <span class="text-[10px] text-gray-400">Cetak katalog digital</span>
                                </div>
                            </a>

                            <a href="{{ route('pdf.report', 'incoming') }}" target="_blank" class="p-3 rounded-xl border border-gray-200 dark:border-gray-800 hover:border-brand-500 dark:hover:border-brand-500 hover:shadow-sm bg-transparent transition-all flex items-center gap-3">
                                <div class="p-2 bg-error-50 text-error-600 rounded-lg dark:bg-error-500/10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-gray-800 dark:text-white">Surat Masuk</div>
                                    <span class="text-[10px] text-gray-400">Cetak register surat masuk</span>
                                </div>
                            </a>

                            <a href="{{ route('pdf.report', 'outgoing') }}" target="_blank" class="p-3 rounded-xl border border-gray-200 dark:border-gray-800 hover:border-brand-500 dark:hover:border-brand-500 hover:shadow-sm bg-transparent transition-all flex items-center gap-3">
                                <div class="p-2 bg-error-50 text-error-600 rounded-lg dark:bg-error-500/10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-gray-800 dark:text-white">Surat Keluar</div>
                                    <span class="text-[10px] text-gray-400">Cetak register surat keluar</span>
                                </div>
                            </a>

                            <a href="{{ route('pdf.report', 'korin') }}" target="_blank" class="p-3 rounded-xl border border-gray-200 dark:border-gray-800 hover:border-brand-500 dark:hover:border-brand-500 hover:shadow-sm bg-transparent transition-all flex items-center gap-3">
                                <div class="p-2 bg-error-50 text-error-600 rounded-lg dark:bg-error-500/10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-gray-800 dark:text-white">Memo Korin</div>
                                    <span class="text-[10px] text-gray-400">Cetak memo internal</span>
                                </div>
                            </a>

                            <a href="{{ route('pdf.report', 'loan') }}" target="_blank" class="p-3 rounded-xl border border-gray-200 dark:border-gray-800 hover:border-brand-500 dark:hover:border-brand-500 hover:shadow-sm bg-transparent transition-all flex items-center gap-3 sm:col-span-2">
                                <div class="p-2 bg-error-50 text-error-600 rounded-lg dark:bg-error-500/10">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-gray-800 dark:text-white">Transaksi Peminjaman Arsip</div>
                                    <span class="text-[10px] text-gray-400">Cetak log riwayat peminjaman</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection
