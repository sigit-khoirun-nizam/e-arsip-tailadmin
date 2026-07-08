@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Peminjaman Arsip" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- List of Loans (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Riwayat Peminjaman" subtitle="Lacak peminjaman dokumen dan status pengembalian fisik berkas.">
                <x-slot:header>
                    <form method="GET" action="{{ route('loans.index') }}" class="flex items-center gap-2">
                        <select name="status" class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1 text-xs text-gray-800 dark:text-gray-200">
                            <option value="">Semua Status</option>
                            <option value="requested" {{ request('status') == 'requested' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                        <x-button type="submit" variant="secondary" class="py-1 px-3 text-xs">
                            Filter
                        </x-button>
                        @if(request('status'))
                            <a href="{{ route('loans.index') }}" class="text-xs text-gray-500 hover:text-gray-700 dark:text-gray-400">Bersihkan</a>
                        @endif
                    </form>
                </x-slot:header>

                @if($loans->isEmpty())
                    <div class="py-12 text-center text-gray-400 dark:text-gray-500 text-sm">
                        Belum ada transaksi peminjaman arsip yang tercatat.
                    </div>
                @else
                    <x-table>
                        <x-slot:thead>
                            <tr>
                                <th class="px-6 py-3 font-medium">Arsip</th>
                                <th class="px-6 py-3 font-medium">Peminjam</th>
                                <th class="px-6 py-3 font-medium">Tanggal Pinjam</th>
                                <th class="px-6 py-3 font-medium">Tanggal Kembali</th>
                                <th class="px-6 py-3 font-medium">Status</th>
                                <th class="px-6 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </x-slot:thead>

                        @foreach($loans as $loan)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-800 dark:text-white">{{ $loan->archive?->title }}</div>
                                    <div class="text-xs text-gray-455 dark:text-gray-400 font-mono mt-0.5">{{ $loan->archive?->code }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                    {{ $loan->borrower?->name }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ $loan->return_date ? \Carbon\Carbon::parse($loan->return_date)->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($loan->status === 'requested')
                                        <x-badge color="yellow">Menunggu Persetujuan</x-badge>
                                    @elseif($loan->status === 'approved')
                                        <x-badge color="blue">Dipinjam</x-badge>
                                    @else
                                        <x-badge color="green">Dikembalikan</x-badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                         @php
                                             $canApprove = auth()->user()->hasAnyRole(['Super Admin', 'Admin']) || 
                                                 ($loan->archive && $loan->archive->unit && $loan->archive->unit->kepala_unit_id === auth()->id()) ||
                                                 (auth()->user()->hasRole('Kepala Unit') && $loan->archive && auth()->user()->unit_id === $loan->archive->unit_id);
                                         @endphp
                                         @if($canApprove)
                                             @if($loan->status === 'requested')
                                                 <form action="{{ route('loans.approve', $loan->id) }}" method="POST" class="inline-block">
                                                     @csrf
                                                     <x-button type="submit" variant="success" class="px-2.5 py-1 text-xs">
                                                         Setujui
                                                     </x-button>
                                                 </form>
                                             @elseif($loan->status === 'approved')
                                                 <form action="{{ route('loans.return', $loan->id) }}" method="POST" class="inline-block">
                                                     @csrf
                                                     <x-button type="submit" variant="primary" class="px-2.5 py-1 text-xs">
                                                         Kembalikan Berkas
                                                     </x-button>
                                                 </form>
                                             @endif
                                         @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>

                    <div class="mt-4">
                        {{ $loans->links() }}
                    </div>
                @endif
            </x-card>
        </div>

        <!-- Borrow Request Form (1 col) -->
        <div class="space-y-6">
            <x-card title="Ajukan Peminjaman" subtitle="Ajukan permohonan formal untuk meminjam dokumen fisik arsip.">
                <form action="{{ route('loans.store') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <!-- Searchable Select Arsip -->
                    <div x-data="{
                        open: false,
                        search: '',
                        selectedId: '{{ old('archive_id') }}',
                        selectedName: '{{ old('archive_id') ? \App\Models\Archive::find(old('archive_id'))?->title : 'Pilih Arsip yang Disetujui' }}',
                        options: [
                            @foreach(\App\Models\Archive::where('status', '29')->get() as $archive)
                            { id: '{{ $archive->id }}', name: '{{ addslashes($archive->title) }} ({{ addslashes($archive->code) }})' },
                            @endforeach
                        ],
                        get filteredOptions() {
                            if (!this.search) return this.options;
                            return this.options.filter(opt => opt.name.toLowerCase().includes(this.search.toLowerCase()));
                        },
                        selectOption(opt) {
                            this.selectedId = opt.id;
                            this.selectedName = opt.name;
                            this.open = false;
                            this.search = '';
                        }
                    }" class="relative mb-4">
                        <label class="block mb-1.5 text-sm font-medium text-gray-700 dark:text-gray-300">Pilih Arsip yang Ingin Dipinjam <span class="text-error-500">*</span></label>
                        <input type="hidden" name="archive_id" :value="selectedId" required>
                        
                        <button type="button" @click="open = !open" @click.outside="open = false" 
                            class="h-11 w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent px-4 py-2.5 text-sm text-left text-gray-800 dark:text-white/90 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500 flex justify-between items-center dark:bg-white/[0.03]">
                            <span x-text="selectedName" :class="selectedId ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-500'"></span>
                            <svg class="w-5 h-5 text-gray-455 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div x-show="open" x-transition 
                            class="absolute left-0 z-50 mt-1 w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto p-2 space-y-2"
                            style="display: none;">
                            <input type="text" x-model="search" placeholder="Cari arsip..." 
                                class="h-9 w-full rounded-md border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1.5 text-xs text-gray-800 dark:text-gray-200 focus:outline-hidden focus:ring-1 focus:ring-brand-500 focus:border-brand-500"
                                @click.stop>
                            <div class="space-y-1">
                                <button type="button" @click="selectOption({id: '', name: 'Pilih Arsip yang Disetujui'})" 
                                    class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-gray-100 dark:hover:bg-gray-700/50 text-gray-400 dark:text-gray-500 block">
                                    -- Kosongkan / Pilih Arsip --
                                </button>
                                <template x-for="opt in filteredOptions" :key="opt.id">
                                    <button type="button" @click="selectOption(opt)" 
                                        class="w-full text-left px-3 py-2 rounded-md text-xs hover:bg-brand-50 dark:hover:bg-brand-500/10 hover:text-brand-600 dark:hover:text-brand-400 text-gray-755 dark:text-gray-300 block"
                                        x-text="opt.name">
                                    </button>
                                </template>
                                <div x-show="filteredOptions.length === 0" class="text-xs text-gray-400 p-2 text-center">Arsip tidak ditemukan</div>
                            </div>
                        </div>
                    </div>

                    <x-input 
                        name="loan_date" 
                        label="Tanggal Mulai Pinjam" 
                        type="date" 
                        value="{{ date('Y-m-d') }}" 
                        required="true"
                    />

                    <x-button type="submit" variant="primary" class="w-full justify-center">
                        Ajukan Peminjaman
                    </x-button>
                </form>
            </x-card>
        </div>
    </div>
@endsection
