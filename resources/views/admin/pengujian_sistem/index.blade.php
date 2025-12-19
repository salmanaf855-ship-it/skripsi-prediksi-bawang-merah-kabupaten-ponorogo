@extends('layouts.app')

@section('title', 'Pengujian Sistem (MAPE)')
@section('page-title', 'Pengujian Sistem')
@section('page-description', 'Analisis akurasi prediksi menggunakan metode MAPE')

@section('content')
<style>
/* Smooth transitions */
.smooth-transition {
    transition: all 0.2s ease-in-out;
}

/* Table row animation */
.table-row {
    transition: background-color 0.2s ease-in-out;
}

/* Button hover effects */
.btn-hover {
    transition: all 0.2s ease-in-out;
    transform: translateY(0);
}

.btn-hover:hover {
    transform: translateY(-1px);
}

/* Accuracy indicators */
.accuracy-indicator {
    display: inline-flex;
    align-items: center;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.accuracy-very-high {
    background-color: rgba(34, 197, 94, 0.1);
    color: #16a34a;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.accuracy-good {
    background-color: rgba(59, 130, 246, 0.1);
    color: #2563eb;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.accuracy-adequate {
    background-color: rgba(251, 146, 60, 0.1);
    color: #ea580c;
    border: 1px solid rgba(251, 146, 60, 0.2);
}

.accuracy-poor {
    background-color: rgba(239, 68, 68, 0.1);
    color: #dc2626;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

/* Progress bar for MAPE */
.mape-progress {
    width: 100%;
    height: 6px;
    background-color: #e5e7eb;
    border-radius: 3px;
    overflow: hidden;
}

.dark .mape-progress {
    background-color: #374151;
}

.mape-bar {
    height: 100%;
    border-radius: 3px;
    transition: width 0.3s ease-in-out;
}

.mape-bar.very-high {
    background-color: #16a34a;
}

.mape-bar.good {
    background-color: #2563eb;
}

.mape-bar.adequate {
    background-color: #ea580c;
}

.mape-bar.poor {
    background-color: #dc2626;
}
</style>

<div class="space-y-6 tablet:space-y-8">
    
    <!-- Header Section -->
    <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl p-4 tablet:p-6 laptop:p-6 border border-gray-200 dark:border-gray-700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 tablet:w-16 tablet:h-16 laptop:w-16 laptop:h-16 gradient-primary rounded-lg tablet:rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 tablet:w-8 tablet:h-8 laptop:w-8 laptop:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                </div>
                <div>
                    <h1 class="text-xl tablet:text-2xl laptop:text-2xl font-bold text-gray-900 dark:text-white">
                        Pengujian Sistem (MAPE)
                    </h1>
                    <p class="text-sm tablet:text-base laptop:text-base text-gray-600 dark:text-gray-400 mt-1">
                        Analisis akurasi prediksi menggunakan metode Mean Absolute Percentage Error
                    </p>
                </div>
            </div>
            
            <!-- Action Button -->
            <div>
                <a href="{{ route('admin.dashboard') }}" 
                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-colors border border-gray-200 dark:border-gray-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    @if ($data->isEmpty())
    <!-- Empty State -->
    <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                Belum Ada Data Pengujian
            </h3>
            <p class="text-gray-600 dark:text-gray-400 mb-6 max-w-md mx-auto">
                Belum ada data prediksi dengan harga aktual yang tersedia untuk dianalisis.
            </p>
            
            <!-- Requirements -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6 max-w-2xl mx-auto text-left">
                <h4 class="text-blue-700 dark:text-blue-400 font-semibold mb-3 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Persyaratan untuk Pengujian:
                </h4>
                <ol class="text-gray-700 dark:text-gray-300 space-y-2 list-decimal list-inside">
                    <li>Anda sudah membuat prediksi untuk bulan-bulan sebelumnya</li>
                    <li>Data aktual sudah tersedia di dataset</li>
                    <li>Bulan yang diprediksi sudah lewat (untuk membandingkan dengan aktual)</li>
                </ol>
            </div>
        </div>
    </div>
    @else
    
    <!-- Summary Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <!-- Total Tests -->
        <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl p-4 tablet:p-6 border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
            <div class="flex items-center">
                <div class="w-10 h-10 tablet:w-12 tablet:h-12 bg-blue-600 rounded-lg tablet:rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 tablet:w-6 tablet:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Pengujian</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $data->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Average MAPE -->
        <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl p-4 tablet:p-6 border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
            <div class="flex items-center">
                <div class="w-10 h-10 tablet:w-12 tablet:h-12 bg-purple-600 rounded-lg tablet:rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 tablet:w-6 tablet:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Rata-rata MAPE</p>
                    <p class="text-xl font-bold text-purple-600 dark:text-purple-400">{{ number_format($data->avg('error_mape'), 2) }}%</p>
                </div>
            </div>
        </div>

        <!-- Best Accuracy -->
        <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl p-4 tablet:p-6 border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
            <div class="flex items-center">
                <div class="w-10 h-10 tablet:w-12 tablet:h-12 bg-green-600 rounded-lg tablet:rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 tablet:w-6 tablet:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">MAPE Terbaik</p>
                    <p class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($data->min('error_mape'), 2) }}%</p>
                </div>
            </div>
        </div>

        <!-- Worst Accuracy -->
        <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl p-4 tablet:p-6 border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
            <div class="flex items-center">
                <div class="w-10 h-10 tablet:w-12 tablet:h-12 bg-red-600 rounded-lg tablet:rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 tablet:w-6 tablet:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">MAPE Terburuk</p>
                    <p class="text-xl font-bold text-red-600 dark:text-red-400">{{ number_format($data->max('error_mape'), 2) }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <!-- Table Header -->
        <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                Perbandingan Prediksi vs Aktual
            </h2>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            No
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Periode
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Prediksi (Rp)
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Aktual (Rp)
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Selisih (Rp)
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            MAPE (%)
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Akurasi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($data as $i => $item)
                        @php
                            $selisih = $item->harga_aktual - $item->hasil_prediksi;
                            $mapeClass = '';
                            $accuracyText = '';
                            $mapeBarClass = '';
                            
                            // Updated 4-tier accuracy classification
                            if ($item->error_mape < 10) {
                                $mapeClass = 'accuracy-very-high';
                                $accuracyText = 'Sangat Akurat';
                                $mapeBarClass = 'very-high';
                            } elseif ($item->error_mape >= 10 && $item->error_mape < 20) {
                                $mapeClass = 'accuracy-good';
                                $accuracyText = 'Baik';
                                $mapeBarClass = 'good';
                            } elseif ($item->error_mape >= 20 && $item->error_mape <= 50) {
                                $mapeClass = 'accuracy-adequate';
                                $accuracyText = 'Cukup';
                                $mapeBarClass = 'adequate';
                            } else {
                                $mapeClass = 'accuracy-poor';
                                $accuracyText = 'Kurang Akurat';
                                $mapeBarClass = 'poor';
                            }
                            
                            $mapeWidth = min(100, $item->error_mape * 1.5); // Adjusted scale for visual representation
                        @endphp
                        <tr class="table-row hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">
                                        {{ $i + 1 }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ DateTime::createFromFormat('!m', $item->bulan)->format('F') }} {{ $item->tahun }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ DateTime::createFromFormat('!m', $item->bulan)->format('M') }} '{{ substr($item->tahun, -2) }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ number_format(round($item->hasil_prediksi), 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ number_format(round($item->harga_aktual), 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="text-sm font-medium {{ $selisih >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $selisih >= 0 ? '+' : '' }}{{ number_format(round($selisih), 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-col items-center space-y-1">
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ number_format($item->error_mape, 2) }}%
                                    </span>
                                    <div class="mape-progress w-16">
                                        <div class="mape-bar {{ $mapeBarClass }}" style="width: {{ $mapeWidth }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="accuracy-indicator {{ $mapeClass }}">
                                    {{ $accuracyText }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Accuracy Legend -->
    <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl p-6 border border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Keterangan Tingkat Akurasi</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="flex items-center space-x-3">
                <div class="w-4 h-4 bg-green-500 rounded"></div>
                <div>
                    <p class="text-sm font-medium text-green-600 dark:text-green-400">MAPE < 10%</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Hasil peramalan sangat akurat</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="w-4 h-4 bg-blue-500 rounded"></div>
                <div>
                    <p class="text-sm font-medium text-blue-600 dark:text-blue-400">MAPE 10-20%</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Hasil peramalan baik</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="w-4 h-4 bg-orange-500 rounded"></div>
                <div>
                    <p class="text-sm font-medium text-orange-600 dark:text-orange-400">MAPE 20-50%</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Hasil peramalan cukup</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <div class="w-4 h-4 bg-red-500 rounded"></div>
                <div>
                    <p class="text-sm font-medium text-red-600 dark:text-red-400">MAPE > 50%</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Hasil peramalan kurang akurat</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Overall Assessment -->
    <div class="bg-white dark:bg-gray-800 rounded-lg tablet:rounded-xl p-6 border border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Penilaian Keseluruhan Sistem</h3>
        @php
            $avgMape = $data->avg('error_mape');
            $overallClass = '';
            $overallBgClass = '';
            $overallText = '';
            $overallIcon = '';
            
            // Updated overall assessment with 4-tier system
            if ($avgMape < 10) {
                $overallClass = 'text-green-600 dark:text-green-400';
                $overallBgClass = 'bg-green-100 dark:bg-green-900/20';
                $overallText = 'Sistem prediksi memiliki hasil peramalan yang sangat akurat';
                $overallIcon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
            } elseif ($avgMape >= 10 && $avgMape < 20) {
                $overallClass = 'text-blue-600 dark:text-blue-400';
                $overallBgClass = 'bg-blue-100 dark:bg-blue-900/20';
                $overallText = 'Sistem prediksi memiliki hasil peramalan yang baik';
                $overallIcon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
            } elseif ($avgMape >= 20 && $avgMape <= 50) {
                $overallClass = 'text-orange-600 dark:text-orange-400';
                $overallBgClass = 'bg-orange-100 dark:bg-orange-900/20';
                $overallText = 'Sistem prediksi memiliki hasil peramalan yang cukup';
                $overallIcon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>';
            } else {
                $overallClass = 'text-red-600 dark:text-red-400';
                $overallBgClass = 'bg-red-100 dark:bg-red-900/20';
                $overallText = 'Sistem prediksi memiliki hasil peramalan yang kurang akurat dan perlu perbaikan';
                $overallIcon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>';
            }
        @endphp
        
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 {{ $overallBgClass }} rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 {{ $overallClass }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $overallIcon !!}
                </svg>
            </div>
            <div>
                <p class="text-lg font-semibold {{ $overallClass }}">
                    Rata-rata MAPE: {{ number_format($avgMape, 2) }}%
                </p>
                <p class="text-gray-600 dark:text-gray-400">
                    {{ $overallText }}
                </p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
