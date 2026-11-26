<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeVoting extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'nama_periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public static function getPeriodeAktif()
    {
        $sekarang = now();

        return self::where('status', 'Aktif')
            ->where('tanggal_mulai', '<=', $sekarang)
            ->where('tanggal_selesai', '>=', $sekarang)
            ->first();
    }
}
