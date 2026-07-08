@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <x-breadcrumb title="Manajemen Aturan Retensi" />
        
        <div class="flex items-center gap-2">
            <x-button variant="outline" onclick="window.location='{{ route('retention.expired') }}'">
                <svg class="w-4 h-4 mr-1 text-error-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Lihat Arsip Kedaluwarsa
            </x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Rules List (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Jadwal Retensi" subtitle="Kelola aturan yang menentukan tahap siklus hidup aktif dan tindakan akhir bagi dokumen.">
                @if($rules->isEmpty())
                    <div class="py-12 text-center text-gray-400 dark:text-gray-500 text-sm">
                        Belum ada aturan retensi kategori yang dikonfigurasi.
                    </div>
                @else
                    <x-table>
                        <x-slot:thead>
                            <tr>
                                <th class="px-6 py-3 font-medium">Kategori</th>
                                <th class="px-6 py-3 font-medium">Tahun Aktif</th>
                                <th class="px-6 py-3 font-medium">Tahun Inaktif</th>
                                <th class="px-6 py-3 font-medium">Tindakan Akhir</th>
                                <th class="px-6 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </x-slot:thead>

                        @foreach($rules as $rule)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-4 font-semibold text-gray-800 dark:text-white">
                                    {{ $rule->category?->name }} ({{ $rule->category?->code }})
                                </td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                    {{ $rule->active_years }} Tahun
                                </td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                    {{ $rule->inactive_years }} Tahun
                                </td>
                                <td class="px-6 py-4">
                                    @if($rule->final_action === 'destroy')
                                        <x-badge color="red">Musnahkan / Hapus</x-badge>
                                    @elseif($rule->final_action === 'permanent')
                                        <x-badge color="green">Arsip Permanen</x-badge>
                                    @else
                                        <x-badge color="yellow">Tinjau Kembali</x-badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    {{-- To keep things simple, rules can be updated or re-submitted --}}
                                    <span class="text-xs text-gray-400">Dikelola</span>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>

                    <div class="mt-4">
                        {{ $rules->links() }}
                    </div>
                @endif
            </x-card>
        </div>

        <!-- Add Rule Form (1 col) -->
        <div class="space-y-6">
            <x-card title="Aturan Retensi Baru" subtitle="Definisikan aturan siklus hidup untuk kategori terpilih.">
                <form action="{{ route('retention.store') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <x-select 
                        name="category_id" 
                        label="Kategori Arsip" 
                        required="true"
                    >
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </x-select>

                    <x-input 
                        name="active_years" 
                        label="Durasi Status Aktif (Tahun)" 
                        type="number" 
                        placeholder="Contoh: 2" 
                        required="true"
                    />

                    <x-input 
                        name="inactive_years" 
                        label="Durasi Status Inaktif (Tahun)" 
                        type="number" 
                        placeholder="Contoh: 3" 
                        required="true"
                    />

                    <x-select 
                        name="final_action" 
                        label="Tindakan Akhir (Kedaluwarsa)" 
                        required="true"
                    >
                        <option value="destroy" {{ old('final_action') == 'destroy' ? 'selected' : '' }}>Musnahkan (Hapus Salinan Digital/Fisik)</option>
                        <option value="permanent" {{ old('final_action') == 'permanent' ? 'selected' : '' }}>Permanen (Simpan Selamanya)</option>
                        <option value="review" {{ old('final_action') == 'review' ? 'selected' : '' }}>Tinjau Kembali (Evaluasi Manual)</option>
                    </x-select>

                    <x-button type="submit" variant="primary" class="w-full justify-center">
                        Tambah Aturan
                    </x-button>
                </form>
            </x-card>
        </div>
    </div>
@endsection
