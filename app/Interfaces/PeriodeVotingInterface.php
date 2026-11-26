<?php

namespace App\Interfaces;

use App\Models\PeriodeVoting;
use Illuminate\Database\Eloquent\Collection;

interface PeriodeVotingInterface
{
    public function getAll(): Collection;

    public function getPeriodeAktif(): ?PeriodeVoting;

    public function create(array $data): PeriodeVoting;

    public function update(PeriodeVoting $periode, array $data): bool;

    public function setAktif(PeriodeVoting $periode): bool;

    public function setNonaktif(PeriodeVoting $periode): bool;
}
