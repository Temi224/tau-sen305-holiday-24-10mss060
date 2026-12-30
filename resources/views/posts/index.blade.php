@extends('layouts.app')

@section('title', 'Stories from the community')

@section('content')
    <section class="hero">
        <p class="eyebrow">The community journal</p>
        <h1>Ideas are better<br>when they're <em>shared.</em></h1>
        <p class="hero-copy">Read thoughtful stories from writers in our community, or add your own voice.</p>
    </section>

    <section class="feed">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Fresh perspectives</p>
                <h2>Latest stories</h2>
            </div>
            <form class="filters" action="{{ route('posts.index') }}" method="GET">
                <label class="sr-only" for="search">Search stories</label>
                <input id="search" name="search" type="search" placeholder="Search stories" value="{{ $filters['search'] ?? '' }}">
                <label class="sr-only" for="category">Filter by category</label>
                <select id="category" name="category">
                    <option value="">All topics</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button class="button button-small" type="submit">Filter</button>
            </form>
        </div>

        @forelse ($posts as $post)
            <article class="story-card">
                <div class="story-meta">
                    <span class="category-pill">{{ $post->category->name }}</span>
                    <span>{{ $post->published_at->format('M j, Y') }}</span>
                </div>
                <h3><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h3>
                <p class="story-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($post->body), 190) }}</p>
                <div class="story-byline">
                    <span>By {{ $post->user->name }}</span>
                    <a class="text-link" href="{{ route('posts.show', $post->slug) }}">Read story <span aria-hidden="true">→</span></a>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3>No stories found</h3>
                <p>Try a different search or topic, or be the first to publish a story.</p>
            </div>
        @endforelse

        <div class="pagination">{{ $posts->links() }}</div>
    </section>
@endsection
