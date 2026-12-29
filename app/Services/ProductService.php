<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\Interfaces\ProductServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ProductService implements ProductServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private ProductRepositoryInterface $productRepository
    )
    {}

    public function getAll(): Collection
    {
        return $this->productRepository->all();
    }

    public function getById(int $id): ?Product
    {
        $artist = $this->productRepository->find($id);
        return $artist;
    }

    public function getByQuery(?string $query): Collection
    {
        $slug = Str::slug($query);
        return $this->productRepository->getBySlug($slug);
    }

    public function getBySlugAndId(string $slug, int $id): ?Product
    {
        $artist = $this->productRepository->findBySlugAndId($slug, $id);

        return $artist;
    }
    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false, ?bool $includeInactive = false): LengthAwarePaginator
    {
        $data['q'] = Str::slug($data['q'] ?? '');
        return $this->productRepository->getPaginated($data, $perPage, $includeTrashed, $includeInactive);
    }

    public function create(array $data): Product
    {
        $slug = Str::slug($data['name']);
        $data['slug'] = $slug;
        $artist = $this->productRepository->create($data);
        return $artist;
    }

    public function update(int $id, array $data): ?Product
    {
        $artist = $this->productRepository->find($id);
        $slug = Str::slug($data['name']);
        $data['slug'] = $slug;
        $updatedArtist = $this->productRepository->update($artist, $data);
        return $updatedArtist;
    }
    public function delete(int $id): bool
    {
        $artist = $this->productRepository->find($id);

        $deletedAuthor = $this->productRepository->delete($artist);
        return $deletedAuthor;
    }

    public function restore(int $id): bool
    {
        $artist = Product::withTrashed()->find($id);
        $restoredArtist = $this->productRepository->restore($artist);
        return $restoredArtist;
    }
}
