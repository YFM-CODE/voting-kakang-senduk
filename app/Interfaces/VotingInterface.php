<?php

namespace App\Interfaces;

use App\Models\Voting;

interface VotingInterface
{
    public function sudahVoting(int $userId, string $kategori): bool;

    public function simpanSuara(array $data): Voting;

    public function countTotalSuara(): int;

    public function countSuaraByKategori(string $kategori): int;
}
