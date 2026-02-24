<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Filament\Resources\Blogs\ArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;
}
