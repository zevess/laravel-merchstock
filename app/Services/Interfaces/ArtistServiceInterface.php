<?php

namespace App\Services\Interfaces;

use App\Models\Artist;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ArtistServiceInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Artist;

    public function getBySlugAndId(string $slug, int $id): ?Artist;

    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false): LengthAwarePaginator;

    public function getByQuery(?string $query): Collection;

    public function create(array $data): Artist;

    public function update(int $id, array $data): ?Artist;

    public function delete(int $id): bool;

    public function restore(int $id): bool;
}
