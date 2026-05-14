<?php

namespace App\Services\Product\DTO;

final readonly class ProductDTO
{

    public function __construct(
        public ?int $id,
        public string $title,
        public string $description,
        public float $price,
        public array $categories,
        public bool $inStock,
    )
    {
    }

}
