<?php

namespace App\Actions\Admin;

use App\Models\LearningPath;
use Illuminate\Support\Facades\DB;

class ReorderLearningPaths
{
    /**
     * @param  array<int, int>  $orderedIds  [id => new_order, ...]
     */
    public function execute(array $orderedIds): void
    {
        DB::transaction(function () use ($orderedIds): void {
            foreach ($orderedIds as $id => $order) {
                LearningPath::where('id', $id)->update(['order' => $order]);
            }
        });
    }
}
