<?php

namespace App\Handlers;

use App\Interfaces\PeriodeVotingInterface;
use App\Models\PeriodeVoting;

class PeriodeVotingHandler
{
    public function __construct(
        protected PeriodeVotingInterface $periodeRepo
    ) {}

    public function store(array $data): PeriodeVoting
    {
        $periode = $this->periodeRepo->create($data);

        if ($data['status'] === 'Aktif') {
            $this->periodeRepo->setAktif($periode);
        }

        return $periode;
    }

    public function update(PeriodeVoting $periode, array $data): bool
    {
        $updated = $this->periodeRepo->update($periode, $data);

        if ($updated && $data['status'] === 'Aktif') {
            $this->periodeRepo->setAktif($periode);
        }

        return $updated;
    }

    public function toggleStatus(PeriodeVoting $periode): bool
    {
        if ($periode->status === 'Aktif') {
            return $this->periodeRepo->setNonaktif($periode);
        }

        return $this->periodeRepo->setAktif($periode);
    }
}
