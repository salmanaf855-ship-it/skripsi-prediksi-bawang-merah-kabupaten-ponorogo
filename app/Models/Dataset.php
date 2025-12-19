<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'harga',
        'user_id', // optional, admin yang input data
    ];

    protected $casts = [
        'tanggal' => 'date',
        'harga' => 'float',
    ];

    /**
     * Relasi: Dataset dibuat oleh satu User (admin).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
