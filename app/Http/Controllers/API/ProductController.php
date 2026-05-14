<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\GetFilteredProductsRequest;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ResponseResource;
use App\Models\Product;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\DTO\ResponseDTO;
use App\Services\Enums\ResponseStatusCodesEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        GetFilteredProductsRequest $filteredProductsRequest,
        ProductRepositoryInterface $productRepository,
    ): ResponseResource
    {
        $filteredProductsDTO = $filteredProductsRequest->getData();

        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseStatusCodesEnum::OK->value,
                [
                    'products' => $productRepository->getProductListWithPaginate(
                        $filteredProductsDTO
                    ),
                    'totals' => $productRepository->getTotals($filteredProductsDTO)
                ]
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
        ProductRequest $productRequest,
        ProductRepositoryInterface $productRepository
    )
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseStatusCodesEnum::OK->value,
                [
                    'product' => $productRepository->createProduct(
                        $productRequest->getData()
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
        ProductRepositoryInterface $productRepository,
        CategoryRepositoryInterface $categoryRepository,
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                true,
                ResponseStatusCodesEnum::OK->value,
                [
                    'product' => $productRepository->getById($id),
                    'categories' => $categoryRepository->getCategories()
                ],
            )
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        ProductRequest $productRequest,
        ProductRepositoryInterface $productRepository
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                $productRepository->updateProduct($productRequest->getData()),
                ResponseStatusCodesEnum::OK->value,
                [],
            )
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Product $product,
        ProductRepositoryInterface $productRepository
    ): ResponseResource
    {
        return new ResponseResource(
            new ResponseDTO(
                $productRepository->deleteProduct($product),
                ResponseStatusCodesEnum::OK->value,
                [],
            )
        );
    }
}
