<?php

namespace App\Imports;

use App\Models\Dataset;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DatasetsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Pastikan kolom 'harga' tidak null
            if (!is_null($row['harga']) && !is_null($row['tanggal'])) {
                Dataset::create([
                    'tanggal' => \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal'])->format('Y-m-d'),
                    'harga'   => (float) $row['harga'],
                    'user_id' => Auth::id(),
                ]);
            }
        }
    }
}
