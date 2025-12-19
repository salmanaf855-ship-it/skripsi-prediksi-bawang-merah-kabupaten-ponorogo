<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DatasetsImport;

class DatasetController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        // Ambil semua dataset tanpa filter user_id supaya semua admin bisa lihat semua data
        $datasets = Dataset::latest()
                          ->paginate($perPage)
                          ->withQueryString();
        
        return view('admin.datasets.index', compact('datasets'));
    }

    public function create()
    {
        return view('admin.datasets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'harga' => 'required|numeric|min:0',
        ], [
            'tanggal.required' => 'Tanggal harus diisi',
            'tanggal.date' => 'Format tanggal tidak valid',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif',
        ]);

        try {
            Dataset::create([
                'tanggal' => $request->tanggal,
                'harga' => $request->harga,
                'user_id' => Auth::id(), // tetap simpan siapa input data
            ]);

            return redirect()->route('admin.datasets.index')->with('success', '✅ Dataset berhasil ditambahkan! Data baru telah tersimpan dalam sistem.');
        } catch (\Exception $e) {
            Log::error('Error storing dataset: ' . $e->getMessage());
            return redirect()->back()->with('error', '❌ Terjadi kesalahan saat menyimpan data. Silakan coba lagi.')->withInput();
        }
    }

    public function importForm()
    {
        return view('admin.datasets.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240'
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes' => 'File harus berformat Excel (.xlsx, .xls) atau CSV',
            'file.max' => 'Ukuran file maksimal 10MB',
        ]);

        try {
            Excel::import(new DatasetsImport, $request->file('file'));
            return redirect()->route('admin.datasets.index')->with('success', '📁 Import dataset berhasil! Data dari file telah berhasil diimpor ke sistem.');
        } catch (\Exception $e) {
            Log::error('Error importing dataset: ' . $e->getMessage());
            return redirect()->back()->with('error', '❌ Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            // Tidak batasi user_id, supaya semua admin bisa edit semua data
            $dataset = Dataset::findOrFail($id);
            return view('admin.datasets.edit', compact('dataset'));
        } catch (\Exception $e) {
            Log::error('Error finding dataset for edit: ' . $e->getMessage());
            return redirect()->route('admin.datasets.index')->with('error', '❌ Dataset tidak ditemukan.');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'harga' => 'required|numeric|min:0',
        ], [
            'tanggal.required' => 'Tanggal harus diisi',
            'tanggal.date' => 'Format tanggal tidak valid',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif',
        ]);

        try {
            $dataset = Dataset::findOrFail($id);
            $oldData = "Tanggal: " . \Carbon\Carbon::parse($dataset->tanggal)->format('d M Y') . ", Harga: Rp " . number_format($dataset->harga, 0, ',', '.');
            
            $dataset->update([
                'tanggal' => $request->tanggal,
                'harga' => $request->harga,
            ]);

            $newData = "Tanggal: " . \Carbon\Carbon::parse($request->tanggal)->format('d M Y') . ", Harga: Rp " . number_format($request->harga, 0, ',', '.');

            return redirect()->route('admin.datasets.index')->with('success', "✏️ Dataset berhasil diperbarui! Data lama: {$oldData} → Data baru: {$newData}");
        } catch (\Exception $e) {
            Log::error('Error updating dataset: ' . $e->getMessage());
            return redirect()->back()->with('error', '❌ Terjadi kesalahan saat memperbarui data. Silakan coba lagi.')->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $dataset = Dataset::findOrFail($id);
            $deletedData = "Tanggal: " . \Carbon\Carbon::parse($dataset->tanggal)->format('d M Y') . ", Harga: Rp " . number_format($dataset->harga, 0, ',', '.');
            
            $dataset->delete();

            return redirect()->route('admin.datasets.index')->with('success', "🗑️ Dataset berhasil dihapus! Data yang dihapus: {$deletedData}");
        } catch (\Exception $e) {
            Log::error('Error deleting dataset: ' . $e->getMessage());
            return redirect()->route('admin.datasets.index')->with('error', '❌ Terjadi kesalahan saat menghapus data. Data mungkin sudah tidak ada.');
        }
    }

    public function destroyAll(Request $request)
    {
        try {
            Log::info('DestroyAll called', [
                'user_id' => Auth::id(),
                'method' => $request->method(),
                'authenticated' => Auth::check()
            ]);

            if (!Auth::check()) {
                return redirect()->route('admin.login')->with('error', '❌ Anda harus login terlebih dahulu.');
            }

            // Hapus semua dataset tanpa filter user_id supaya semua data terhapus
            $deletedCount = Dataset::count();

            if ($deletedCount == 0) {
                return redirect()->route('admin.datasets.index')->with('warning', '⚠️ Tidak ada data yang dapat dihapus. Dataset sudah kosong.');
            }

            Dataset::truncate();

            Log::info('Datasets truncated by user', [
                'user_id' => Auth::id(),
                'deleted_count' => $deletedCount
            ]);

            return redirect()->route('admin.datasets.index')->with('success', "🧹 Berhasil menghapus semua dataset! Total {$deletedCount} data telah dihapus dari sistem.");
            
        } catch (\Exception $e) {
            Log::error('Error in destroyAll: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.datasets.index')->with('error', '❌ Terjadi kesalahan saat menghapus semua data: ' . $e->getMessage());
        }
    }
}
