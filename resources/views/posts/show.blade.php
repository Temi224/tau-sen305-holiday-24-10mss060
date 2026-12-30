@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="article">
        <a class="back-link" href="{{ route('posts.index') }}">← Back to stories</a>
        <header class="article-header">
            <span class="category-pill">{{ $post->category->name }}</span>
            <h1>{{ $post->title }}</h1>
            <div class="article-byline">
                <span>By {{ $post->user->name }}</span>
                <span>{{ $post->published_at->format('F j, Y') }}</span>
            </div>
        </header>

        <div class="article-body">{{ $post->body }}</div>

        @auth
            @if (auth()->id() === $post->user_id)
                <a class="button button-outline" href="{{ route('posts.edit', $post) }}">Edit your post</a>
            @endif
        @endauth
    </article>

    <section class="comments" id="comments">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Keep the conversation going</p>
                <h2>Comments <span class="count">{{ $post->comments->count() }}</span></h2>
            </div>
        </div>

        @auth
            <form class="comment-form" method="POST" action="{{ route('comments.store', $post) }}">
                @csrf
                <label for="comment-body">Add your thoughts</label>
                <textarea id="comment-body" name="body" rows="3" maxlength="5000" required>{{ old('body') }}</textarea>
                @error('body')<p class="field-error">{{ $message }}</p>@enderror
                <button class="button" type="submit">Post comment</button>
            </form>
        @else
            <p class="muted">Please <a class="text-link" href="{{ route('login') }}">sign in</a> to join the conversation.</p>
        @endauth

        <div class="comment-list">
            @forelse ($post->comments as $comment)
                <article class="comment">
                    <div class="comment-heading">
                        <strong>{{ $comment->user->name }}</strong>
                        <time datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
                    </div>
                    <p>{{ $comment->body }}</p>
                    @auth
                        @if (auth()->id() === $comment->user_id)
                            <form method="POST" action="{{ route('comments.destroy', [$post, $comment]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="link-button danger-link" type="submit">Delete comment</button>
                            </form>
                        @endif
                    @endauth
                </article>
            @empty
                <p class="muted">No comments yet. Start the conversation.</p>
            @endforelse
        </div>
    </section>
@endsection
