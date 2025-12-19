<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use Illuminate\Http\Request;

class RegresiController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Get pagination parameters
            $perPageDatasets = $request->get('per_page_datasets', 10);
            $perPagePreprocessed = $request->get('per_page_preprocessed', 10);
            $perPageCalculations = $request->get('per_page_calculations', 10);

            // 1. Get all datasets from database for calculations
            $allDatasets = Dataset::orderBy('tanggal', 'asc')->get();

            if ($allDatasets->isEmpty()) {
                return view('admin.regresi.index', [
                    'error' => 'Dataset is empty. Please input data first.'
                ]);
            }

            // Get paginated datasets for display
            $datasets = Dataset::orderBy('tanggal', 'asc')
                ->paginate($perPageDatasets, ['*'], 'datasets_page')
                ->withQueryString();

            // 2. Pre-process data: group by month-year and calculate average price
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

            // Create paginated collection for preprocessed data
            $preprocessedCollection = collect($preprocessedAll);
            $preprocessedPaginated = new \Illuminate\Pagination\LengthAwarePaginator(
                $preprocessedCollection->forPage($request->get('preprocessed_page', 1), $perPagePreprocessed),
                $preprocessedCollection->count(),
                $perPagePreprocessed,
                $request->get('preprocessed_page', 1),
                [
                    'path' => $request->url(),
                    'pageName' => 'preprocessed_page',
                    'query' => $request->query()
                ]
            );

            // 3. Calculate regression components using exact integer values
            $n = count($preprocessedAll);

            if ($n < 2) {
                return view('admin.regresi.index', [
                    'error' => 'Insufficient data points (minimum 2 required) for regression analysis.'
                ]);
            }

            $X = range(1, $n);
            $Y = array_column($preprocessedAll, 'harga'); // Use exact integer values

            // Calculate XY and XX using exact integer arithmetic
            $XY = [];
            $XX = [];
            for ($i = 0; $i < $n; $i++) {
                $XY[$i] = $X[$i] * $Y[$i];
                $XX[$i] = $X[$i] * $X[$i];
            }

            // Create calculation data for pagination
            $calculationData = [];
            for ($i = 0; $i < $n; $i++) {
                $calculationData[] = [
                    'index' => $i,
                    'yearMonth' => $preprocessedAll[$i]['yearMonth'],
                    'X' => $X[$i],
                    'Y' => $Y[$i],
                    'XY' => $XY[$i],
                    'XX' => $XX[$i]
                ];
            }

            // Create paginated collection for calculations
            $calculationCollection = collect($calculationData);
            $calculationsPaginated = new \Illuminate\Pagination\LengthAwarePaginator(
                $calculationCollection->forPage($request->get('calculations_page', 1), $perPageCalculations),
                $calculationCollection->count(),
                $perPageCalculations,
                $request->get('calculations_page', 1),
                [
                    'path' => $request->url(),
                    'pageName' => 'calculations_page',
                    'query' => $request->query()
                ]
            );

            // Calculate sums using exact integer arithmetic
            $sumX = array_sum($X);
            $sumY = array_sum($Y);
            $sumXY = array_sum($XY);
            $sumXX = array_sum($XX);

            // 4. Calculate regression coefficients using exact integer arithmetic
            $denominator = ($n * $sumXX) - ($sumX * $sumX);

            if ($denominator == 0) {
                return view('admin.regresi.index', [
                    'error' => 'Cannot calculate regression coefficients (denominator is zero).'
                ]);
            }

            // Calculate using exact integer arithmetic like Excel
            $numerator_b = ($n * $sumXY) - ($sumX * $sumY);
            $b = intval(round($numerator_b / $denominator, 0));
            
            $numerator_a = $sumY - ($b * $sumX);
            $a = intval(round($numerator_a / $n, 0));

            // 5. Get regression equation
            $persamaan = sprintf("Ŷ = %.4f + %.4fX", $a, $b);

            return view('admin.regresi.index', [
                'datasets' => $datasets,
                'preprocessed' => $preprocessedAll,
                'preprocessedPaginated' => $preprocessedPaginated,
                'calculationsPaginated' => $calculationsPaginated,
                'X' => $X,
                'Y' => $Y,
                'XY' => $XY,
                'XX' => $XX,
                'n' => $n,
                'sumX' => $sumX,
                'sumY' => $sumY,
                'sumXY' => $sumXY,
                'sumXX' => $sumXX,
                'a' => $a,
                'b' => $b,
                'persamaan' => $persamaan,
                'perPageDatasets' => $perPageDatasets,
                'perPagePreprocessed' => $perPagePreprocessed,
                'perPageCalculations' => $perPageCalculations,
                // Add calculation details for display
                'numerator_b' => $numerator_b,
                'denominator' => $denominator,
                'numerator_a' => $numerator_a,
            ]);
        } catch (\Exception $e) {
            return view('admin.regresi.index', [
                'error' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
    }
}
