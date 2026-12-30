@extends('layouts.app')

@section('title', 'Write a post')

@section('content')
    <section class="form-page">
        <a class="back-link" href="{{ route('posts.mine') }}">← Back to my writing</a>
        <p class="eyebrow">Make something worth sharing</p>
        <h1>Write a post</h1>
        @include('posts._form', ['action' => route('posts.store'), 'method' => 'POST', 'post' => null])
    </section>
@endsection
