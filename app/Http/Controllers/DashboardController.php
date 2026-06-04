<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $postsCount = Post::count();
        $commentsCount = Comment::count();
        $usersCount = User::count();
        $categoriesCount = Category::count();
        $articles = Post::with(['category', 'user'])
            ->limit(7)
            ->orderByDesc('id')
            ->get();

        return view('dashboard.index', compact(
            'postsCount',
            'commentsCount',
            'usersCount',
            'categoriesCount',
            'articles'
        ));
    }

    public function articles()
    {
        $articles = Post::with(['category', 'user'])
            ->limit(10)
            ->orderByDesc('id')
            ->get();
        $categories = Category::all();
        $users = User::all();

        return view('dashboard.articles', compact('articles', 'categories', 'users'));
    }

    public function categories()
    {
        $categories = Category::withCount('posts')->get();

        return view('dashboard.categories', compact('categories'));
    }

    public function users()
    {
        $users = User::all();

        return view('dashboard.users', compact('users'));
    }

    public function comments()
    {
        $comments = Comment::with(['user', 'post'])
            ->orderByDesc('id')
            ->get();
        $commentsCount = Comment::count();
        $articles = Post::all();

        return view('dashboard.comments', compact('comments', 'commentsCount', 'articles'));
    }

    public function settings()
    {
        return view('dashboard.settings');
    }
}
