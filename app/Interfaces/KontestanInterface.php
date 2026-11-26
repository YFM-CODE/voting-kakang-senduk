<?php

namespace App\Interfaces;

use App\Models\Kontestan;
use Illuminate\Database\Eloquent\Collection;

interface KontestanInterface
{
    public function getAll(array $filters = []): Collection;

    public function findById(int $id): ?Kontestan;

    public function create(array $data): Kontestan;

    public function update(Kontestan $kontestan, array $data): bool;

    public function delete(Kontestan $kontestan): bool;

    public function getKlasemenByKategori(string $kategori): Collection;
}
