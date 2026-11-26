<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PemilihController extends Controller
{
    public function index(): Response
    {
        $pemilihs = User::query()
            ->select(['id', 'name', 'email', 'no_hp', 'role', 'created_at'])
            ->where('role', UserRole::PEMILIH)
            ->withCount('votings')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Pemilih/Index', [
            'pemilihs' => $pemilihs,
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->back()->with('error', 'Akun Administrator tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Akun pemilih berhasil dihapus.');
    }
}
