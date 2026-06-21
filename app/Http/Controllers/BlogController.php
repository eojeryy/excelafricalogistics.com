<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->latest()
            ->paginate(9);

        return view('blog.index', [
            'blogs' => $blogs,
        ]);
    }

    public function show(Blog $blog): View
    {
        abort_if(! $blog->is_published, Response::HTTP_NOT_FOUND);

        $relatedBlogs = Blog::query()
            ->where('is_published', true)
            ->whereKeyNot($blog->id)
            ->latest('published_at')
            ->latest()
            ->limit(3)
            ->get();

        return view('blog.show', [
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
        ]);
    }
}
