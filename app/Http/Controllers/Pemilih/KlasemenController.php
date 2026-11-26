<?php

namespace App\Http\Controllers\Pemilih;

use App\Http\Controllers\Controller;
use App\Interfaces\KontestanInterface;
use App\Interfaces\VotingInterface;
use Inertia\Inertia;
use Inertia\Response;

class KlasemenController extends Controller
{
    public function __construct(
        protected KontestanInterface $kontestanRepo,
        protected VotingInterface $votingRepo
    ) {}

    public function index(): Response
    {
        $klasemenKakang = $this->kontestanRepo->getKlasemenByKategori('Kakang');
        $klasemenSenduk = $this->kontestanRepo->getKlasemenByKategori('Senduk');

        return Inertia::render('Pemilih/Klasemen', [
            'klasemenKakang' => $klasemenKakang,
            'klasemenSenduk' => $klasemenSenduk,
            'totalSuaraKakang' => (int) $klasemenKakang->sum('votings_count'),
            'totalSuaraSenduk' => (int) $klasemenSenduk->sum('votings_count'),
            'waktuPembaruan' => now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i:s'),
        ]);
    }
}
