<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voting extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kontestan_id',
        'kategori',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kontestan()
    {
        return $this->belongsTo(Kontestan::class);
    }
}
