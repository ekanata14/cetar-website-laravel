<?php

namespace App\Enums;

enum ContentType: string
{
    case VideoUrl = 'video_url';
    case Pdf = 'pdf';
    case Word = 'word';
}
