@extends('layouts.app')

@section('title', 'Data Harga Bawang Merah')
@section('page-title', 'Data Harga Bawang Merah')
@section('page-description', 'Monitoring dan analisis data harga bawang merah secara real-time')

@section('content')
<div class="space-y-6 sm:space-y-8 animate-fadeIn">
    <!-- Enhanced Header Section dengan Gradient -->
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900 rounded-2xl border border-gray-200/50 dark:border-gray-700/50 shadow-sm">
        <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
        <div class="relative p-4 sm:p-6 lg:p-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <!-- Enhanced Title Section -->
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                        </svg>
                        </div>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="inline-flex items-center px-2.5 py-1 bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-medium rounded-full mb-2">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span>Dataset Management</span>
                        </div>
                        <h1 class="text-xl tablet:text-2xl laptop:text-2xl font-bold text-gray-900 dark:text-white">
                            Data Harga Bawang Merah
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">
                            Kelola dan monitor data harga secara real-time dengan analisis mendalam
                        </p>
                    </div>
                </div>
                
                <!-- Enhanced Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('admin.datasets.create') }}" 
                       class="group relative overflow-hidden inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-medium rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transform hover:-translate-y-0.5 transition-all duration-200">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-700 to-blue-800 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <svg class="w-4 h-4 mr-2 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        <span class="relative z-10">Tambah Data</span>
                    </a>
                    <a href="{{ route('admin.datasets.importForm') }}" 
                       class="group relative overflow-hidden inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white text-sm font-medium rounded-xl shadow-md shadow-emerald-500/20 hover:shadow-lg hover:shadow-emerald-500/30 transform hover:-translate-y-0.5 transition-all duration-200">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-700 to-emerald-800 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <svg class="w-4 h-4 mr-2 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                        </svg>
                        <span class="relative z-10">Import Data</span>
                    </a>
                    @if($datasets->total() > 0)
                    <button onclick="confirmDeleteAll()" 
                            class="group relative overflow-hidden inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white text-sm font-medium rounded-xl shadow-md shadow-red-500/20 hover:shadow-lg hover:shadow-red-500/30 transform hover:-translate-y-0.5 transition-all duration-200">
                        <div class="absolute inset-0 bg-gradient-to-r from-red-700 to-red-800 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <svg class="w-4 h-4 mr-2 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        <span class="relative z-10">Hapus Semua</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Data Table -->
    <div class="relative overflow-hidden bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/50 dark:border-gray-700/50 shadow-sm">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-white dark:from-gray-800 dark:to-gray-900"></div>
        @if($datasets->count() > 0)
        
        <!-- Enhanced Table Header -->
        <div class="relative bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 px-4 py-4 sm:px-6 sm:py-5 lg:px-8 border-b border-gray-200/50 dark:border-gray-600/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center px-2.5 py-1 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 text-xs font-medium rounded-full mb-2">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Data Table</span>
                    </div>
                    <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 dark:text-white">Data Harga Terkini</h2>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 mt-1">Monitoring harga bawang merah real-time</p>
                </div>
                
                <!-- Items Per Page Selector -->
                <form method="GET" action="{{ route('admin.datasets.index') }}" class="flex items-center gap-2 sm:gap-3">
                    <label for="per_page" class="text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">
                        Tampilkan:
                    </label>
                    <select name="per_page" id="per_page" onchange="this.form.submit()" 
                            class="px-3 py-1.5 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-xs sm:text-sm bg-white shadow-sm transition-all">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per halaman</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per halaman</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Enhanced Table Content -->
        <div class="relative overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50/50 dark:bg-gray-700/50">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            No
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Harga
                        </th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200/50 dark:divide-gray-700/50">
                    @foreach($datasets as $index => $dataset)
                    <tr class="group hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-all duration-200">
                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg sm:rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-all">
                                <span class="text-xs sm:text-sm font-bold text-white">
                                    {{ ($datasets->currentPage() - 1) * $datasets->perPage() + $index + 1 }}
                                </span>
                            </div>
                        </td>
                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2 sm:gap-3">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg sm:rounded-xl flex items-center justify-center group-hover:shadow-md transition-all">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xs sm:text-sm font-semibold text-gray-900 dark:text-gray-100">
                                        {{ \Carbon\Carbon::parse($dataset->tanggal)->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ \Carbon\Carbon::parse($dataset->tanggal)->format('l') }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2 sm:gap-3">
                                <div class="flex flex-col">
                                    <span class="text-sm sm:text-lg font-bold text-gray-900 dark:text-gray-100">
                                        Rp {{ number_format($dataset->harga, 0, ',', '.') }}
                                        <span class="text-xs text-gray-500 dark:text-gray-400">kg</span>
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.datasets.edit', $dataset->id) }}" 
                                   class="group relative overflow-hidden inline-flex items-center px-2 sm:px-3 py-1.5 sm:py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-xs font-medium rounded-lg shadow-sm hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200">
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-blue-700 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    <svg class="w-3 h-3 mr-1 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    <span class="relative z-10">Edit</span>
                                </a>
                                <button onclick="confirmDelete({{ $dataset->id }})" 
                                        class="group relative overflow-hidden inline-flex items-center px-2 sm:px-3 py-1.5 sm:py-2 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white text-xs font-medium rounded-lg shadow-sm hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200">
                                    <div class="absolute inset-0 bg-gradient-to-r from-red-600 to-red-700 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    <svg class="w-3 h-3 mr-1 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span class="relative z-10">Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Enhanced Pagination -->
        @if($datasets->hasPages())
        <div class="relative bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 px-4 py-4 sm:px-6 sm:py-5 lg:px-8 border-t border-gray-200/50 dark:border-gray-600/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                    Menampilkan <span class="font-semibold text-gray-900 dark:text-white">{{ $datasets->firstItem() }}</span> 
                    sampai <span class="font-semibold text-gray-900 dark:text-white">{{ $datasets->lastItem() }}</span> 
                    dari <span class="font-semibold text-gray-900 dark:text-white">{{ number_format($datasets->total()) }}</span> data
                </div>
                
                <div class="flex items-center justify-center">
                    <nav class="relative z-0 inline-flex rounded-xl shadow-sm -space-x-px" aria-label="Pagination">
                        {{-- First Page (<<) --}}
                        @if ($datasets->currentPage() > 3)
                            <a href="{{ $datasets->url(1) }}" class="relative inline-flex items-center px-2 sm:px-3 py-1.5 sm:py-2 rounded-l-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200">
                                <span class="sr-only">First</span>
                                <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                                </svg>
                            </a>
                        @endif

                        {{-- Previous Page (<) --}}
                        @if ($datasets->onFirstPage())
                            <span class="relative inline-flex items-center px-2 sm:px-3 py-1.5 sm:py-2 {{ $datasets->currentPage() <= 3 ? 'rounded-l-xl' : '' }} border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-xs sm:text-sm font-medium text-gray-300 dark:text-gray-600 cursor-not-allowed">
                                <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </span>
                        @else
                            <a href="{{ $datasets->previousPageUrl() }}" class="relative inline-flex items-center px-2 sm:px-3 py-1.5 sm:py-2 {{ $datasets->currentPage() <= 3 ? 'rounded-l-xl' : '' }} border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200">
                                <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                        @endif

                        {{-- Pagination Elements --}}
                        @php
                            $currentPage = $datasets->currentPage();
                            $lastPage = $datasets->lastPage();
                            $window = 2;
                            $startPage = max(1, $currentPage - $window);
                            $endPage = min($lastPage, $currentPage + $window);
                            
                            for ($i = $startPage; $i <= $endPage; $i++) {
                                if ($i == $currentPage) {
                                    echo '<span aria-current="page" class="relative inline-flex items-center px-3 sm:px-4 py-1.5 sm:py-2 border border-blue-500 bg-gradient-to-r from-blue-500 to-blue-600 text-xs sm:text-sm font-semibold text-white shadow-md shadow-blue-500/20">' . $i . '</span>';
                                } else {
                                    echo '<a href="' . $datasets->url($i) . '" class="relative inline-flex items-center px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200">' . $i . '</a>';
                                }
                            }
                        @endphp

                        {{-- Next Page (>) --}}
                        @if ($datasets->hasMorePages())
                            <a href="{{ $datasets->nextPageUrl() }}" class="relative inline-flex items-center px-2 sm:px-3 py-1.5 sm:py-2 {{ $datasets->currentPage() >= $datasets->lastPage() - 2 ? 'rounded-r-xl' : '' }} border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200">
                                <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @else
                            <span class="relative inline-flex items-center px-2 sm:px-3 py-1.5 sm:py-2 {{ $datasets->currentPage() >= $datasets->lastPage() - 2 ? 'rounded-r-xl' : '' }} border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-xs sm:text-sm font-medium text-gray-300 dark:text-gray-600 cursor-not-allowed">
                                <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        @endif

                        {{-- Last Page (>>) --}}
                        @if ($datasets->currentPage() < $datasets->lastPage() - 2)
                            <a href="{{ $datasets->url($datasets->lastPage()) }}" class="relative inline-flex items-center px-2 sm:px-3 py-1.5 sm:py-2 rounded-r-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200">
                                <span class="sr-only">Last</span>
                                <svg class="h-3 w-3 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endif
                    </nav>
                </div>
            </div>
        </div>
        @endif

        @else
        <!-- Enhanced Empty State -->
        <div class="relative text-center py-12 sm:py-16 lg:py-20">
            <div class="w-20 h-20 sm:w-24 sm:h-24 lg:w-32 lg:h-32 mx-auto bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 rounded-3xl flex items-center justify-center mb-6 shadow-inner">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 lg:w-16 lg:h-16 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 dark:text-gray-100 mb-3">
                Belum Ada Data Harga
            </h3>
            <p class="text-sm sm:text-base text-gray-600 dark:text-gray-400 mb-6 sm:mb-8 max-w-md mx-auto leading-relaxed">
                Mulai dengan menambahkan data harga bawang merah pertama Anda untuk memulai analisis dan prediksi yang akurat.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('admin.datasets.create') }}" 
                   class="group relative overflow-hidden inline-flex items-center px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-medium rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transform hover:-translate-y-0.5 transition-all duration-200">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-700 to-blue-800 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <span class="relative z-10">Tambah Data Pertama</span>
                </a>
                <a href="{{ route('admin.datasets.importForm') }}" 
                   class="inline-flex items-center px-4 sm:px-6 py-2.5 sm:py-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 shadow-sm hover:shadow-md transform hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                    </svg>
                    Import dari File
                </a>
            </div>
        </div>
        @endif
    </div>

    <!-- Hidden Forms -->
    @foreach($datasets as $dataset)
    <form id="delete-form-{{ $dataset->id }}" action="{{ route('admin.datasets.destroy', $dataset->id) }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
    @endforeach
