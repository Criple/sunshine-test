<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{

    const SEED_CATEGORIES_STRUCTURE = [
        [
            'name' => 'Category 1',
            'slug' => 'category-1',
            'child' => [
                'name' => 'Category 1.1',
                'slug' => 'category-1-1',
            ]
        ],
        [
            'name' => 'Category 2',
            'slug' => 'category-2',
        ],
        [
            'name' => 'Category 3',
            'slug' => 'category-3',
        ]
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::SEED_CATEGORIES_STRUCTURE as $category) {
            $createdCategory = Category::create([
                'name' => $category['name'],
                'slug' => $category['slug'],
            ]);
            if (isset($category['child'])) {
                Category::create([
                    'name' => $category['child']['name'],
                    'slug' => $category['child']['slug'],
                    'parent_id' => $createdCategory->id,
                ]);
            }
        }
    }
}
