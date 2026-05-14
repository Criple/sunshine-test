<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\Product\DTO\ProductDTO;
use App\Services\Product\DTO\ProductFilterDTO;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ProductRepository implements ProductRepositoryInterface
{

    public function getTotals(ProductFilterDTO $productFilterDTO)
    {
        $query = Product::select([
            DB::raw('count(id) as totalCount'),
            DB::raw('SUM(price) as totalPrice')
        ]);

        if ($productFilterDTO->categoryId !== 'null') {
            $query->join('category_product', 'products.id', '=', 'category_product.product_id')
                ->where('category_product.category_id', '=', $productFilterDTO->categoryId);
        }

        return $query->where('in_stock', true)->get();
    }

    public function getProductListWithPaginate(ProductFilterDTO $productFilterDTO): LengthAwarePaginator
    {
        $query = Product::with('categories');

        if ($productFilterDTO->inStock !== 'null') {
            $query->where('in_stock', $productFilterDTO->inStock);
        }

        if ($productFilterDTO->categoryId !== 'null') {
            $query->whereHas('categories', function($query) use ($productFilterDTO) {
                $query->where('id', $productFilterDTO->categoryId);
            });
        }

        return $query->paginate(9);
    }

    public function getById(int $id): Product
    {
        return Product::with('categories')
            ->where('id', $id)
            ->first();
    }

    public function createProduct(ProductDTO $productDTO): Product
    {
        $product = Product::create([
            'title' => $productDTO->title,
            'description' => $productDTO->description ?? '',
            'price' => $productDTO->price,
            'in_stock' => $productDTO->inStock,
        ]);

        $product->categories()->attach($productDTO->categories);

        return $product;
    }

    public function updateProduct(ProductDTO $productDTO): bool
    {
        $product = $this->getById($productDTO->id);
        $product->categories()->sync($productDTO->categories);

        return $product->update([
            'title' => $productDTO->title,
            'description' => $productDTO->description ?? '',
            'price' => $productDTO->price,
            'in_stock' => $productDTO->inStock,
        ]);
    }

    public function deleteProduct(Product $product): bool
    {
        return $product->delete();
    }

}
