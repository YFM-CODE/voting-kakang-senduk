<?php

namespace App\Http\Controllers\Admin;

use App\Handlers\KontestanHandler;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKontestanRequest;
use App\Http\Requests\UpdateKontestanRequest;
use App\Interfaces\KontestanInterface;
use App\Models\Kontestan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KontestanController extends Controller
{
    public function __construct(
        protected KontestanInterface $kontestanRepo,
        protected KontestanHandler $kontestanHandler
    ) {}

    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'kategori']);

        return Inertia::render('Admin/Kontestan/Index', [
            'kontestans' => $this->kontestanRepo->getAll($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Kontestan/Create');
    }

    public function store(StoreKontestanRequest $request): RedirectResponse
    {
        $this->kontestanHandler->store(
            $request->validated(),
            $request->file('foto')
        );

        return redirect()->route('admin.kontestan.index')
            ->with('success', 'Data kontestan berhasil ditambahkan.');
    }

    public function edit(Kontestan $kontestan): Response
    {
        return Inertia::render('Admin/Kontestan/Edit', [
            'kontestan' => $kontestan,
        ]);
    }

    public function update(UpdateKontestanRequest $request, Kontestan $kontestan): RedirectResponse
    {
        $this->kontestanHandler->update(
            $kontestan,
            $request->validated(),
            $request->file('foto')
        );

        return redirect()->route('admin.kontestan.index')
            ->with('success', 'Data kontestan berhasil diperbarui.');
    }

    public function destroy(Kontestan $kontestan): RedirectResponse
    {
        $this->kontestanHandler->destroy($kontestan);

        return redirect()->route('admin.kontestan.index')
            ->with('success', 'Data kontestan berhasil dihapus.');
    }
}