</div>

<!-- Enhanced Modal -->
<div id="alertModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border-0 w-full max-w-sm sm:max-w-md shadow-2xl rounded-2xl bg-white dark:bg-gray-800">
        <div class="mt-3 text-center">
            <div id="alertIcon" class="mx-auto flex items-center justify-center h-14 w-14 sm:h-16 sm:w-16 rounded-2xl mb-6">
                <!-- Icon will be inserted here -->
            </div>
            <h3 id="alertTitle" class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white mb-3"></h3>
            <div class="mt-2 px-4 sm:px-7 py-3">
                <p id="alertMessage" class="text-xs sm:text-sm text-gray-600 dark:text-gray-400 leading-relaxed"></p>
            </div>
            <div class="items-center px-4 py-4 sm:py-6 flex gap-3 justify-center">
                <button id="alertConfirm" class="px-4 sm:px-6 py-2 sm:py-3 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white text-sm font-medium rounded-xl shadow-md shadow-red-500/20 hover:shadow-lg hover:shadow-red-500/30 transform hover:-translate-y-0.5 transition-all duration-200">
                    Ya, Hapus
                </button>
                <button id="alertCancel" class="px-4 sm:px-6 py-2 sm:py-3 bg-gray-500 hover:bg-gray-600 text-white text-sm font-medium rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Alert Messages -->
