@extends('layouts.user')

@section('title', 'Beranda - Prediksi Harga Bawang Merah')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-600 via-accent-600 to-secondary-700 text-white overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,<svg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;><g fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.3&quot;><circle cx=&quot;30&quot; cy=&quot;30&quot; r=&quot;2&quot;/></g></g></svg>');"></div>
    </div>

    <!-- Floating Elements -->
    <div class="absolute top-20 left-20 w-4 h-4 bg-white/20 rounded-full animate-float"></div>
    <div class="absolute top-40 right-32 w-6 h-6 bg-white/15 rounded-full animate-float delay-300"></div>
    <div class="absolute bottom-32 left-1/4 w-3 h-3 bg-white/25 rounded-full animate-float delay-700"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium mb-8 animate-bounce-in">
                <i class="fas fa-chart-line mr-2"></i>
                Sistem Prediksi Harga
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 animate-fade-in-up leading-tight">
                <span class="block">Prediksi Harga</span>
                <span class="block bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent leading-normal">
                    Bawang Merah
                </span>
            </h1>

            <p class="text-xl sm:text-2xl text-white/90 mb-12 max-w-3xl mx-auto leading-relaxed animate-fade-in-up delay-300">
                Dapatkan prediksi harga bawang merah yang akurat menggunakan teknologi machine learning untuk membantu keputusan bisnis Anda
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-in-up delay-500">
                <a href="{{ route('user.prediksi') }}" class="btn-primary group">
                    <i class="fas fa-brain mr-2"></i>
                    Mulai Prediksi
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform duration-300"></i>
                </a>
                <a href="#data-section" class="btn-secondary">
                    <i class="fas fa-chart-bar mr-2"></i>
                    Lihat Data Historis
                </a>
            </div>
        </div>
    </div>
</section>


<!-- Statistics Section -->
@if($stats)
<section class="py-16 lg:py-20 bg-white dark:bg-gray-900">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
        Statistik Harga Terkini
      </h2>
      <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
        Ringkasan data harga bawang merah berdasarkan analisis terbaru
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
      <!-- Total Data -->
      <div
        class="p-8 text-center rounded-2xl bg-white dark:bg-gray-800 shadow-md hover:shadow-lg card card-hover animate-fade-in-up transition-colors duration-300"
      >
        <div
          class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4"
        >
          <i class="fas fa-database text-white text-2xl"></i>
        </div>
        <h3
          class="text-2xl font-bold text-gray-900 dark:text-white mb-2"
        >
          {{ number_format($stats['total_data']) }}
        </h3>
        <p class="text-gray-600 dark:text-gray-300 font-medium">Total Data</p>
      </div>

      <!-- Average Price -->
      <div
        class="p-8 text-center rounded-2xl bg-white dark:bg-gray-800 shadow-md hover:shadow-lg card card-hover animate-fade-in-up transition-colors duration-300"
      >
        <div
          class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4"
        >
          <i class="fas fa-calculator text-white text-2xl"></i>
        </div>
        <h3
          class="text-2xl font-bold text-gray-900 dark:text-white mb-2"
        >
          Rp {{ number_format($stats['average_price'], 0, ',', '.') }}
        </h3>
        <p class="text-gray-600 dark:text-gray-300 font-medium">
          Harga Rata-rata
        </p>
      </div>

      <!-- Min Price -->
      <div
        class="p-8 text-center rounded-2xl bg-white dark:bg-gray-800 shadow-md hover:shadow-lg card card-hover animate-fade-in-up transition-colors duration-300"
      >
        <div
          class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center mx-auto mb-4"
        >
          <i class="fas fa-arrow-down text-white text-2xl"></i>
        </div>
        <h3
          class="text-2xl font-bold text-gray-900 dark:text-white mb-2"
        >
          Rp {{ number_format($stats['min_price'], 0, ',', '.') }}
        </h3>
        <p class="text-gray-600 dark:text-gray-300 font-medium">Harga Terendah</p>
      </div>

      <!-- Max Price -->
      <div
        class="p-8 text-center rounded-2xl bg-white dark:bg-gray-800 shadow-md hover:shadow-lg card card-hover animate-fade-in-up transition-colors duration-300"
      >
        <div
          class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4"
        >
          <i class="fas fa-arrow-up text-white text-2xl"></i>
        </div>
        <h3
          class="text-2xl font-bold text-gray-900 dark:text-white mb-2"
        >
          Rp {{ number_format($stats['max_price'], 0, ',', '.') }}
        </h3>
        <p class="text-gray-600 dark:text-gray-300 font-medium">Harga Tertinggi</p>
      </div>
    </div>
  </div>
</section>


@endif

<!-- Chart Section -->
@if(!empty($monthlyData))
<section class="py-16 lg:py-20 bg-gray-50 dark:bg-gray-800 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Grafik Harga Bulanan
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                Visualisasi pergerakan harga bawang merah berdasarkan rata-rata bulanan
            </p>
        </div>
        
        <div class="card p-6 lg:p-8">
            <canvas id="priceChart" class="w-full" style="max-height: 400px;"></canvas>
        </div>
    </div>
