<?php

namespace App\Services;

use App\Models\News;
use Illuminate\Pagination\CursorPaginator;

class NewsService
{
    public function getAllNews(): CursorPaginator
    {
        return News::latest()->cursorPaginate(15);
    }

    public function createNews(array $data): News
    {
        return News::create($data);
    }

    public function getNewsById(int $id): ?News
    {
        return News::with(['rootComments'])->find($id);
    }

    public function updateNews(News $news, array $data): News
    {
        $news->update($data);
        return $news->fresh();
    }

    public function deleteNews(News $news): bool
    {
        return $news->delete();
    }
}
