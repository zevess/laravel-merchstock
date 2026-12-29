<?php

namespace App\Services\Interfaces;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductServiceInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Product;

    public function getBySlugAndId(string $slug, int $id): ?Product;

    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false, ?bool $includeInactive = false): LengthAwarePaginator;

    public function getByQuery(?string $query): Collection;

    public function create(array $data): Product;

    public function update(int $id, array $data): ?Product;

    public function delete(int $id): bool;

    public function restore(int $id): bool;
}
