<?php

namespace App\Services\Product\DTO;

final readonly class ProductFilterDTO
{

    public function __construct(
        public ?string $categoryId = null,
        public ?string $inStock = null,
    )
    {
    }
}
