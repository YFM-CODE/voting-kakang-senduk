<?php

namespace App\Repositories;

use App\Filters\KontestanFilter;
use App\Interfaces\KontestanInterface;
use App\Models\Kontestan;
use Illuminate\Database\Eloquent\Collection;

class KontestanRepository implements KontestanInterface
{
    public function getAll(array $filters = []): Collection
    {
        $query = Kontestan::query()
            ->select([
                'id',
                'nomor_peserta',
                'nama',
                'kategori',
                'foto',
                'asal_instansi',
                'deskripsi',
            ])
            ->withCount('votings')
            ->orderBy('nomor_peserta', 'asc');

        return (new KontestanFilter($filters))->apply($query)->get();
    }

    public function findById(int $id): ?Kontestan
    {
        return Kontestan::find($id);
    }

    public function create(array $data): Kontestan
    {
        return Kontestan::create($data);
    }

    public function update(Kontestan $kontestan, array $data): bool
    {
        return $kontestan->update($data);
    }

    public function delete(Kontestan $kontestan): bool
    {
        return $kontestan->delete();
    }

    public function getKlasemenByKategori(string $kategori): Collection
    {
        return Kontestan::query()
            ->select([
                'id',
                'nomor_peserta',
                'nama',
                'kategori',
                'foto',
                'asal_instansi',
            ])
            ->where('kategori', $kategori)
            ->withCount('votings')
            ->orderByDesc('votings_count')
            ->orderBy('nomor_peserta', 'asc')
            ->get();
    }
}
