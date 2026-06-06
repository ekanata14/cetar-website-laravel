<?php

namespace App\DTOs\Category;

class CategoryData
{
    public function __construct(
        public string $name,
        public string $slug,
        public ?int $parent_id = null,
    ) {}
}
