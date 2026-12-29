<?php

namespace App\Repositories;

use App\Models\Artist;
use App\Repositories\Interfaces\ArtistRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ArtistRepository implements ArtistRepositoryInterface
{
    public function all(): Collection
    {
        return Artist::latest()->get();
    }

    public function find(int $id): ?Artist
    {
        return Artist::with(['products'])->find($id);
    }
    public function findBySlugAndId(string $slug, int $id): ?Artist
    {
        return Artist::with(['products'])->where('id', $id)->where('slug', $slug)->first();
    }

    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false): LengthAwarePaginator
    {
        $search = $data['q'] ?? '';
        $id = $data['id'] ?? '';
        $sortColumn = $data['sort'] ?? '';
        $sortOrder = $data['order'] ?? 'desc';
        $allowed = ['created_at', 'name'];
        $column = in_array($sortColumn, $allowed) ? $sortColumn : 'created_at';
        $result = Artist::when($id, fn($q) => $q->where('id', $id))->when($search, fn($q) => $q->where('slug', 'like', "%{$search}%"))->withTrashed($includeTrashed)->orderBy($column, $sortOrder);
        return $result->paginate($perPage)->withQueryString();
    }

    public function getBySlug(?string $slug): Collection
    {
        return Artist::query()->where('slug', 'like', "%{$slug}%")->take(10)->get();
    }

    public function create(array $data): Artist
    {
        return Artist::create($data);
    }
    public function update(Artist $artist, array $data): Artist
    {
        $artist->update($data);
        return $artist;
    }
    public function delete(Artist $artist): bool
    {
        return $artist->delete();
    }
    public function restore(Artist $artist): bool
    {
        return $artist->restore();
    }
}
