<?php

namespace App\Http\Controllers\Pemilih;

use App\Handlers\VotingHandler;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVotingRequest;
use Exception;
use Illuminate\Http\RedirectResponse;

class VotingController extends Controller
{
    public function __construct(
        protected VotingHandler $votingHandler
    ) {}

    public function store(StoreVotingRequest $request): RedirectResponse
    {
        try {
            $this->votingHandler->prosesVoting(
                $request->user(),
                (int) $request->validated('kontestan_id')
            );

            return redirect()->back()
                ->with('success', 'Terima kasih! Suara voting Anda berhasil disimpan.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}
