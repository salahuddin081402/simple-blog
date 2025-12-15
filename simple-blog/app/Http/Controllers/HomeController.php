<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Post::with(['category', 'user'])
            ->published()
            ->latest('published_at')
            ->first();

        $recentPosts = Post::with('category')
            ->published()
            ->when($featured, fn ($q) => $q->where('id', '!=', $featured->id))
            ->latest('published_at')
            ->take(8)
            ->get();

        $categories = Category::withCount([
            'posts' => fn ($q) => $q->published(),
        ])->orderBy('name')->get();

        return view('home', compact('featured', 'recentPosts', 'categories'));
    }
}