@if(session('success'))
<div id="successAlert" class="fixed top-4 right-4 z-50 max-w-xs sm:max-w-sm animate-slideIn">
    <div class="bg-gradient-to-r from-emerald-50 to-emerald-100 border border-emerald-200 text-emerald-800 px-4 sm:px-6 py-3 sm:py-4 rounded-xl sm:rounded-2xl shadow-lg shadow-emerald-500/20">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-7 h-7 sm:w-8 sm:h-8 bg-emerald-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm sm:text-base font-bold">Berhasil!</p>
                <p class="text-xs sm:text-sm">{{ session('success') }}</p>
            </div>
            <button onclick="closeAlert('successAlert')" class="ml-4 text-emerald-600 hover:text-emerald-800">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div id="errorAlert" class="fixed top-4 right-4 z-50 max-w-xs sm:max-w-sm animate-slideIn">
    <div class="bg-gradient-to-r from-red-50 to-red-100 border border-red-200 text-red-800 px-4 sm:px-6 py-3 sm:py-4 rounded-xl sm:rounded-2xl shadow-lg shadow-red-500/20">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-7 h-7 sm:w-8 sm:h-8 bg-red-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm sm:text-base font-bold">Error!</p>
                <p class="text-xs sm:text-sm">{{ session('error') }}</p>
            </div>
            <button onclick="closeAlert('errorAlert')" class="ml-4 text-red-600 hover:text-red-800">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
