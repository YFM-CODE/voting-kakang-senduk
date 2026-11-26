<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class KontestanFilter
{
    public function __construct(
        protected array $filters = []
    ) {}

    public function apply(Builder $query): Builder
    {
        return $query
            ->when($this->filters['search'] ?? null, function (Builder $q, string $search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_peserta', 'like', "%{$search}%")
                        ->orWhere('asal_instansi', 'like', "%{$search}%");
                });
            })
            ->when($this->filters['kategori'] ?? null, function (Builder $q, string $kategori) {
                if (in_array($kategori, ['Kakang', 'Senduk'])) {
                    $q->where('kategori', $kategori);
                }
            });
    }
}
