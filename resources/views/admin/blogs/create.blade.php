@extends('layouts.app')

@section('title', 'Upload Blog | Excel Logisttics')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <section class="hero">
        <h1>Upload New Blog Post</h1>
        <p>Create and publish new content for your audience.</p>
    </section>

    <section class="page-card">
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

        <form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data" class="grid">
            @csrf

            <div>
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required>
            </div>

            <div>
                <label for="excerpt">Short excerpt</label>
                <textarea id="excerpt" name="excerpt" style="min-height: 90px;">{{ old('excerpt') }}</textarea>
            </div>

            <div>
                <label for="content">Content</label>
                <textarea id="content" name="content" style="min-height: 220px;" required>{{ old('content') }}</textarea>
            </div>

            <div>
                <label for="image">Featured image</label>
                <input id="image" type="file" name="image" accept="image/*">
            </div>

            <label style="display: flex; align-items: center; gap: 0.5rem; margin: 0; font-weight: 600;">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', '1') ? 'checked' : '' }} style="width: auto;">
                Publish immediately
            </label>

            <div style="display: flex; gap: 0.7rem; flex-wrap: wrap;">
                <button class="btn" type="submit">Save Blog</button>
                <a class="btn" href="{{ route('admin.blogs.index') }}" style="background: #5f7291;">Cancel</a>
            </div>
        </form>
    </section>
@endsection
