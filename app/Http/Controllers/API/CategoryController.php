<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\ResponseResource;
use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Services\DTO\ResponseDTO;
use App\Services\Enums\ResponseStatusCodesEnum;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        CategoryRepositoryInterface $categoryRepository,
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseStatusCodesEnum::OK->value,
                [
                    'categories' => $categoryRepository->getCategories()
                ],
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        CategoryRequest $categoryRequest,
        CategoryRepositoryInterface $categoryRepository,
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseStatusCodesEnum::OK->value,
                [
                    'category' => $categoryRepository->createCategory(
                        $categoryRequest->getData()
                    )
                ],
            )
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(
        int $id,
        CategoryRepositoryInterface $categoryRepository,
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseStatusCodesEnum::OK->value,
                [
                    'category' => $categoryRepository->getById($id),
                    'categories' => $categoryRepository->getCategories()
                ],
            )
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        CategoryRequest $categoryRequest,
        CategoryRepositoryInterface $categoryRepository,
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                $categoryRepository->updateCategory($categoryRequest->getData()),
                ResponseStatusCodesEnum::OK->value,
                [],
            )
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Category $category,
        CategoryRepositoryInterface $categoryRepository,
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                $categoryRepository->deleteCategory($category),
                ResponseStatusCodesEnum::OK->value,
                [],
            )
        );
    }
}
