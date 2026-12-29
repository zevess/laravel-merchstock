<?php

namespace App\Repositories\Interfaces;

use App\Models\Artist;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ArtistRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?Artist;

    public function findBySlugAndId(string $slug, int $id): ?Artist;

    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false): LengthAwarePaginator;

    public function getBySlug(?string $slug): Collection;

    public function create(array $data): Artist;

    public function update(Artist $artist, array $data): Artist;

    public function delete(Artist $artist): bool;

    public function restore(Artist $artist): bool;
}
