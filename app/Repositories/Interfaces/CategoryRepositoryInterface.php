<?php

namespace App\Repositories\Interfaces;

use App\Models\Category;
use App\Services\Category\DTO\CategoryDTO;

interface CategoryRepositoryInterface
{
    public function getCategories();

    public function getById(int $id): Category;

    public function createCategory(CategoryDTO $categoryDTO): Category;

    public function updateCategory(CategoryDTO $categoryDTO): bool;

    public function deleteCategory(Category $category): bool;
}
