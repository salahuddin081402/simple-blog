<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function show(string $slug)
    {
        $post = Post::with(['category', 'user'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $moreFromCategory = Post::published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('posts.show', compact('post', 'moreFromCategory'));
    }
}
