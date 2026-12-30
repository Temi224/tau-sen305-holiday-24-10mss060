<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless(
            $post->status === 'published' && $post->published_at !== null && $post->published_at->isPast(),
            404,
        );

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return to_route('posts.show', $post->slug)
            ->with('success', 'Your comment has been added.')
            ->withFragment('comments');
    }

    public function destroy(Post $post, Comment $comment): RedirectResponse
    {
        $comment = $post->comments()->findOrFail($comment->id);
        $this->authorize('delete', $comment);
        $comment->delete();

        return to_route('posts.show', $post->slug)
            ->with('success', 'Your comment has been deleted.')
            ->withFragment('comments');
    }
}
