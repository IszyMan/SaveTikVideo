<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [

            'posts' => Post::count(),

            'categories' => Category::count(),

            'comments' => Comment::count(),

            'users' => User::count(),

            'latestPosts' => Post::latest()
                ->take(5)
                ->get(),

        ]);
    }
    
    
}