<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\News\StoreNewsRequest;
use App\Http\Requests\News\UpdateNewsRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\NewsResource;
use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(private NewsService $newsService)
    {
    }

    public function index(): JsonResponse
    {
        $news = $this->newsService->getAllNews();

        return response()->json([
            'success' => true,
            'data' => NewsResource::collection($news),
            'meta' => [
                'next_cursor' => $news->nextCursor()?->encode(),
                'prev_cursor' => $news->previousCursor()?->encode(),
                'per_page' => $news->perPage(),
            ],
        ]);
    }

    public function store(StoreNewsRequest $request): JsonResponse
    {
        $news = $this->newsService->createNews($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'News created successfully',
            'data' => new NewsResource($news),
        ], 201);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $news = $this->newsService->getNewsById($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'News not found',
            ], 404);
        }

        $cursor = $request->get('cursor');
        $comments = $news->rootComments()->cursorPaginate(10, ['*'], 'cursor', $cursor);

        return response()->json([
            'success' => true,
            'data' => [
                'news' => new NewsResource($news),
                'comments' => CommentResource::collection($comments),
                'meta' => [
                    'next_cursor' => $comments->nextCursor()?->encode(),
                    'prev_cursor' => $comments->previousCursor()?->encode(),
                    'per_page' => $comments->perPage(),
                ],
            ],
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news): JsonResponse
    {
        $news = $this->newsService->updateNews($news, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'News updated successfully',
            'data' => new NewsResource($news),
        ]);
    }

    public function destroy(News $news): JsonResponse
    {
        $this->newsService->deleteNews($news);

        return response()->json([
            'success' => true,
            'message' => 'News deleted successfully',
        ]);
    }
}
