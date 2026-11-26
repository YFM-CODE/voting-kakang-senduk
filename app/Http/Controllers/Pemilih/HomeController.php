<?php

namespace App\Http\Controllers\Pemilih;

use App\Http\Controllers\Controller;
use App\Interfaces\KontestanInterface;
use App\Interfaces\PeriodeVotingInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __construct(
        protected KontestanInterface $kontestanRepo,
        protected PeriodeVotingInterface $periodeRepo
    ) {}

    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'kategori']);

        return Inertia::render('Pemilih/Index', [
            'kontestans' => $this->kontestanRepo->getAll($filters),
            'periodeAktif' => $this->periodeRepo->getPeriodeAktif(),
            'filters' => $filters,
        ]);
    }

    public function show(int $id): Response
    {
        $kontestan = $this->kontestanRepo->findById($id);

        if (! $kontestan) {
            abort(404, 'Kontestan tidak ditemukan.');
        }

        return Inertia::render('Pemilih/DetailKontestan', [
            'kontestan' => $kontestan,
            'periodeAktif' => $this->periodeRepo->getPeriodeAktif(),
        ]);
    }
}
