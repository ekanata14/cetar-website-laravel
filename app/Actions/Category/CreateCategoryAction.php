<?php

namespace App\Actions\Category;

use App\DTOs\Category\CategoryData;
use App\Models\Category;

class CreateCategoryAction
{
    public function execute(CategoryData $data): Category
    {
        return Category::create([
            'name' => $data->name,
            'slug' => $data->slug,
            'parent_id' => $data->parent_id,
        ]);
    }
}
