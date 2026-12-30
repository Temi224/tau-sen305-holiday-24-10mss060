<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'category' => ['sometimes', 'string', 'max:255'],
            'search' => ['sometimes', 'string', 'max:100'],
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
            ->paginate(8)
            ->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless(
            $post->status === 'published' && $post->published_at !== null && $post->published_at->isPast(),
            404,
        );

        return view('posts.show', [
            'post' => $post->load(['category', 'user', 'comments.user']),
        ]);
    }

    public function mine(Request $request): View
    {
        $posts = $request->user()->posts()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('posts.mine', ['posts' => $posts]);
    }

    public function create(): View
    {
        return view('posts.create', ['categories' => Category::query()->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'body' => ['required', 'string', 'min:10', 'max:20000'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $validated['slug'] = Post::generateUniqueSlug($validated['title']);
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;
        $post = $request->user()->posts()->create($validated);

        return to_route('posts.edit', $post)->with('success', 'Your post has been saved.');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'body' => ['required', 'string', 'min:10', 'max:20000'],
            'status' => ['required', 'in:draft,published'],
        ]);

        if ($validated['title'] !== $post->title) {
            $validated['slug'] = Post::generateUniqueSlug($validated['title'], $post->id);
        }

        $validated['published_at'] = $validated['status'] === 'published'
            ? ($post->published_at ?? now())
            : null;

        $post->update($validated);

        return to_route('posts.edit', $post)->with('success', 'Your changes have been saved.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);
        $post->delete();

        return to_route('posts.mine')->with('success', 'Your post has been deleted.');
    }
}
