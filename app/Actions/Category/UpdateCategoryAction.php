<?php

namespace App\Actions\Category;

use App\DTOs\Category\CategoryData;
use App\Models\Category;

class UpdateCategoryAction
{
    public function execute(Category $category, CategoryData $data): bool
    {
        return $category->update([
            'name' => $data->name,
            'slug' => $data->slug,
            'parent_id' => $data->parent_id,
        ]);
    }
}
