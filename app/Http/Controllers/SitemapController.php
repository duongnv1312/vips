<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Page;
use App\Models\Category;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
       $posts = Post::where('status', 'published')
             ->latest()
             ->get();
        $pages = Page::all();
        $categories = Category::all();
        
        $staticUrls = [
            'gioi-thieu',
            'lien-he',
            'tu-van-phap-ly',
            'danh-sach-bai-hat',
            'tacgia',
            'cap-phep-online',
        ];
        
        $content = view('sitemap', compact('posts', 'pages','staticUrls','categories'));
        
        return response($content, 200)
        ->header('Content-Type', 'application/xml');
    }
}
