@extends('layouts.app')

@section('title', 'Admin Register | Excel Logisttics')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <section class="hero">
        <h1>One-Time Admin Registration</h1>
        <p>Create the first admin account for Excel Logisttics. After this, registration closes and admin login is required.</p>
    </section>

    <section class="page-card" style="max-width: 560px; margin: 0 auto;">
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

        <form method="POST" action="{{ route('admin.register.submit') }}" class="grid">
            @csrf

            <div>
                <label for="name">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="grid grid-2">
                <div>
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>

                <div>
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div>
            </div>

            <button class="btn" type="submit">Create Admin Account</button>
        </form>

        <p class="muted" style="margin-top: 1rem; margin-bottom: 0;">
            Already have admin access?
            <a href="{{ route('admin.login') }}" style="color: #0f62d6; text-decoration: underline;">Login</a>
        </p>
    </section>
@endsection
