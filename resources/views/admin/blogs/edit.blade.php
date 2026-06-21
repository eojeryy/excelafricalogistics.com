@extends('layouts.app')

@section('title', 'Edit Blog | Excel Logisttics')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <section class="hero">
        <h1>Edit Blog Post</h1>
        <p>Update your blog content and publishing state.</p>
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

        <form method="POST" action="{{ route('admin.blogs.update', $blog) }}" enctype="multipart/form-data" class="grid">
            @csrf
            @method('PUT')

            <div>
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $blog->title) }}" required>
            </div>

            <div>
                <label for="excerpt">Short excerpt</label>
                <textarea id="excerpt" name="excerpt" style="min-height: 90px;">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>

            <div>
                <label for="content">Content</label>
                <textarea id="content" name="content" style="min-height: 220px;" required>{{ old('content', $blog->content) }}</textarea>
            </div>

            @if ($blog->image_path)
                <div>
                    <img src="{{ asset('storage/'.$blog->image_path) }}" alt="{{ $blog->title }}" style="max-width: 260px; border-radius: 10px; border: 1px solid var(--border);">
                </div>
                <label style="display: flex; align-items: center; gap: 0.5rem; margin: 0; font-weight: 600;">
                    <input type="checkbox" name="remove_image" value="1" style="width: auto;">
                    Remove current image
                </label>
            @endif

            <div>
                <label for="image">Replace image</label>
                <input id="image" type="file" name="image" accept="image/*">
            </div>

            <label style="display: flex; align-items: center; gap: 0.5rem; margin: 0; font-weight: 600;">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }} style="width: auto;">
                Published
            </label>

            <div style="display: flex; gap: 0.7rem; flex-wrap: wrap;">
                <button class="btn" type="submit">Update Blog</button>
                <a class="btn" href="{{ route('admin.blogs.index') }}" style="background: #5f7291;">Cancel</a>
            </div>
        </form>
    </section>
@endsection
