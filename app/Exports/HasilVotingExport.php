<?php

namespace App\Exports;

use App\Interfaces\KontestanInterface;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HasilVotingExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    protected int $rowNumber = 0;

    public function __construct(
        protected KontestanInterface $kontestanRepo
    ) {}

    public function collection(): Collection
    {
        $kakang = $this->kontestanRepo->getKlasemenByKategori('Kakang');
        $senduk = $this->kontestanRepo->getKlasemenByKategori('Senduk');

        return $kakang->concat($senduk);
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'No',
            'Nomor Peserta',
            'Nama Kontestan',
            'Kategori',
            'Asal Instansi',
            'Total Suara',
        ];
    }

    /**
     * @param  mixed  $kontestan
     * @return array<int, int|string>
     */
    public function map($kontestan): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $kontestan->nomor_peserta,
            $kontestan->nama,
            $kontestan->kategori,
            $kontestan->asal_instansi,
            (int) ($kontestan->votings_count ?? 0),
        ];
    }

    /**
     * @return array<int, array<string, array<string, bool>>>
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
