<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::published()
            ->latest('published_at')
            ->paginate(9);

        return view('marketing.blog.index', compact('posts'));
    }

    public function show(BlogPost $post): View
    {
        abort_unless($post->published, 404);

        $related = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('marketing.blog.show', compact('post', 'related'));
    }
}
