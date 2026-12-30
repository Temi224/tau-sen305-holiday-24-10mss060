@extends('layouts.app')

@section('title', 'My writing')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">Your workspace</p>
            <h1>My writing</h1>
        </div>
        <a class="button" href="{{ route('posts.create') }}">Write a post</a>
    </section>

    <div class="owned-posts">
        @forelse ($posts as $post)
            <article class="owned-post">
                <div>
                    <div class="story-meta">
                        <span class="category-pill">{{ $post->category->name }}</span>
                        <span class="status-pill status-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                    </div>
                    <h2>{{ $post->title }}</h2>
                    <p class="muted">{{ $post->updated_at->format('M j, Y') }}</p>
                </div>
                <div class="owned-actions">
                    @if ($post->status === 'published')
                        <a class="text-link" href="{{ route('posts.show', $post->slug) }}">View</a>
                    @endif
                    <a class="text-link" href="{{ route('posts.edit', $post) }}">Edit</a>
                    <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                        @csrf
                        @method('DELETE')
                        <button class="link-button danger-link" type="submit">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h2>Your first story starts here</h2>
                <p>Draft a post and publish it whenever you are ready.</p>
                <a class="button" href="{{ route('posts.create') }}">Create your first post</a>
            </div>
        @endforelse
    </div>
    <div class="pagination">{{ $posts->links() }}</div>
@endsection
