<?php

namespace App\Http\Controllers\Admin;

use App\Handlers\PeriodeVotingHandler;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePeriodeVotingRequest;
use App\Interfaces\PeriodeVotingInterface;
use App\Models\PeriodeVoting;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PeriodeVotingController extends Controller
{
    public function __construct(
        protected PeriodeVotingInterface $periodeRepo,
        protected PeriodeVotingHandler $periodeHandler
    ) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Periode/Index', [
            'periodes' => $this->periodeRepo->getAll(),
        ]);
    }

    public function store(StorePeriodeVotingRequest $request): RedirectResponse
    {
        $this->periodeHandler->store($request->validated());

        return redirect()->route('admin.periode.index')
            ->with('success', 'Periode voting berhasil ditambahkan.');
    }

    public function update(StorePeriodeVotingRequest $request, PeriodeVoting $periode): RedirectResponse
    {
        $this->periodeHandler->update($periode, $request->validated());

        return redirect()->route('admin.periode.index')
            ->with('success', 'Periode voting berhasil diperbarui.');
    }

    public function toggleStatus(PeriodeVoting $periode): RedirectResponse
    {
        $this->periodeHandler->toggleStatus($periode);

        return redirect()->back()
            ->with('success', 'Status periode voting berhasil diubah.');
    }
}
