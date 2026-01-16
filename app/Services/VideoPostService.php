<?php

namespace App\Services;

use App\Models\VideoPost;
use Illuminate\Pagination\CursorPaginator;

class VideoPostService
{
    public function getAllVideoPosts(): CursorPaginator
    {
        return VideoPost::latest()->cursorPaginate(15);
    }

    public function createVideoPost(array $data): VideoPost
    {
        return VideoPost::create($data);
    }

    public function getVideoPostById(int $id): ?VideoPost
    {
        return VideoPost::with(['rootComments'])->find($id);
    }

    public function updateVideoPost(VideoPost $videoPost, array $data): VideoPost
    {
        $videoPost->update($data);
        return $videoPost->fresh();
    }

    public function deleteVideoPost(VideoPost $videoPost): bool
    {
        return $videoPost->delete();
    }
}
