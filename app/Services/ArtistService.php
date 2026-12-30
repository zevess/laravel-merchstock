<?php

namespace App\Services;

use App\Models\Artist;
use App\Repositories\Interfaces\ArtistRepositoryInterface;
use App\Services\Interfaces\ArtistServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArtistService implements ArtistServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private ArtistRepositoryInterface $artistRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->artistRepository->all();
    }

    public function getById(int $id): ?Artist
    {
        $artist = $this->artistRepository->find($id);
        return $artist;
    }

    public function getByQuery(?string $query): Collection
    {
        $slug = Str::slug($query);
        return $this->artistRepository->getBySlug($slug);
    }

    public function getBySlugAndId(string $slug, int $id): ?Artist
    {
        $artist = $this->artistRepository->findBySlugAndId($slug, $id);

        return $artist;
    }
    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false): LengthAwarePaginator
    {
        $data['q'] = Str::slug($data['q'] ?? '');
        return $this->artistRepository->getPaginated($data, $perPage, $includeTrashed);
    }

    public function create(array $data): Artist
    {
        $data['slug'] = Str::slug($data['name']);

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = Storage::disk('public')->putFile('artists', $data['image']);
        }

        return $this->artistRepository->create($data);
    }

    public function update(int $id, array $data): ?Artist
    {
        $artist = $this->artistRepository->find($id);
        $slug = Str::slug($data['name']);
        $data['slug'] = $slug;
        $updatedArtist = $this->artistRepository->update($artist, $data);
        return $updatedArtist;
    }
    public function delete(int $id): bool
    {
        $artist = $this->artistRepository->find($id);

        $deletedArtist = $this->artistRepository->delete($artist);
        return $deletedArtist;
    }

    public function restore(int $id): bool
    {
        $artist = Artist::withTrashed()->find($id);
        $restoredArtist = $this->artistRepository->restore($artist);
        return $restoredArtist;
    }
}
