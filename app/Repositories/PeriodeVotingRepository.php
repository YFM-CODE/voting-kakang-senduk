<?php

namespace App\Repositories;

use App\Interfaces\PeriodeVotingInterface;
use App\Models\PeriodeVoting;
use Illuminate\Database\Eloquent\Collection;

class PeriodeVotingRepository implements PeriodeVotingInterface
{
    public function getAll(): Collection
    {
        return PeriodeVoting::orderByDesc('created_at')->get();
    }

    public function getPeriodeAktif(): ?PeriodeVoting
    {
        $sekarang = now();

        return PeriodeVoting::where('status', 'Aktif')
            ->where('tanggal_mulai', '<=', $sekarang)
            ->where('tanggal_selesai', '>=', $sekarang)
            ->first();
    }

    public function create(array $data): PeriodeVoting
    {
        return PeriodeVoting::create($data);
    }

    public function update(PeriodeVoting $periode, array $data): bool
    {
        return $periode->update($data);
    }

    public function setAktif(PeriodeVoting $periode): bool
    {
        // Nonaktifkan periode lain agar hanya 1 periode yang aktif
        PeriodeVoting::where('id', '!=', $periode->id)->update(['status' => 'Nonaktif']);

        return $periode->update(['status' => 'Aktif']);
    }

    public function setNonaktif(PeriodeVoting $periode): bool
    {
        return $periode->update(['status' => 'Nonaktif']);
    }
}
