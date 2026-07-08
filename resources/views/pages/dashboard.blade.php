@extends('layouts.app')

@section('content')
    <x-breadcrumb title="Dashboard E-Arsip" />

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 md:gap-6 mb-6">
        <!-- Card 1: Total Archive -->
        <a href="{{ route('archives.index') }}" class="block hover:opacity-90 transition-opacity">
            <x-card class="flex flex-col justify-between h-full">
                <div class="flex items-center justify-center w-10 h-10 bg-brand-50 text-brand-500 rounded-lg dark:bg-brand-500/10 mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path></svg>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-medium uppercase">Total Arsip</span>
                    <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ $totalArchive }}</h4>
                </div>
            </x-card>
        </a>

        <!-- Card 2: Total Surat Masuk -->
        <a href="{{ route('incoming-letters.index') }}" class="block hover:opacity-90 transition-opacity">
            <x-card class="flex flex-col justify-between h-full">
                <div class="flex items-center justify-center w-10 h-10 bg-success-50 text-success-500 rounded-lg dark:bg-success-500/10 mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-medium uppercase">Surat Masuk</span>
                    <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ $totalIncoming }}</h4>
                </div>
            </x-card>
        </a>

        <!-- Card 3: Total Surat Keluar -->
        <a href="{{ route('outgoing-letters.index') }}" class="block hover:opacity-90 transition-opacity">
            <x-card class="flex flex-col justify-between h-full">
                <div class="flex items-center justify-center w-10 h-10 bg-blue-50 text-blue-500 rounded-lg dark:bg-blue-500/10 mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-medium uppercase">Surat Keluar</span>
                    <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ $totalOutgoing }}</h4>
                </div>
            </x-card>
        </a>

        <!-- Card 4: Total Korin -->
        <a href="{{ route('korins.index') }}" class="block hover:opacity-90 transition-opacity">
            <x-card class="flex flex-col justify-between h-full">
                <div class="flex items-center justify-center w-10 h-10 bg-orange-50 text-orange-500 rounded-lg dark:bg-orange-500/10 mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 font-medium uppercase">Total Korin</span>
                    <h4 class="text-xl font-bold text-gray-800 dark:text-white/90 mt-1">{{ $totalKorin }}</h4>
                </div>
            </x-card>
        </a>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6">
        <!-- Monthly Letter comparison -->
        <x-card title="Statistik Surat Bulanan">
            <div class="h-80">
                <canvas id="monthlyLetterChart"></canvas>
            </div>
        </x-card>

        <!-- Archives by Category -->
        <x-card title="Arsip per Kategori">
            <div class="h-80">
                <canvas id="categoryChart"></canvas>
            </div>
        </x-card>

        <!-- Archives by Unit -->
        <x-card title="Arsip per Unit Kerja" class="md:col-span-2">
            <div class="h-80">
                <canvas id="unitChart"></canvas>
            </div>
        </x-card>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Monthly Letter Chart
    const monthlyCtx = document.getElementById('monthlyLetterChart').getContext('2d');
    const monthlyData = @json($monthlyLetters);
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: monthlyData.map(d => d.month),
            datasets: [
                {
                    label: 'Surat Masuk',
                    data: monthlyData.map(d => d.incoming),
                    backgroundColor: '#10b981',
                    borderRadius: 4
                },
                {
                    label: 'Surat Keluar',
                    data: monthlyData.map(d => d.outgoing),
                    backgroundColor: '#3b82f6',
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // 2. Category Chart
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    const catData = @json($archiveByCategory);
    new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: catData.map(d => d.name),
            datasets: [{
                data: catData.map(d => d.count),
                backgroundColor: ['#4f46e5', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // 3. Unit Chart
    const unitCtx = document.getElementById('unitChart').getContext('2d');
    const unitData = @json($archiveByUnit);
    new Chart(unitCtx, {
        type: 'bar',
        data: {
            labels: unitData.map(d => d.name),
            datasets: [{
                label: 'Jumlah Arsip',
                data: unitData.map(d => d.count),
                backgroundColor: '#6366f1',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
@endpush
