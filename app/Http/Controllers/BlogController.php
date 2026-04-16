<?php

namespace App\Http\Controllers;

use App\Models\Post;

class BlogController extends Controller
{
    // List all published posts
    public function index()
    {
        $posts = Post::where('status', 'published')
            ->orderByDesc('published_at')
            ->paginate(6);

        return view('blog.index', compact('posts'));
    }

    // Show a single post by slug
    public function show(Post $post)
    {
        abort_if($post->status !== 'published', 404);

        $popularPosts = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'popularPosts'));
    }
}
