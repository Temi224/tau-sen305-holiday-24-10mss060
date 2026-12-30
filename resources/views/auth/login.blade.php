@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
    <section class="form-page auth-page">
        <p class="eyebrow">Welcome back</p>
        <h1>Sign in</h1>
        <p class="muted">Pick up where you left off.</p>
        <form class="editor-form" method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required autofocus>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <label class="check-field"><input name="remember" type="checkbox" value="1"> Keep me signed in</label>
            <button class="button" type="submit">Sign in</button>
        </form>
        <p class="form-footnote">New here? <a class="text-link" href="{{ route('register') }}">Create an account</a></p>
    </section>
@endsection
