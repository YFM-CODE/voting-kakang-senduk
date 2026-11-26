<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Interfaces\KontestanInterface;
use App\Interfaces\PeriodeVotingInterface;
use App\Interfaces\VotingInterface;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected KontestanInterface $kontestanRepo,
        protected VotingInterface $votingRepo,
        protected PeriodeVotingInterface $periodeRepo
    ) {}

    public function index(): Response
    {
        $klasemenKakang = $this->kontestanRepo->getKlasemenByKategori('Kakang');
        $klasemenSenduk = $this->kontestanRepo->getKlasemenByKategori('Senduk');

        $totalSuaraKakang = (int) $klasemenKakang->sum('votings_count');
        $totalSuaraSenduk = (int) $klasemenSenduk->sum('votings_count');

        return Inertia::render('Admin/Index', [
            'statistik' => [
                'total_kontestan' => $klasemenKakang->count() + $klasemenSenduk->count(),
                'total_pemilih' => User::where('role', UserRole::PEMILIH)->count(),
                'total_suara_kakang' => $totalSuaraKakang,
                'total_suara_senduk' => $totalSuaraSenduk,
                'total_semua_suara' => $totalSuaraKakang + $totalSuaraSenduk,
            ],
            'periodeAktif' => $this->periodeRepo->getPeriodeAktif(),
            'klasemenKakang' => $klasemenKakang,
            'klasemenSenduk' => $klasemenSenduk,
        ]);
    }
}
