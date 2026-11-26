<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Traits\HasRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, HasRole, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'no_hp',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function votings()
    {
        return $this->hasMany(Voting::class, 'user_id');
    }

    public function sudahVoting(string $kategori): bool
    {
        if ($this->relationLoaded('votings')) {
            return $this->votings->contains('kategori', $kategori);
        }

        return $this->votings()->where('kategori', $kategori)->exists();
    }
}
