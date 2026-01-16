<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\News;
use App\Models\VideoPost;
use Illuminate\Database\Eloquent\Model;

class CommentService
{
    public function createComment(array $data, int $userId): Comment
    {
        $commentable = $this->resolveCommentable(
            $data['commentable_type'],
            $data['commentable_id']
        );

        if (!$commentable) {
            throw new \Exception('Commentable entity not found.');
        }

        return Comment::create([
            'user_id' => $userId,
            'content' => $data['content'],
            'commentable_type' => get_class($commentable),
            'commentable_id' => $commentable->id,
            'parent_id' => $data['parent_id'] ?? null,
        ]);
    }

    public function updateComment(Comment $comment, array $data): Comment
    {
        $comment->update($data);
        return $comment->fresh(['user', 'replies']);
    }

    public function deleteComment(Comment $comment): bool
    {
        return $comment->delete();
    }

    public function getCommentById(int $id): ?Comment
    {
        return Comment::with(['user', 'replies'])->find($id);
    }

    private function resolveCommentable(string $type, int $id): ?Model
    {
        return match ($type) {
            'news' => News::find($id),
            'video_post' => VideoPost::find($id),
            'comment' => Comment::find($id),
            default => null,
        };
    }
}
