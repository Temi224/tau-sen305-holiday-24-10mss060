<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Commonplace') · Commonplace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <nav class="nav container" aria-label="Main navigation">
            <a class="brand" href="{{ route('posts.index') }}">Commonplace<span>.</span></a>
            <div class="nav-links">
                <a href="{{ route('posts.index') }}">Discover</a>
                @auth
                    <a href="{{ route('posts.mine') }}">My writing</a>
                    <a class="button button-small" href="{{ route('posts.create') }}">Write a post</a>
                    <span class="nav-user">{{ auth()->user()->username }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="link-button" type="submit">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                    <a class="button button-small" href="{{ route('register') }}">Join the blog</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="container page">
        @if (session('success'))
            <div class="flash" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">A space for thoughtful stories, shared by everyone.</div>
    </footer>
</body>
</html>
