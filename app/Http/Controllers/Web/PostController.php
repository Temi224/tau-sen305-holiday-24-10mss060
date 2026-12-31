<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostFilterRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(PostFilterRequest $request): View
    {
        $filters = $request->validated();

        $posts = Post::query()
            ->published()
            ->with(['category', 'user'])
            ->when(isset($filters['category']), fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $filters['category']),
            ))
            ->when(isset($filters['search']), fn ($query) => $query->where(
                fn ($searchQuery) => $searchQuery
                    ->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('body', 'like', '%'.$filters['search'].'%'),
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
