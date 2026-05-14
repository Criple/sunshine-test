<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;
use App\Services\Product\DTO\ProductDTO;
use App\Services\Product\DTO\ProductFilterDTO;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{

    public function getTotals(ProductFilterDTO $productFilterDTO);

    public function getProductListWithPaginate(ProductFilterDTO $productFilterDTO): LengthAwarePaginator;

    public function getById(int $id): Product;

    public function createProduct(ProductDTO $productDTO): Product;

    public function updateProduct(ProductDTO $productDTO): bool;

    public function deleteProduct(Product $product): bool;
}
