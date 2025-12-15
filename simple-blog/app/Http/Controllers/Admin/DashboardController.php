<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = Category::count();
        $totalPosts      = Post::count();

        return view('admin.dashboard', compact('totalCategories', 'totalPosts'));
    }
}
