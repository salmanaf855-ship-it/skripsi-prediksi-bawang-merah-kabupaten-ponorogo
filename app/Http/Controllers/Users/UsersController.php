<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\Prediksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UsersController extends Controller
{
    /**
     * Display the main page with historical price data
     */
    public function index(Request $request)
    {
        try {
            // Get pagination parameter
            $perPage = $request->get('per_page', 15);
            
            // Get historical data with pagination
            $datasets = Dataset::orderBy('tanggal', 'desc')
                              ->paginate($perPage)
                              ->withQueryString();

            // Get preprocessed monthly data for chart
            $monthlyData = $this->getMonthlyAverageData();

            // Calculate basic statistics (without trend)
            $stats = $this->calculateBasicStatistics();

            return view('user.index', compact(
                'datasets', 
                'monthlyData', 
                'stats',
                'perPage'
            ));

        } catch (\Exception $e) {
            return view('user.index', [
                'error' => 'Terjadi kesalahan saat memuat data: ' . $e->getMessage(),
                'datasets' => collect(),
                'monthlyData' => [],
                'stats' => null
            ]);
        }
    }

    /**
     * Display the prediction page
     */
    public function prediksi()
    {
        return view('user.prediksi');
    }

    /**
     * Process prediction request (return JSON for AJAX) - Updated to match admin system exactly
     */
    public function prosesPrediksi(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000|max:2050',
        ], [
            'bulan.required' => 'Bulan harus dipilih',
            'bulan.integer' => 'Bulan harus berupa angka',
            'bulan.min' => 'Bulan minimal 1 (Januari)',
            'bulan.max' => 'Bulan maksimal 12 (Desember)',
            'tahun.required' => 'Tahun harus diisi',
            'tahun.integer' => 'Tahun harus berupa angka yang valid',
            'tahun.min' => 'Tahun minimal 2000',
            'tahun.max' => 'Tahun maksimal 2050',
        ]);

        try {
            // Get all datasets from database for calculations (same as admin PrediksiController)
            $allDatasets = Dataset::orderBy('tanggal', 'asc')->get();

            if ($allDatasets->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dataset kosong. Silakan input data terlebih dahulu.'
                ]);
            }

            // Pre-process data: group by month-year and calculate average price using exact integer arithmetic
            $grouped = $allDatasets->groupBy(function ($item) {
                return date('Y-m', strtotime($item->tanggal));
            });

            $preprocessedAll = [];

            foreach ($grouped as $yearMonth => $items) {
                $monthNumber = (int)date('m', strtotime($yearMonth . '-01'));
                $yearNumber = (int)date('Y', strtotime($yearMonth . '-01'));
                
                // Calculate exact average using integer arithmetic to match Excel
                $totalPrice = 0;
                $count = 0;
                foreach ($items as $item) {
                    $totalPrice += $item->harga;
                    $count++;
                }
                
                // Use integer division to get exact average like Excel
                $averagePrice = intval(round($totalPrice / $count, 0));

                $preprocessedAll[] = [
                    'yearMonth' => $yearMonth,
                    'year' => $yearNumber,
                    'bulan' => $monthNumber,
                    'harga' => $averagePrice, // Use exact integer value
                ];
            }

            $n = count($preprocessedAll);

            if ($n < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak cukup untuk melakukan prediksi. Minimal diperlukan 2 bulan data historis.'
                ]);
            }

            // Calculate regression components using exact integer values
            $X = range(1, $n);
            $Y = array_column($preprocessedAll, 'harga'); // Use exact integer values

            // Calculate XY and XX using exact integer arithmetic
            $XY = [];
            $XX = [];
            for ($i = 0; $i < $n; $i++) {
                $XY[$i] = $X[$i] * $Y[$i];
                $XX[$i] = $X[$i] * $X[$i];
            }

            // Calculate sums using exact integer arithmetic
            $sumX = array_sum($X);
            $sumY = array_sum($Y);
            $sumXY = array_sum($XY);
            $sumXX = array_sum($XX);

            // Calculate regression coefficients using exact integer arithmetic
            $denominator = ($n * $sumXX) - ($sumX * $sumX);
            
            if ($denominator == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghitung prediksi karena data tidak memiliki variasi yang cukup.'
                ]);
            }

            // Calculate using exact integer arithmetic like Excel
            $numerator_b = ($n * $sumXY) - ($sumX * $sumY);
            $b = intval(round($numerator_b / $denominator, 0));
            
            $numerator_a = $sumY - ($b * $sumX);
            $a = intval(round($numerator_a / $n, 0));

            // Calculate X for target month
            $tanggalAwal = Dataset::orderBy('tanggal')->first()->tanggal;
            $Xbaru = $this->hitungX($request->bulan, $request->tahun, $tanggalAwal);

            if ($Xbaru <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat memprediksi untuk periode sebelum data historis tersedia.'
                ]);
            }

            // Calculate prediction result using exact integer arithmetic
            $hasilPrediksi = intval(round($a + $b * $Xbaru, 0));

            // Ensure prediction is not negative
            $hasilPrediksi = max(0, $hasilPrediksi);

            $monthName = $this->getMonthName($request->bulan);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'bulan' => $request->bulan,
                    'tahun' => $request->tahun,
                    'month_name' => $monthName,
                    'hasil_prediksi' => $hasilPrediksi,
                    'formatted_price' => 'Rp ' . number_format($hasilPrediksi, 0, ',', ''), // Remove thousand separators
                    'period' => $monthName . ' ' . $request->tahun
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses prediksi: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get monthly average data for charts - Updated to use exact integer arithmetic
     */
    private function getMonthlyAverageData()
    {
        // Get all datasets from database for calculations
        $allDatasets = Dataset::orderBy('tanggal', 'asc')->get();

        if ($allDatasets->isEmpty()) {
            return [];
        }

        // Pre-process data: group by month-year and calculate average price
        $grouped = $allDatasets->groupBy(function ($item) {
            return date('Y-m', strtotime($item->tanggal));
        });

        $monthlyData = [];
        
        foreach ($grouped as $yearMonth => $items) {
            $monthNumber = (int)date('m', strtotime($yearMonth . '-01'));
            $yearNumber = (int)date('Y', strtotime($yearMonth . '-01'));
            
            // Calculate exact average using integer arithmetic to match Excel
            $totalPrice = 0;
            $count = 0;
            foreach ($items as $item) {
                $totalPrice += $item->harga;
                $count++;
            }
            
            // Use integer division to get exact average like Excel
            $averagePrice = intval(round($totalPrice / $count, 0));

            $monthlyData[] = [
                'period' => $yearMonth,
                'year' => $yearNumber,
                'month' => $monthNumber,
                'month_name' => $this->getMonthName($monthNumber),
                'average_price' => $averagePrice, // Use exact integer value
                'min_price' => $items->min('harga'),
                'max_price' => $items->max('harga'),
                'count' => $count
            ];
        }

        return $monthlyData;
    }

    /**
     * Calculate basic statistics (without trend)
     */
    private function calculateBasicStatistics()
    {
        $totalData = Dataset::count();
        
        if ($totalData == 0) {
            return null;
        }

        $avgPrice = Dataset::avg('harga');
        $minPrice = Dataset::min('harga');
        $maxPrice = Dataset::max('harga');
        $latestPrice = Dataset::orderBy('tanggal', 'desc')->first();

        return [
            'total_data' => $totalData,
            'average_price' => round($avgPrice, 2),
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'latest_price' => $latestPrice,
        ];
    }

    /**
     * Calculate X value for regression
     */
    private function hitungX($bulanTarget, $tahunTarget, $tanggalPertamaDataset)
    {
        $awal = new \DateTime($tanggalPertamaDataset);
        $target = new \DateTime("$tahunTarget-$bulanTarget-01");

        if ($target < $awal) {
            return 0;
        }

        $selisih = $awal->diff($target);
        return ($selisih->y * 12) + $selisih->m + 1;
    }

    /**
     * Get month name in Indonesian
     */
    private function getMonthName($monthNumber)
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return $months[$monthNumber] ?? 'Unknown';
    }
}
