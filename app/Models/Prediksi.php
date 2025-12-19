<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediksi extends Model
{
    use HasFactory;

    protected $table = 'prediksi';

    protected $fillable = [
        'user_id',
        'bulan',
        'tahun',
        'hasil_prediksi',
        'harga_aktual',
        'error_mape',
        'tanggal_prediksi',
    ];

    protected $casts = [
        'bulan' => 'integer',
        'tahun' => 'integer',
        'hasil_prediksi' => 'float',
        'harga_aktual' => 'float',
        'error_mape' => 'float',
        'tanggal_prediksi' => 'date',
    ];

    // Relasi Prediksi ke User (nullable)
    public function user()
    {
        return $this->belongsTo(User::class,);
    }
}
