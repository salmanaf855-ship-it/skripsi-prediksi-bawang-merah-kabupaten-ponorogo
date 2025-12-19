<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dataset;
use App\Models\Prediksi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PrediksiController extends Controller
{
    // Menampilkan halaman form prediksi dan riwayat prediksi
    public function index()
    {
        $riwayat = Prediksi::orderBy('tanggal_prediksi', 'desc')->get();

        // Ubah tanggal_prediksi jadi Carbon instance untuk tampilan
        $riwayat->transform(function ($item) {
            $item->tanggal_prediksi = Carbon::parse($item->tanggal_prediksi);
            return $item;
        });

        return view('admin.prediksi.index', compact('riwayat'));
    }

    // Proses prediksi berdasarkan input bulan dan tahun
    public function proses(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000',
        ]);

        // Cek apakah prediksi sudah pernah dilakukan untuk bulan & tahun ini
        $cek = Prediksi::where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->first();

        if ($cek) {
            return redirect()->route('admin.prediksi.index')
                ->with('success', 'Prediksi untuk bulan dan tahun ini sudah ada: Rp ' . number_format($cek->hasil_prediksi, 0, ',', ''));
        }

        // Get all datasets from database for calculations (same as RegresiController)
        $allDatasets = Dataset::orderBy('tanggal', 'asc')->get();

        if ($allDatasets->isEmpty()) {
            return redirect()->route('admin.prediksi.index')
                ->with('error', 'Dataset is empty. Please input data first.');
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
            return redirect()->route('admin.prediksi.index')
                ->with('error', 'Data tidak cukup untuk melakukan prediksi (minimal 2 bulan).');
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
            return redirect()->route('admin.prediksi.index')
                ->with('error', 'Tidak dapat menghitung koefisien regresi (denominator nol).');
        }

        // Calculate using exact integer arithmetic like Excel
        $numerator_b = ($n * $sumXY) - ($sumX * $sumY);
        $b = intval(round($numerator_b / $denominator, 0));
        
        $numerator_a = $sumY - ($b * $sumX);
        $a = intval(round($numerator_a / $n, 0));

        // Hitung X baru (posisi bulan target di sumbu X)
        $tanggalAwal = Dataset::orderBy('tanggal')->first()->tanggal;
        $Xbaru = $this->hitungX($request->bulan, $request->tahun, $tanggalAwal);

        if ($Xbaru <= 0) {
            return redirect()->route('admin.prediksi.index')
                ->with('error', 'Tidak dapat memprediksi untuk tanggal sebelum data tersedia.');
        }

        // Hitung hasil prediksi using exact integer arithmetic
        $hasil_prediksi = intval(round($a + $b * $Xbaru, 0));

        // Simpan hasil prediksi ke database
        Prediksi::create([
            'user_id' => Auth::user()->id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'hasil_prediksi' => $hasil_prediksi,
            'tanggal_prediksi' => now(),
        ]);

        return redirect()->route('admin.prediksi.index')
            ->with('success', 'Prediksi berhasil disimpan: Rp ' . number_format($hasil_prediksi, 0, ',', ''));
    }

    // Fungsi bantu untuk menghitung nilai X (index waktu) berdasarkan selisih bulan dari data awal
    private function hitungX($bulanTarget, $tahunTarget, $tanggalPertamaDataset)
    {
        $awal = new \DateTime($tanggalPertamaDataset);
        $target = new \DateTime("$tahunTarget-$bulanTarget-01");

        if ($target < $awal) {
            return 0; // Tidak bisa prediksi sebelum data awal
        }

        $selisih = $awal->diff($target);
        // Total bulan dari data awal sampai target + 1 (X mulai dari 1)
        return ($selisih->y * 12) + $selisih->m + 1;
    }

    // In PrediksiController.php - update the pengujian() method
    public function pengujian()
    {
        // Get preprocessed data
        $regresiData = $this->getPreprocessedData();

        // Get predictions that should have actual data (past months)
        $prediksis = Prediksi::where(function ($query) {
            $now = now();
            $query->where('tahun', '<', $now->year)
                ->orWhere(function ($q) use ($now) {
                    $q->where('tahun', $now->year)
                        ->where('bulan', '<=', $now->month);
                });
        })->get();

        // Process each prediction
        foreach ($prediksis as $prediksi) {
            if (is_null($prediksi->harga_aktual)) {
                // Find matching actual data
                $hargaAktual = null;
                foreach ($regresiData as $data) {
                    if ($data['bulan'] == $prediksi->bulan && $data['year'] == $prediksi->tahun) {
                        $hargaAktual = $data['harga'];
                        break;
                    }
                }

                if (!is_null($hargaAktual)) {
                    // Store actual price and calculate MAPE
                    $prediksi->harga_aktual = $hargaAktual;
                    if ($hargaAktual != 0) {
                        $prediksi->error_mape = abs(($hargaAktual - $prediksi->hasil_prediksi) / $hargaAktual) * 100;
                    }
                    $prediksi->save();
                }
            }
        }

        // Get data with actual prices
        $data = Prediksi::whereNotNull('harga_aktual')->get();

        return view('admin.pengujian_sistem.index', compact('data'));
    }

    // Updated getPreprocessedData method to match RegresiController exactly
    public function getPreprocessedData()
    {
        // Get all datasets from database for calculations
        $allDatasets = Dataset::orderBy('tanggal', 'asc')->get();

        // Pre-process data: group by month-year and calculate average price
        $grouped = $allDatasets->groupBy(function ($item) {
            return date('Y-m', strtotime($item->tanggal));
        });

        $preprocessed = [];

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

            $preprocessed[] = [
                'yearMonth' => $yearMonth,
                'year' => $yearNumber,
                'bulan' => $monthNumber,
                'harga' => $averagePrice, // Use exact integer value
            ];
        }

        return $preprocessed;
    }
}
