<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kontestan extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'nomor_peserta',
        'nama',
        'kategori',
        'foto',
        'tempat_lahir',
        'tanggal_lahir',
        'asal_instansi',
        'visi',
        'misi',
        'prestasi',
        'deskripsi',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
    ];

    public function votings()
    {
        return $this->hasMany(Voting::class);
    }
}
