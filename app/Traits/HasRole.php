<?php

namespace App\Traits;

use App\Enums\UserRole;

/**
 * @property UserRole $role
 */
trait HasRole
{
    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function isPemilih(): bool
    {
        return $this->role === UserRole::PEMILIH;
    }
}
