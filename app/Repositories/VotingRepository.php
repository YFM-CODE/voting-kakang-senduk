<?php

namespace App\Repositories;

use App\Interfaces\VotingInterface;
use App\Models\Voting;

class VotingRepository implements VotingInterface
{
    public function sudahVoting(int $userId, string $kategori): bool
    {
        return Voting::where('user_id', $userId)
            ->where('kategori', $kategori)
            ->exists();
    }

    public function simpanSuara(array $data): Voting
    {
        return Voting::create($data);
    }

    public function countTotalSuara(): int
    {
        return Voting::count();
    }

    public function countSuaraByKategori(string $kategori): int
    {
        return Voting::where('kategori', $kategori)->count();
    }
}
