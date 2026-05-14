<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Services\Category\DTO\CategoryDTO;

class CategoryRepository implements CategoryRepositoryInterface
{

    public function getCategories()
    {
        return Category::all();
    }

    public function getById(int $id): Category
    {
        return Category::where('id', $id)->first();
    }

    public function createCategory(CategoryDTO $categoryDTO): Category
    {
        return Category::create([
            'name' => $categoryDTO->name,
            'slug' => $categoryDTO->slug,
            'parent_id' => $categoryDTO->parentId,
        ]);
    }

    public function updateCategory(CategoryDTO $categoryDTO): bool
    {
        return $this->getById($categoryDTO->id)->update([
            'name' => $categoryDTO->name,
            'slug' => $categoryDTO->slug,
            'parent_id' => $categoryDTO->parentId,
        ]);
    }

    public function deleteCategory(Category $category): bool
    {
        return $category->delete();
    }

}
