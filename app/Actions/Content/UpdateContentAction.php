<?php

namespace App\Actions\Content;

use App\DTOs\Content\ContentData;
use App\Models\Content;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateContentAction
{
    public function execute(Content $content, ContentData $data): bool
    {
        $attributes = [
            'title' => $data->title,
            'category_id' => $data->category_id,
            'type' => $data->type,
            'is_free_trial' => $data->is_free_trial,
        ];

        if ($data->type === 'video_url') {
            $attributes['source_url'] = $data->source_url;
        } elseif ($data->file_upload instanceof UploadedFile) {
            if ($content->source_url && ! str_starts_with($content->source_url, 'http')) {
                Storage::disk('public')->delete($content->source_url);
            }
            $attributes['source_url'] = $data->file_upload->store('content-files', 'public');
        } else {
            $attributes['source_url'] = $content->source_url;
        }

        return $content->update($attributes);
    }
}
