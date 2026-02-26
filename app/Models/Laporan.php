<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    // Nama tabel di database (defaultnya 'laporans' karena plural)
    protected $table = 'laporans';

    // Kolom yang boleh diisi massal (fillable)
    protected $fillable = [
    'nama_pelapor',
    'daerah',
    'status',
    'waktu_kejadian',
];
    protected $dates = [
        'waktu_kejadian',
        'created_at',
        'updated_at',
    ];

    // Atau pakai casting modern (Laravel 8+)
    protected $casts = [
        'waktu_kejadian' => 'datetime',
    ];
}