<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'category' => ['sometimes', 'string', 'max:255'],
            'search' => ['sometimes', 'string', 'max:100'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $posts = Post::query()
            ->published()
            ->with(['category', 'user'])
            ->when($filters['category'] ?? null, fn ($query, $slug) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $slug),
            ))
            ->when($filters['search'] ?? null, fn ($query, $term) => $query->where(
                fn ($searchQuery) => $searchQuery
                    ->where('title', 'like', '%'.$term.'%')
                    ->orWhere('body', 'like', '%'.$term.'%'),
            ))
            ->latest('published_at')
            ->paginate($filters['per_page'] ?? 10)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(int $post): PostResource
    {
        $post = Post::query()
            ->published()
            ->with(['category', 'user', 'comments.user'])
            ->findOrFail($post);

        return PostResource::make($post);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'body' => ['required', 'string', 'min:10'],
            'status' => ['sometimes', 'in:draft,published'],
        ]);

        $status = $validated['status'] ?? 'draft';
        $post = $request->user()->posts()->create([
            ...$validated,
            'slug' => Post::generateUniqueSlug($validated['title']),
            'status' => $status,
            'published_at' => $status === 'published' ? now() : null,
        ]);

        return PostResource::make($post->load(['category', 'user']))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Post $post): PostResource
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'title' => ['sometimes', 'required', 'string', 'min:3', 'max:255'],
            'body' => ['sometimes', 'required', 'string', 'min:10'],
            'status' => ['sometimes', 'required', 'in:draft,published'],
        ]);

        if (isset($validated['title']) && $validated['title'] !== $post->title) {
            $validated['slug'] = Post::generateUniqueSlug($validated['title'], $post->id);
        }

        $status = $validated['status'] ?? $post->status;
        $validated['published_at'] = $status === 'published'
            ? ($post->published_at ?? now())
            : null;

        $post->update($validated);

        return PostResource::make($post->load(['category', 'user']));
    }

    public function destroy(Post $post): Response
    {
        $this->authorize('delete', $post);
        $post->delete();

        return response()->noContent();
    }
}
