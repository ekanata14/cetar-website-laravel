<?php

namespace App\Observers;

use App\Models\LearningPath;

class CategoryObserver
{
    public function created(LearningPath $path): void
    {
        $this->recount($path);
    }

    public function deleted(LearningPath $path): void
    {
        $this->recount($path);
    }

    public function updated(LearningPath $path): void
    {
        if ($path->wasChanged('category_id')) {
            // Recount both old and new category
            $this->recountById($path->getOriginal('category_id'));
        }
        $this->recount($path);
    }

    private function recount(LearningPath $path): void
    {
        $this->recountById($path->category_id);
    }

    private function recountById(int $categoryId): void
    {
        \App\Models\Category::where('id', $categoryId)->update([
            'total_steps' => LearningPath::where('category_id', $categoryId)->count(),
        ]);
    }
}
