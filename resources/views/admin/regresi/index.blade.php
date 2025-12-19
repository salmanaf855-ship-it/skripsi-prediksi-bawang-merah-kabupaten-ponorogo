@extends('layouts.app')

@section('title', 'Proses Regresi Linear')
@section('page-title', 'Perhitungan Regresi Linear')
@section('page-description', 'Analisis regresi linear sederhana untuk prediksi harga')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-900 dark:to-gray-800">
    <div class="max-w-7xl mx-auto px-4 tablet:px-6 desktop:px-8 py-6 space-y-8 animate-fadeIn">
        
        <!-- Enhanced Header Section -->
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900 rounded-2xl border border-gray-200/50 dark:border-gray-700/50 shadow-sm">
            <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
            <div class="relative p-6 tablet:p-8">
                <div class="flex flex-col desktop:flex-row desktop:items-center desktop:justify-between space-y-4 desktop:space-y-0">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="inline-flex items-center px-3 py-1 bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-medium rounded-full mb-2">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <span>Analisis Statistik</span>
                            </div>
                            <h1 class="text-2xl tablet:text-3xl font-bold text-gray-900 dark:text-white">
                                Proses Perhitungan Regresi Linear Sederhana
                            </h1>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">
                                Analisis matematis untuk prediksi harga menggunakan metode regresi linear
                            </p>
                        </div>
                    </div>
                    
                    <div>
                        <a href="{{ route('admin.dashboard') }}" 
                           class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-sm font-medium rounded-xl shadow-sm hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if (isset($error))
        <!-- Enhanced Error State -->
        <div class="relative overflow-hidden bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 border border-red-200 dark:border-red-800 rounded-2xl shadow-sm">
            <div class="absolute inset-0 bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/10 dark:to-red-800/10"></div>
            <div class="relative p-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-red-800 dark:text-red-200">Error dalam Proses Regresi</h3>
                        <p class="mt-2 text-red-700 dark:text-red-300">{{ $error }}</p>
                    </div>
                </div>
            </div>
        </div>
        @else

        <!-- Step 1: Dataset Awal -->
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/25">
                    <span class="text-white font-bold text-lg">1</span>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Dataset Awal</h2>
            </div>
            
            <div class="relative overflow-hidden bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/50 dark:border-gray-700/50 shadow-sm">
                <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900"></div>
                
                <!-- Table Header with Per Page Selector -->
                <div class="relative bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-4">
                    <div class="flex flex-col tablet:flex-row tablet:items-center tablet:justify-between space-y-3 tablet:space-y-0">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Data Mentah
                        </h3>
                        <form method="GET" action="{{ route('admin.regresi.index') }}" class="flex items-center space-x-3">
                            <label for="per_page_datasets" class="text-sm font-medium text-white">Tampilkan:</label>
                            <select name="per_page_datasets" id="per_page_datasets" onchange="this.form.submit()" 
                                    class="px-3 py-2 border border-emerald-300 rounded-lg focus:ring-2 focus:ring-white focus:border-white bg-white/20 backdrop-blur text-white text-sm transition-all">
                                <option value="10" {{ request('per_page_datasets') == 10 ? 'selected' : '' }} class="text-gray-900">10 per halaman</option>
                                <option value="25" {{ request('per_page_datasets') == 25 ? 'selected' : '' }} class="text-gray-900">25 per halaman</option>
                                <option value="50" {{ request('per_page_datasets') == 50 ? 'selected' : '' }} class="text-gray-900">50 per halaman</option>
                                <option value="100" {{ request('per_page_datasets') == 100 ? 'selected' : '' }} class="text-gray-900">100 per halaman</option>
                            </select>
                            <!-- Preserve other pagination parameters -->
                            <input type="hidden" name="per_page_preprocessed" value="{{ request('per_page_preprocessed', 10) }}">
                            <input type="hidden" name="per_page_calculations" value="{{ request('per_page_calculations', 10) }}">
                            <input type="hidden" name="preprocessed_page" value="{{ request('preprocessed_page', 1) }}">
                            <input type="hidden" name="calculations_page" value="{{ request('calculations_page', 1) }}">
                        </form>
                    </div>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Harga (Y)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($datasets as $i => $data)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-lg flex items-center justify-center shadow-sm">
                                        <span class="text-sm font-medium text-white">{{ ($datasets->currentPage() - 1) * $datasets->perPage() + $i + 1 }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ date('d M Y', strtotime($data->tanggal)) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $data->harga }}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination for Datasets -->
                @if($datasets->hasPages())
                <div class="relative bg-gray-50 dark:bg-gray-700/50 px-6 py-4 border-t border-gray-200 dark:border-gray-600">
                    <div class="flex flex-col tablet:flex-row tablet:items-center tablet:justify-between space-y-3 tablet:space-y-0">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            Menampilkan <span class="font-medium text-gray-900 dark:text-gray-100">{{ $datasets->firstItem() }}</span> 
                            sampai <span class="font-medium text-gray-900 dark:text-gray-100">{{ $datasets->lastItem() }}</span> 
                            dari <span class="font-medium text-gray-900 dark:text-gray-100">{{ $datasets->total() }}</span> data
                        </div>
                        {{ $datasets->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Step 2: Preprocessing Data -->
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/25">
                    <span class="text-white font-bold text-lg">2</span>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Preprocessing Data</h2>
            </div>
            
            <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-900/20 dark:to-indigo-900/20 border border-purple-200 dark:border-purple-800 rounded-2xl shadow-sm">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-purple-900/10 dark:to-indigo-900/10"></div>
                <div class="relative p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-purple-700 dark:text-purple-300 text-sm">
                                Data dikelompokkan berdasarkan bulan dan dihitung rata-rata harga per bulan untuk analisis yang lebih akurat.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/50 dark:border-gray-700/50 shadow-sm">
                <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900"></div>
                
                <div class="relative bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Data Terproses
                    </h3>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Periode</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Harga Rata-rata (Y)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($preprocessed as $i => $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center shadow-sm">
                                        <span class="text-sm font-medium text-white">{{ $i + 1 }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ date('F Y', strtotime($item['yearMonth'] . '-01')) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $item['harga'] }}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Step 3: Perhitungan Komponen Regresi -->
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/25">
                    <span class="text-white font-bold text-lg">3</span>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Perhitungan Komponen Regresi</h2>
            </div>

            <div class="relative overflow-hidden bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/50 dark:border-gray-700/50 shadow-sm">
                <div class="relative bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        Komponen Perhitungan
                    </h3>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700/50">
                            <tr>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Periode</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider font-serif italic">X</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider font-serif italic">Y</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider font-serif italic">XY</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider font-serif italic">X²</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($preprocessed as $i => $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center mx-auto shadow-sm">
                                        <span class="text-sm font-medium text-white">{{ $i + 1 }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ date('M Y', strtotime($item['yearMonth'] . '-01')) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="inline-flex items-center px-3 py-1 bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-200 text-sm font-medium rounded-full">{{ $X[$i] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="inline-flex items-center px-3 py-1 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-200 text-sm font-medium rounded-full">{{ $Y[$i] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="inline-flex items-center px-3 py-1 bg-purple-100 dark:bg-purple-900/50 text-purple-800 dark:text-purple-200 text-sm font-medium rounded-full">{{ $XY[$i] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="inline-flex items-center px-3 py-1 bg-orange-100 dark:bg-orange-900/50 text-orange-800 dark:text-orange-200 text-sm font-medium rounded-full">{{ $XX[$i] }}</div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600">
                            <tr>
                                <th colspan="2" class="px-6 py-4 text-center text-gray-900 dark:text-gray-100 font-bold text-sm uppercase tracking-wider">TOTAL</th>
                                <th class="px-6 py-4 text-center font-bold">
                                    <div class="inline-flex items-center px-3 py-1 bg-blue-500 text-white text-sm font-bold rounded-full">{{ $sumX }}</div>
                                </th>
                                <th class="px-6 py-4 text-center font-bold">
                                    <div class="inline-flex items-center px-3 py-1 bg-emerald-500 text-white text-sm font-bold rounded-full">{{ $sumY }}</div>
                                </th>
                                <th class="px-6 py-4 text-center font-bold">
                                    <div class="inline-flex items-center px-3 py-1 bg-purple-500 text-white text-sm font-bold rounded-full">{{ $sumXY }}</div>
                                </th>
                                <th class="px-6 py-4 text-center font-bold">
                                    <div class="inline-flex items-center px-3 py-1 bg-orange-500 text-white text-sm font-bold rounded-full">{{ $sumXX }}</div>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Step 4: Perhitungan Koefisien Regresi -->
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/25">
                    <span class="text-white font-bold text-lg">4</span>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Perhitungan Koefisien Regresi</h2>
            </div>

            <!-- Calculation for b (slope) -->
            <div class="relative overflow-hidden bg-gradient-to-br from-indigo-50 via-white to-blue-50 dark:from-indigo-900/20 dark:via-gray-800 dark:to-blue-900/20 rounded-2xl border border-indigo-200/50 dark:border-indigo-700/50 shadow-sm">
                <div class="relative p-6 tablet:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/25">
                            <span class="text-white font-bold text-lg">b</span>
                        </div>
                        <h4 class="text-lg font-bold text-indigo-800 dark:text-indigo-200">Menghitung Koefisien Kemiringan (b):</h4>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-indigo-200 dark:border-indigo-700">
                            <p class="text-lg font-mono text-center text-gray-900 dark:text-gray-100">b = (n × ΣXY - ΣX × ΣY) / (n × ΣX² - (ΣX)²)</p>
                        </div>
                        
                        <div class="bg-indigo-50 dark:bg-indigo-900/30 rounded-xl p-4 border border-indigo-200 dark:border-indigo-700">
                            <p class="text-center text-gray-800 dark:text-gray-200">b = ({{ $n }} × {{ $sumXY }} - {{ $sumX }} × {{ $sumY }}) / ({{ $n }} × {{ $sumXX }} - {{ $sumX }}²)</p>
                        </div>
                        
                        <div class="bg-indigo-100 dark:bg-indigo-900/50 rounded-xl p-4 border border-indigo-200 dark:border-indigo-700">
                            <p class="text-center text-gray-800 dark:text-gray-200">b = {{ $numerator_b ?? ($n * $sumXY - $sumX * $sumY) }} / {{ $denominator ?? ($n * $sumXX - $sumX * $sumX) }}</p>
                        </div>
                        
                        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl p-4 shadow-lg shadow-indigo-500/25">
                            <p class="text-center text-white font-bold text-lg">b = {{ $b }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calculation for a (intercept) -->
            <div class="relative overflow-hidden bg-gradient-to-br from-teal-50 via-white to-cyan-50 dark:from-teal-900/20 dark:via-gray-800 dark:to-cyan-900/20 rounded-2xl border border-teal-200/50 dark:border-teal-700/50 shadow-sm">
                <div class="relative p-6 tablet:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg shadow-teal-500/25">
                            <span class="text-white font-bold text-lg">a</span>
                        </div>
                        <h4 class="text-lg font-bold text-teal-800 dark:text-teal-200">Menghitung Intercept (a):</h4>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 border border-teal-200 dark:border-teal-700">
                            <p class="text-lg font-mono text-center text-gray-900 dark:text-gray-100">a = (ΣY - b × ΣX) / n</p>
                        </div>
                        
                        <div class="bg-teal-50 dark:bg-teal-900/30 rounded-xl p-4 border border-teal-200 dark:border-teal-700">
                            <p class="text-center text-gray-800 dark:text-gray-200">a = ({{ $sumY }} - {{ $b }} × {{ $sumX }}) / {{ $n }}</p>
                        </div>
                        
                        <div class="bg-teal-100 dark:bg-teal-900/50 rounded-xl p-4 border border-teal-200 dark:border-teal-700">
                            <p class="text-center text-gray-800 dark:text-gray-200">a = {{ $numerator_a ?? ($sumY - $b * $sumX) }} / {{ $n }}</p>
                        </div>
                        
                        <div class="bg-gradient-to-r from-teal-500 to-teal-600 rounded-xl p-4 shadow-lg shadow-teal-500/25">
                            <p class="text-center text-white font-bold text-lg">a = {{ $a }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 5: Final Result -->
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/25">
                    <span class="text-white font-bold text-lg">5</span>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Persamaan Regresi Linear</h2>
            </div>

            <div class="relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-green-50 dark:from-emerald-900/20 dark:via-gray-800 dark:to-green-900/20 rounded-2xl border border-emerald-200/50 dark:border-emerald-700/50 shadow-lg">
                <div class="relative p-6 tablet:p-8">
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center px-4 py-2 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-sm font-medium rounded-full mb-4">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Hasil Akhir Analisis</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Persamaan Regresi Linear</h3>
                        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-2xl p-6 shadow-lg shadow-emerald-500/25">
                            <div class="text-3xl font-bold text-white font-mono text-center">
                                Y = {{ $a }} + {{ $b }}x
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 desktop:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-emerald-200 dark:border-emerald-700 shadow-sm">
                            <h4 class="flex items-center font-bold text-emerald-700 dark:text-emerald-300 mb-4">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                Keterangan Variabel:
                            </h4>
                            <ul class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                                <li class="flex items-center">
                                    <div class="w-6 h-6 bg-emerald-100 dark:bg-emerald-900/50 rounded-lg flex items-center justify-center mr-3">
                                        <span class="font-serif italic font-bold text-emerald-600 dark:text-emerald-400">Y</span>
                                    </div>
                                    <span>Harga yang diprediksi (Rupiah)</span>
                                </li>
                                <li class="flex items-center">
                                    <div class="w-6 h-6 bg-blue-100 dark:bg-blue-900/50 rounded-lg flex items-center justify-center mr-3">
                                        <span class="font-serif italic font-bold text-blue-600 dark:text-blue-400">X</span>
                                    </div>
                                    <span>Periode waktu (bulan ke-)</span>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 border border-emerald-200 dark:border-emerald-700 shadow-sm">
                            <h4 class="flex items-center font-bold text-emerald-700 dark:text-emerald-300 mb-4">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                Koefisien Regresi:
                            </h4>
                            <ul class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                                <li class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-6 h-6 bg-teal-100 dark:bg-teal-900/50 rounded-lg flex items-center justify-center mr-3">
                                            <span class="font-serif italic font-bold text-teal-600 dark:text-teal-400">a</span>
                                        </div>
                                        <span>Intercept</span>
                                    </div>
                                    <span class="font-bold text-gray-900 dark:text-gray-100">{{ $a }}</span>
                                </li>
                                <li class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-6 h-6 bg-indigo-100 dark:bg-indigo-900/50 rounded-lg flex items-center justify-center mr-3">
                                            <span class="font-serif italic font-bold text-indigo-600 dark:text-indigo-400">b</span>
                                        </div>
                                        <span>Koefisien kemiringan</span>
                                    </div>
                                    <span class="font-bold text-gray-900 dark:text-gray-100">{{ $b }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
/* Custom Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fadeIn {
    animation: fadeIn 0.6s ease-out;
}

/* Grid Pattern Background */
.bg-grid-pattern {
    background-image: 
        linear-gradient(rgba(0,0,0,0.1) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,0,0,0.1) 1px, transparent 1px);
    background-size: 20px 20px;
}

/* Responsive breakpoints */
@media (min-width: 640px) {
    .tablet\:px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
    .tablet\:p-8 { padding: 2rem; }
    .tablet\:text-3xl { font-size: 1.875rem; line-height: 2.25rem; }
    .tablet\:flex-row { flex-direction: row; }
    .tablet\:items-center { align-items: center; }
    .tablet\:justify-between { justify-content: space-between; }
    .tablet\:space-y-0 > :not([hidden]) ~ :not([hidden]) { margin-top: 0; }
}

@media (min-width: 1024px) {
    .desktop\:px-8 { padding-left: 2rem; padding-right: 2rem; }
    .desktop\:flex-row { flex-direction: row; }
    .desktop\:items-center { align-items: center; }
    .desktop\:justify-between { justify-content: space-between; }
    .desktop\:space-y-0 > :not([hidden]) ~ :not([hidden]) { margin-top: 0; }
    .desktop\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>
@endsection
