@extends('layouts.app')

@section('title', 'Join the community')

@section('content')
    <section class="form-page auth-page">
        <p class="eyebrow">Add your voice</p>
        <h1>Join the community</h1>
        <p class="muted">Create an account to publish stories and join conversations.</p>
        <form class="editor-form" method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" autocomplete="name" value="{{ old('name') }}" required>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" autocomplete="username" maxlength="50" value="{{ old('username') }}" required>
                @error('username')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
            <button class="button" type="submit">Create account</button>
        </form>
        <p class="form-footnote">Already a member? <a class="text-link" href="{{ route('login') }}">Sign in</a></p>
    </section>
@endsection
