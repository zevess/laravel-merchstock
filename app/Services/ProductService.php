<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\Interfaces\ProductServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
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
        $product = $this->productRepository->find($id);
        return $product;
    }

    public function getByQuery(?string $query): Collection
    {
        $slug = Str::slug($query);
        return $this->productRepository->getBySlug($slug);
    }

    public function getBySlugAndId(string $slug, int $id): ?Product
    {
        $product = $this->productRepository->findBySlugAndId($slug, $id);

        return $product;
    }
    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false, ?bool $includeInactive = false): LengthAwarePaginator
    {
        $data['q'] = Str::slug($data['q'] ?? '');
        return $this->productRepository->getPaginated($data, $perPage, $includeTrashed, $includeInactive);
    }

    public function create(array $data): Product
    {
        $slug = Str::slug($data['title']);
        $data['slug'] = $slug;

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = Storage::disk('public')->putFile('products', $data['image']);
        }

        $product = $this->productRepository->create($data);
        return $product;
    }

    public function update(int $id, array $data): ?Product
    {
        $product = $this->productRepository->find($id);
        $slug = Str::slug($data['name']);
        $data['slug'] = $slug;
        $updatedProduct = $this->productRepository->update($product, $data);
        return $updatedProduct;
    }
    public function delete(int $id): bool
    {
        $product = $this->productRepository->find($id);

        $deletedProduct = $this->productRepository->delete($product);
        return $deletedProduct;
    }

    public function restore(int $id): bool
    {
        $product = Product::withTrashed()->find($id);
        $restoredProduct = $this->productRepository->restore($product);
        return $restoredProduct;
    }
}
