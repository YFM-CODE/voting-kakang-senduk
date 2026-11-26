<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $pilihanVoting = ($user && $user->isPemilih())
            ? ($user->relationLoaded('votings')
                ? $user->votings->pluck('kontestan_id', 'kategori')->all()
                : $user->votings()->pluck('kontestan_id', 'kategori')->all())
            : [];

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'no_hp' => $user->no_hp,
                    'role' => $user->role?->value ?? $user->role,
                    'is_admin' => $user->isAdmin(),
                    'is_pemilih' => $user->isPemilih(),
                    'sudah_vote_kakang' => isset($pilihanVoting['Kakang']),
                    'sudah_vote_senduk' => isset($pilihanVoting['Senduk']),
                    'vote_kakang_id' => $pilihanVoting['Kakang'] ?? null,
                    'vote_senduk_id' => $pilihanVoting['Senduk'] ?? null,
                    'voted_kontestan_ids' => array_values($pilihanVoting),
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }
}
