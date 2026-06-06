<?php

namespace App\DTOs\Content;

class ContentData
{
    public function __construct(
        public string $title,
        public int $category_id,
        public string $type,
        public ?string $source_url = null,
        public mixed $file_upload = null,
        public bool $is_free_trial = false,
    ) {}
}
