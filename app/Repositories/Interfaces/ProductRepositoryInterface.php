<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?Product;

    public function findBySlugAndId(string $slug, int $id): ?Product;

    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false, ?bool $includeInactive = false): LengthAwarePaginator;

    public function getBySlug(?string $slug): Collection;

    public function create(array $data): Product;

    public function update(Product $product, array $data): Product;

    public function delete(Product $product): bool;

    public function restore(Product $product): bool;
}
