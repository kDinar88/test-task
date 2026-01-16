<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\VideoPost\StoreVideoPostRequest;
use App\Http\Requests\VideoPost\UpdateVideoPostRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\VideoPostResource;
use App\Models\VideoPost;
use App\Services\VideoPostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoPostController extends Controller
{
    public function __construct(private VideoPostService $videoPostService)
    {
    }

    public function index(): JsonResponse
    {
        $videoPosts = $this->videoPostService->getAllVideoPosts();

        return response()->json([
            'success' => true,
            'data' => VideoPostResource::collection($videoPosts),
            'meta' => [
                'next_cursor' => $videoPosts->nextCursor()?->encode(),
                'prev_cursor' => $videoPosts->previousCursor()?->encode(),
                'per_page' => $videoPosts->perPage(),
            ],
        ]);
    }

    public function store(StoreVideoPostRequest $request): JsonResponse
    {
        $videoPost = $this->videoPostService->createVideoPost($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Video post created successfully',
            'data' => new VideoPostResource($videoPost),
        ], 201);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $videoPost = $this->videoPostService->getVideoPostById($id);

        if (!$videoPost) {
            return response()->json([
                'success' => false,
                'message' => 'Video post not found',
            ], 404);
        }

        $cursor = $request->get('cursor');
        $comments = $videoPost->rootComments()->cursorPaginate(10, ['*'], 'cursor', $cursor);

        return response()->json([
            'success' => true,
            'data' => [
                'video_post' => new VideoPostResource($videoPost),
                'comments' => CommentResource::collection($comments),
                'meta' => [
                    'next_cursor' => $comments->nextCursor()?->encode(),
                    'prev_cursor' => $comments->previousCursor()?->encode(),
                    'per_page' => $comments->perPage(),
                ],
            ],
        ]);
    }

    public function update(UpdateVideoPostRequest $request, VideoPost $videoPost): JsonResponse
    {
        $videoPost = $this->videoPostService->updateVideoPost($videoPost, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Video post updated successfully',
            'data' => new VideoPostResource($videoPost),
        ]);
    }

    public function destroy(VideoPost $videoPost): JsonResponse
    {
        $this->videoPostService->deleteVideoPost($videoPost);

        return response()->json([
            'success' => true,
            'message' => 'Video post deleted successfully',
        ]);
    }
}
