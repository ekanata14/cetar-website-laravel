<?php

namespace App\Actions\Category;

use App\Models\Category;

class DeleteCategoryAction
{
    public function execute(Category $category): void
    {
        if ($category->children()->exists()) {
            throw new \Exception('Cannot delete a category that has subcategories.');
        }

        $category->delete();
    }
}
