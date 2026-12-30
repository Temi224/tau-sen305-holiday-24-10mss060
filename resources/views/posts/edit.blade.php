@extends('layouts.app')

@section('title', 'Edit post')

@section('content')
    <section class="form-page">
        <a class="back-link" href="{{ route('posts.mine') }}">← Back to my writing</a>
        <p class="eyebrow">Your story, your way</p>
        <h1>Edit post</h1>
        @include('posts._form', ['action' => route('posts.update', $post), 'method' => 'PATCH', 'post' => $post])
    </section>
@endsection
