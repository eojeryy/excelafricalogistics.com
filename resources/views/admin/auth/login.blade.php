@extends('layouts.app')

@section('title', 'Admin Login | Excel Logisttics')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <section class="hero">
        <h1>Admin Login</h1>
        <p>Login to access rider assignment and incoming delivery requests.</p>
    </section>

    <section class="page-card" style="max-width: 560px; margin: 0 auto;">
        @if (session('admin_auth_info'))
            <div class="success">{{ session('admin_auth_info') }}</div>
        @endif

        @if ($errors->any())
            <div class="errors">
                <strong>Please fix the following:</strong>
                <ul class="list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="grid">
            @csrf

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600; margin: 0;">
                <input type="checkbox" name="remember" style="width: auto;">
                Keep me signed in
            </label>

            <button class="btn" type="submit">Login</button>
        </form>

        <p class="muted" style="margin-top: 1rem; margin-bottom: 0;">
            No admin account yet?
            <a href="{{ route('admin.register') }}" style="color: #0f62d6; text-decoration: underline;">Register once</a>
        </p>
    </section>
@endsection
