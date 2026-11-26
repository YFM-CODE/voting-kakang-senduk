<?php

namespace App\Http\Controllers\Admin;

use App\Exports\HasilVotingExport;
use App\Http\Controllers\Controller;
use App\Interfaces\KontestanInterface;
use App\Interfaces\VotingInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanController extends Controller
{
    public function __construct(
        protected KontestanInterface $kontestanRepo,
        protected VotingInterface $votingRepo
    ) {}

    public function exportExcel(): BinaryFileResponse
    {
        $namaFile = 'hasil-voting-kakang-senduk-'.now()->format('Y-m-d_His').'.xlsx';

        return Excel::download(new HasilVotingExport($this->kontestanRepo), $namaFile);
    }

    public function exportPdf(): Response
    {
        $klasemenKakang = $this->kontestanRepo->getKlasemenByKategori('Kakang');
        $klasemenSenduk = $this->kontestanRepo->getKlasemenByKategori('Senduk');

        $data = [
            'klasemenKakang' => $klasemenKakang,
            'klasemenSenduk' => $klasemenSenduk,
            'totalSuaraKakang' => (int) $klasemenKakang->sum('votings_count'),
            'totalSuaraSenduk' => (int) $klasemenSenduk->sum('votings_count'),
            'tanggalCetak' => now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i'),
        ];

        $pdf = Pdf::loadView('exports.laporan_voting', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-hasil-voting-'.now()->format('Y-m-d_His').'.pdf');
    }
}