</section>
@endif

<!-- Historical Data Section -->
<section id="data-section" class="py-16 lg:py-20 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Data Historis Harga
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                Riwayat lengkap data harga bawang merah yang tersimpan dalam sistem
            </p>
        </div>
        
        @if(isset($error))
            <div class="card p-8 text-center">
                <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-red-600 dark:text-red-400 mb-2">Terjadi Kesalahan</h3>
                <p class="text-gray-600 dark:text-gray-300">{{ $error }}</p>
            </div>
        @elseif($datasets->isEmpty())
            <div class="card p-8 text-center">
                <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-database text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Belum Ada Data</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6">
                    Data historis harga belum tersedia. Silakan hubungi administrator untuk menambahkan data.
                </p>
            </div>
        @else
            <!-- Data Controls -->
            <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Menampilkan {{ $datasets->firstItem() }}-{{ $datasets->lastItem() }} dari {{ $datasets->total() }} data
                    </span>
                </div>
                
                <form method="GET" class="flex items-center space-x-2">
                    <label for="per_page" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Per halaman:
                    </label>
                    <select name="per_page" id="per_page" onchange="this.form.submit()" 
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm focus:ring-primary-500 focus:border-primary-500">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </form>
            </div>
            
            <!-- Data Table -->
            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    No
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Harga (Rp)
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($datasets as $index => $dataset)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $datasets->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-alt text-primary-500 mr-2"></i>
                                        {{ \Carbon\Carbon::parse($dataset->tanggal)->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white">
                                    <div class="flex items-center">
                                        <i class="fas fa-money-bill-wave text-green-500 mr-2"></i>
                                        {{ number_format($dataset->harga, 0, ',', '.') }}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Enhanced Pagination with Ellipsis -->
            <div class="mt-8">
                @if ($datasets->hasPages())
                    <nav class="flex items-center justify-between">
                        <!-- Mobile Pagination -->
                        <div class="flex justify-between flex-1 sm:hidden">
                            @if ($datasets->onFirstPage())
                                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default leading-5 rounded-md dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400">
                                    Previous
                                </span>
                            @else
                                <a href="{{ $datasets->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 rounded-md hover:text-gray-500 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                    Previous
                                </a>
                            @endif

                            @if ($datasets->hasMorePages())
                                <a href="{{ $datasets->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 rounded-md hover:text-gray-500 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                    Next
                                </a>
                            @else
                                <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default leading-5 rounded-md dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400">
                                    Next
                                </span>
                            @endif
                        </div>

                        <!-- Desktop Pagination -->
                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-700 leading-5 dark:text-gray-300">
                                    Showing
                                    <span class="font-medium">{{ $datasets->firstItem() }}</span>
                                    to
                                    <span class="font-medium">{{ $datasets->lastItem() }}</span>
                                    of
                                    <span class="font-medium">{{ $datasets->total() }}</span>
                                    results
                                </p>
                            </div>

                            <div>
                                <span class="relative z-0 inline-flex shadow-sm rounded-md">
                                    {{-- First Page Link --}}
                                    @if ($datasets->onFirstPage())
                                        <span class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-l-md leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400">
                                            <i class="fas fa-angle-double-left"></i>
                                        </span>
                                    @else
                                        <a href="{{ $datasets->url(1) }}" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md leading-5 hover:text-gray-400 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-500 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                            <i class="fas fa-angle-double-left"></i>
                                        </a>
                                    @endif

                                    {{-- Previous Page Link --}}
                                    @if ($datasets->onFirstPage())
                                        <span class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400">
                                            <i class="fas fa-angle-left"></i>
                                        </span>
                                    @else
                                        <a href="{{ $datasets->previousPageUrl() }}" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 leading-5 hover:text-gray-400 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-500 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                    @endif

                                    {{-- Pagination Elements with Ellipsis --}}
                                    @php
                                        $start = 1;
                                        $end = $datasets->lastPage();
                                        $current = $datasets->currentPage();
                                        $showPages = 10; // Number of pages to show
                                        $halfShow = floor($showPages / 2);
                                    @endphp

                                    @if ($end <= $showPages)
                                        {{-- Show all pages if total pages is less than or equal to showPages --}}
                                        @for ($page = $start; $page <= $end; $page++)
                                            @if ($page == $current)
                                                <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-white bg-primary-600 border border-primary-600 cursor-default leading-5">
                                                    {{ $page }}
                                                </span>
                                            @else
                                                <a href="{{ $datasets->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                                    {{ $page }}
                                                </a>
                                            @endif
                                        @endfor
                                    @else
                                        {{-- Show pages with ellipsis --}}
                                        @if ($current <= $halfShow + 2)
                                            {{-- Show first pages --}}
                                            @for ($page = 1; $page <= $showPages - 2; $page++)
                                                @if ($page == $current)
                                                    <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-white bg-primary-600 border border-primary-600 cursor-default leading-5">
                                                        {{ $page }}
                                                    </span>
                                                @else
                                                    <a href="{{ $datasets->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                                        {{ $page }}
                                                    </a>
                                                @endif
                                            @endfor
                                            
                                            {{-- Ellipsis --}}
                                            <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 cursor-default leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300">
                                                ...
                                            </span>
                                            
                                            {{-- Last two pages --}}
                                            @for ($page = $end - 1; $page <= $end; $page++)
                                                <a href="{{ $datasets->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                                    {{ $page }}
                                                </a>
                                            @endfor
                                        @elseif ($current >= $end - $halfShow - 1)
                                            {{-- Show last pages --}}
                                            {{-- First two pages --}}
                                            @for ($page = 1; $page <= 2; $page++)
                                                <a href="{{ $datasets->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                                    {{ $page }}
                                                </a>
                                            @endfor
                                            
                                            {{-- Ellipsis --}}
                                            <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 cursor-default leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300">
                                                ...
                                            </span>
                                            
                                            {{-- Last pages --}}
                                            @for ($page = $end - ($showPages - 3); $page <= $end; $page++)
                                                @if ($page == $current)
                                                    <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-white bg-primary-600 border border-primary-600 cursor-default leading-5">
                                                        {{ $page }}
                                                    </span>
                                                @else
                                                    <a href="{{ $datasets->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                                        {{ $page }}
                                                    </a>
                                                @endif
                                            @endfor
                                        @else
                                            {{-- Show middle pages --}}
                                            {{-- First two pages --}}
                                            @for ($page = 1; $page <= 2; $page++)
                                                <a href="{{ $datasets->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                                    {{ $page }}
                                                </a>
                                            @endfor
                                            
                                            {{-- First Ellipsis --}}
                                            <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 cursor-default leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300">
                                                ...
                                            </span>
                                            
                                            {{-- Middle pages around current --}}
                                            @for ($page = $current - 2; $page <= $current + 2; $page++)
                                                @if ($page == $current)
                                                    <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-white bg-primary-600 border border-primary-600 cursor-default leading-5">
                                                        {{ $page }}
                                                    </span>
                                                @else
                                                    <a href="{{ $datasets->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                                        {{ $page }}
                                                    </a>
                                                @endif
                                            @endfor
                                            
                                            {{-- Second Ellipsis --}}
                                            <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 cursor-default leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300">
                                                ...
                                            </span>
                                            
                                            {{-- Last two pages --}}
                                            @for ($page = $end - 1; $page <= $end; $page++)
                                                <a href="{{ $datasets->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 hover:text-gray-500 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                                    {{ $page }}
                                                </a>
                                            @endfor
                                        @endif
                                    @endif

                                    {{-- Next Page Link --}}
                                    @if ($datasets->hasMorePages())
                                        <a href="{{ $datasets->nextPageUrl() }}" class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 leading-5 hover:text-gray-400 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-500 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                            <i class="fas fa-angle-right"></i>
                                        </a>
                                    @else
                                        <span class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400">
                                            <i class="fas fa-angle-right"></i>
                                        </span>
                                    @endif

                                    {{-- Last Page Link --}}
                                    @if ($datasets->hasMorePages())
                                        <a href="{{ $datasets->url($datasets->lastPage()) }}" class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md leading-5 hover:text-gray-400 focus:z-10 focus:outline-none focus:ring ring-primary-300 focus:border-primary-300 active:bg-gray-100 active:text-gray-500 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:text-gray-400">
                                            <i class="fas fa-angle-double-right"></i>
                                        </a>
                                    @else
                                        <span class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-r-md leading-5 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400">
                                            <i class="fas fa-angle-double-right"></i>
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </nav>
                @endif
            </div>
        @endif
    </div>
</section>

@push('scripts')
@if(!empty($monthlyData))
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('priceChart').getContext('2d');
    
    const monthlyData = @json($monthlyData);
    const labels = monthlyData.map(item => item.month_name + ' ' + item.year);
    const prices = monthlyData.map(item => item.average_price);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Harga Rata-rata (Rp)',
                data: prices,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgb(59, 130, 246)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        color: document.documentElement.classList.contains('dark') ? '#fff' : '#374151'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            return 'Harga: Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    grid: {
                        color: document.documentElement.classList.contains('dark') ? '#374151' : '#e5e7eb'
                    },
                    ticks: {
                        color: document.documentElement.classList.contains('dark') ? '#9ca3af' : '#6b7280',
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: {
                        color: document.documentElement.classList.contains('dark') ? '#374151' : '#e5e7eb'
                    },
                    ticks: {
                        color: document.documentElement.classList.contains('dark') ? '#9ca3af' : '#6b7280',
                        maxRotation: 45
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
});
</script>
@endif
@endpush
@endsection
