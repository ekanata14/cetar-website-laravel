<?php

namespace App\Actions\Content;

use App\DTOs\Content\ContentData;
use App\Models\Content;
use Illuminate\Http\UploadedFile;

class CreateContentAction
{
    public function execute(ContentData $data): Content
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
            $attributes['source_url'] = $data->file_upload->store('content-files', 'public');
        }

        return Content::create($attributes);
    }
}
