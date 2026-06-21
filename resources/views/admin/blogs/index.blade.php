@extends('layouts.app')

@section('title', 'Manage Blogs | Excel Logisttics')
@section('meta_robots', 'noindex,nofollow')

@section('content')
    <section class="hero">
        <h1>Manage Blog Posts</h1>
        <p>Upload, edit, and delete blog content from the admin panel.</p>
    </section>

    @if (session('admin_success'))
        <div class="success">{{ session('admin_success') }}</div>
    @endif

    <section class="page-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.8rem; margin-bottom: 0.9rem;">
            <h2 style="margin: 0;">All Blog Posts</h2>
            <a class="btn" href="{{ route('admin.blogs.create') }}">Upload New Blog</a>
        </div>

        @if ($blogs->isEmpty())
            <p class="muted">No blog post yet.</p>
        @else
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 860px;">
                    <thead>
                        <tr>
                            <th style="text-align: left; padding: 0.65rem; border-bottom: 1px solid var(--border);">Title</th>
                            <th style="text-align: left; padding: 0.65rem; border-bottom: 1px solid var(--border);">Status</th>
                            <th style="text-align: left; padding: 0.65rem; border-bottom: 1px solid var(--border);">Published</th>
                            <th style="text-align: left; padding: 0.65rem; border-bottom: 1px solid var(--border);">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $blog)
                            <tr>
                                <td style="padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    <strong>{{ $blog->title }}</strong><br>
                                    <small class="muted">/{{ $blog->slug }}</small>
                                </td>
                                <td style="padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    {{ $blog->is_published ? 'Published' : 'Draft' }}
                                </td>
                                <td style="padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    {{ $blog->published_at ? $blog->published_at->format('M d, Y') : '-' }}
                                </td>
                                <td style="padding: 0.75rem; border-bottom: 1px solid #edf2fb;">
                                    <a href="{{ route('blog.show', $blog) }}" style="margin-right: 0.5rem;">View</a>
                                    <a href="{{ route('admin.blogs.edit', $blog) }}" style="margin-right: 0.5rem;">Edit</a>
                                    <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" style="display: inline;" onsubmit="return confirm('Delete this blog post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="border: 0; background: transparent; color: #a20c2e; font: inherit; cursor: pointer; padding: 0;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1rem;">{{ $blogs->links() }}</div>
        @endif
    </section>
@endsection
