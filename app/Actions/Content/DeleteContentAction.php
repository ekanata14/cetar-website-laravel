<?php

namespace App\Actions\Content;

use App\Models\Content;
use Illuminate\Support\Facades\Storage;

class DeleteContentAction
{
    public function execute(Content $content): void
    {
        if ($content->source_url && ! str_starts_with($content->source_url, 'http')) {
            Storage::disk('public')->delete($content->source_url);
        }

        $content->delete();
    }
}
