<?php

namespace App\Services\Category\DTO;

final readonly class CategoryDTO
{

    public function __construct(
        public ?int $id,
        public string $name,
        public string $slug,
        public ?int $parentId,
    )
    {
    }
}
