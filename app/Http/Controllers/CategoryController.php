<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($category)
    {
        $posts = \App\Models\Post::where('category_id', $category->id)->where('status', 'published')->where('active', 1)->paginate(12);
        
        $latestPosts = \App\Models\Post::where('active', 1)->latest()->take(10)->get();
        $settings = \App\Models\Setting::first();
        return view('categories', compact('category', 'posts','latestPosts','settings'));
    }
}