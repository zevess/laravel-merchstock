<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Services\Interfaces\CategoryServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class CategoryService implements CategoryServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private CategoryRepositoryInterface $categoryRepository
    )
    {}
    public function getAll(): Collection
    {
        return $this->categoryRepository->all();
    }

    public function getById(int $id): ?Category
    {
        $category = $this->categoryRepository->find($id);
        return $category;
    }

    public function getByQuery(?string $query): Collection
    {
        $slug = Str::slug($query);
        return $this->categoryRepository->getBySlug($slug);
    }

    public function getBySlugAndId(string $slug, int $id): ?Category
    {
        $category = $this->categoryRepository->findBySlugAndId($slug, $id);

        return $category;
    }

    public function create(array $data): Category
    {
        $slug = Str::slug($data['name']);
        $data['slug'] = $slug;
        $category = $this->categoryRepository->create($data);
        return $category;
    }

    public function update(int $id, array $data): ?Category
    {
        $category = $this->categoryRepository->find($id);
        $slug = Str::slug($data['name']);
        $data['slug'] = $slug;
        $updatedCategory = $this->categoryRepository->update($category, $data);
        return $updatedCategory;
    }
    public function delete(int $id): bool
    {
        $category = $this->categoryRepository->find($id);

        $deletedCategory = $this->categoryRepository->delete($category);
        return $deletedCategory;
    }

    public function restore(int $id): bool
    {
        $category = Category::withTrashed()->find($id);
        $restoredCategory = $this->categoryRepository->restore($category);
        return $restoredCategory;
    }
}
