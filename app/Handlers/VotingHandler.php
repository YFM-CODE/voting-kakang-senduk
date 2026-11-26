<?php

namespace App\Handlers;

use App\Interfaces\KontestanInterface;
use App\Interfaces\PeriodeVotingInterface;
use App\Interfaces\VotingInterface;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class VotingHandler
{
    public function __construct(
        protected VotingInterface $votingRepo,
        protected KontestanInterface $kontestanRepo,
        protected PeriodeVotingInterface $periodeRepo
    ) {}

    /**
     * @throws Exception
     */
    public function prosesVoting(User $user, int $kontestanId): void
    {
        // 1. Cek apakah ada periode voting yang aktif dan sesuai jadwal
        $periodeAktif = $this->periodeRepo->getPeriodeAktif();
        if (! $periodeAktif) {
            throw new Exception('Sesi voting sedang ditutup atau belum dimulai.');
        }

        // 2. Pastikan kontestan ditemukan
        $kontestan = $this->kontestanRepo->findById($kontestanId);
        if (! $kontestan) {
            throw new Exception('Data kontestan tidak ditemukan.');
        }

        // 3. Jalankan transaksi database untuk mencegah voting ganda (race condition)
        DB::transaction(function () use ($user, $kontestan) {
            $sudahMemilih = $this->votingRepo->sudahVoting($user->id, $kontestan->kategori);

            if ($sudahMemilih) {
                throw new Exception("Anda sudah menggunakan hak suara untuk kategori {$kontestan->kategori}.");
            }

            $this->votingRepo->simpanSuara([
                'user_id' => $user->id,
                'kontestan_id' => $kontestan->id,
                'kategori' => $kontestan->kategori,
            ]);
        });
    }
}
