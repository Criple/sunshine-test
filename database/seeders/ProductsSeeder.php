<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        foreach ($categories as $category) {
            $categoryProductsIds = [];
            for ($i = 0; $i <= 20; $i++) {
                for ($j = 0; $j < random_int(0, 10); $j++) {
                    $productData = [
                        'title' => 'Product ' . $i . ' in ' . $category->id,
                        'description' => 'Product ' . $i . ' in ' . $category->name,
                        'price' => random_int(10, 100),
                        'in_stock' => random_int(0, 1),
                    ];
                    $product = Product::create($productData);
                    $categoryProductsIds[] = $product->id;
                }
            }
            $category->products()->sync($categoryProductsIds);
        }
    }
}
