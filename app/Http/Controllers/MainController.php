<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class MainController extends Controller
{
    public function index()
    {
        $articles = Post::with(['category', 'user'])
            ->withCount('comments')
            ->limit(3)
            ->orderByDesc('id')
            ->get();
        $categories = Category::limit(5)->get();
        $postsCount = Post::count();
        $categoriesCount = Category::count();
        $commentsCount = Comment::count();

        return view('public.index', compact(
            'articles',
            'categories',
            'postsCount',
            'categoriesCount',
            'commentsCount'
        ));
    }

    public function articles()
    {
        $articles = Post::with(['category', 'user'])
            ->withCount('comments')
            ->limit(10)
            ->orderByDesc('id')
            ->get();
        $categories = Category::withCount('posts')->get();
        $popularArticles = Post::with('category')
            ->withCount('comments')
            ->orderByDesc('comments_count')
            ->limit(5)
            ->get();
        $postsCount = Post::count();
        $categoriesCount = Category::count();

        return view('public.articles', compact(
            'articles',
            'categories',
            'popularArticles',
            'postsCount',
            'categoriesCount'
        ));
    }

    public function article(string $slug)
    {
        $article = Post::with(['category', 'user', 'comments.user'])
            ->withCount('comments')
            ->where('slug', $slug)
            ->firstOrFail();
        $recentArticles = Post::with('category')
            ->where('id', '!=', $article->id)
            ->limit(3)
            ->orderByDesc('id')
            ->get();
        $categories = Category::withCount('posts')->get();

        return view('public.article', compact('article', 'recentArticles', 'categories'));
    }

    public function categories()
    {
        $categories = Category::withCount('posts')->get();

        return view('public.categories', compact('categories'));
    }

    public function about()
    {
        $postsCount = Post::count();
        $categoriesCount = Category::count();
        $usersCount = User::count();
        $commentsCount = Comment::count();
        $users = User::withCount('posts')->get();

        return view('public.about', compact(
            'postsCount',
            'categoriesCount',
            'usersCount',
            'commentsCount',
            'users'
        ));
    }
}
