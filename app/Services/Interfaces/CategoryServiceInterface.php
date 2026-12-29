<?php

namespace App\Services\Interfaces;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryServiceInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Category;

    public function getBySlugAndId(string $slug, int $id): ?Category;

    public function getByQuery(?string $query): Collection;

    public function create(array $data): Category;

    public function update(int $id, array $data): ?Category;

    public function delete(int $id): bool;

    public function restore(int $id): bool;
}
