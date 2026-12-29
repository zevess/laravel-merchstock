<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function all(): Collection
    {
        return Product::latest()->get();
    }

    public function find(int $id): ?Product
    {
        return Product::with(['products'])->find($id);
    }
    public function findBySlugAndId(string $slug, int $id): ?Product
    {
        return Product::with(['products'])->where('id', $id)->where('slug', $slug)->first();
    }

    public function getPaginated(?array $data, int $perPage, ?bool $includeTrashed = false, ?bool $includeInactive = false): LengthAwarePaginator
    {
        $search = $data['q'] ?? '';
        $category = $data['category'] ?? '';
        $id = $data['id'] ?? '';
        $sortColumn = $data['sort'] ?? '';
        $sortOrder = $data['order'] ?? 'desc';
        $allowed = ['created_at', 'title'];
        $status = $data['status'] ?? '';
        $column = in_array($sortColumn, $allowed) ? $sortColumn : 'created_at';

        $result = Product::with(['artist', 'category'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('slug', 'like', "%{$search}%")
                        ->orWhereHas('artist', function ($artist) use ($search) {
                            $artist->where('slug', 'like', "%{$search}%");
                        });
                });
            })
            ->when($category, function ($query) use ($category) {
                $query->where('category_id', $category);
            })
            ->when($id, function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($includeInactive, function ($q) use ($status) {
                $q->when($status === 'active', function ($q2) {
                    $q2->where('is_active', true);
                })
                    ->when($status === 'inactive', function ($q2) {
                        $q2->where('is_active', false)->withoutTrashed();
                    })
                    ->when($status === 'deleted', function ($q2) {
                        $q2->onlyTrashed();
                    });
            })
            ->when(!$includeInactive, function ($query) {
                $query->where('is_active', true);
            })
            ->withTrashed($includeTrashed)
            ->orderBy($column, $sortOrder);

        return $result->paginate($perPage)->withQueryString();
    }

    public function getBySlug(?string $slug): Collection
    {
        return Product::query()->where('slug', 'like', "%{$slug}%")->take(10)->get();
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product;
    }
    public function delete(Product $product): bool
    {
        return $product->delete();
    }
    public function restore(Product $product): bool
    {
        return $product->restore();
    }
}