</div>
@endif

@if(session('warning'))
<div id="warningAlert" class="fixed top-4 right-4 z-50 max-w-xs sm:max-w-sm animate-slideIn">
    <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 border border-yellow-200 text-yellow-800 px-4 sm:px-6 py-3 sm:py-4 rounded-xl sm:rounded-2xl shadow-lg shadow-yellow-500/20">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-7 h-7 sm:w-8 sm:h-8 bg-yellow-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm sm:text-base font-bold">Peringatan!</p>
                <p class="text-xs sm:text-sm">{{ session('warning') }}</p>
            </div>
            <button onclick="closeAlert('warningAlert')" class="ml-4 text-yellow-600 hover:text-yellow-800">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
</div>
@endif

<style>
/* Custom Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(100%); }
    to { opacity: 1; transform: translateX(0); }
}

.animate-fadeIn {
    animation: fadeIn 0.6s ease-out;
}

.animate-slideIn {
    animation: slideIn 0.4s ease-out;
}

/* Grid Pattern Background */
.bg-grid-pattern {
    background-image: 
        linear-gradient(rgba(0,0,0,0.1) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,0,0,0.1) 1px, transparent 1px);
    background-size: 20px 20px;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

::-webkit-scrollbar-track {
    background: transparent;
}

::-webkit-scrollbar-thumb {
    background: rgba(156, 163, 175, 0.3);
    border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(156, 163, 175, 0.5);
}

.dark ::-webkit-scrollbar-thumb {
    background: rgba(75, 85, 99, 0.3);
}

.dark ::-webkit-scrollbar-thumb:hover {
    background: rgba(75, 85, 99, 0.5);
}

/* Smooth transitions */
* {
    transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}
</style>

<script>
// Enhanced Alert Functions
function showAlert(title, message, type, confirmCallback) {
    const modal = document.getElementById('alertModal');
    const alertTitle = document.getElementById('alertTitle');
    const alertMessage = document.getElementById('alertMessage');
    const alertIcon = document.getElementById('alertIcon');
    const confirmBtn = document.getElementById('alertConfirm');
    const cancelBtn = document.getElementById('alertCancel');
    
    alertTitle.textContent = title;
    alertMessage.textContent = message;
    
    if (type === 'danger') {
        alertIcon.className = 'mx-auto flex items-center justify-center h-16 w-16 rounded-2xl bg-gradient-to-br from-red-100 to-red-200 mb-6';
        alertIcon.innerHTML = '<svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>';
    }
    
    modal.classList.remove('hidden');
    
    confirmBtn.onclick = function() {
        modal.classList.add('hidden');
        if (confirmCallback) confirmCallback();
    };
    
    cancelBtn.onclick = function() {
        modal.classList.add('hidden');
    };
    
    modal.onclick = function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    };
}

function confirmDelete(id) {
    showAlert(
        'Konfirmasi Hapus Data',
        'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan dan akan menghapus data secara permanen.',
        'danger',
        function() {
            document.getElementById('delete-form-' + id).submit();
        }
    );
}

function confirmDeleteAll() {
    showAlert(
        'Konfirmasi Hapus Semua Data',
        'PERINGATAN: Anda akan menghapus SEMUA data dataset! Tindakan ini akan menghapus seluruh data secara permanen dan tidak dapat dibatalkan. Pastikan Anda telah membuat backup jika diperlukan.',
        'danger',
        function() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.datasets.destroyAll") }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            document.body.appendChild(form);
            form.submit();
        }
    );
}

function closeAlert(alertId) {
    const alert = document.getElementById(alertId);
    if (alert) {
        alert.style.transform = 'translateX(100%)';
        alert.style.opacity = '0';
        setTimeout(() => {
            alert.remove();
        }, 300);
    }
}

// Auto close alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = ['successAlert', 'errorAlert', 'warningAlert'];
    alerts.forEach(alertId => {
        const alert = document.getElementById(alertId);
        if (alert) {
            setTimeout(() => {
                closeAlert(alertId);
            }, 5000);
        }
    });
});

// Add smooth scroll behavior
document.documentElement.style.scrollBehavior = 'smooth';
</script>
@endsection
