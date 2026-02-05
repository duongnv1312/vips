<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use App\Models\SeoScore;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('seoScore')->where('active', 1);
        
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('slug') && $request->slug) {
            $slug = parse_url($request->slug, PHP_URL_PATH); // Lấy phần path
            $slug = ltrim($slug, '/'); // Xoá dấu '/' đầu nếu có
            $query->where('slug', 'like', '%' . $slug . '%');
        }
        
        $query->orderBy('id', 'desc');
        $posts = $query->paginate(10);
        
        return view('admin.posts.index', compact('posts'));
    }
    
    public function create()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);
        
        $imagePath = $request->file('image') ? $request->file('image')->store('posts', 'public') : null;
        
        $post = Post::create([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->slug),
            'excerpt' => Str::limit(strip_tags($request->content), 200),
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $request->status,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'active' => $request->active ?? 1,
            'userid' => auth()->id(),
        ]);
        
        SeoScore::updateOrCreate(
            ['post_id' => $post->id],
            ['score' => $request->seo_score]
        );
        
        return redirect()->route('posts.index')->with('success', 'Bài viết đã được tạo!');
    }
    
    public function edit(Post $post)
    {
        $categories = Category::all();
        $seo_score = \App\Models\SeoScore::where('post_id', $post->id)->value('score');
        return view('admin.posts.edit', compact('post', 'categories', 'seo_score'));
    }
    
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
            'meta_title' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        } else {
            $imagePath = $post->image;
        }
        
        $post->update([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'slug' => Str::slug($request->slug),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => $request->status,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'active' => $request->active ?? 1,
        ]);
        
        SeoScore::updateOrCreate(
            ['post_id' => $post->id],
            ['score' => $request->seo_score]
        );
        
        return redirect()->route('posts.index')->with('success', 'Bài viết đã được cập nhật!');
    }
	public function checkSlug(Request $request)
{
    $title = $request->query('title');
    $id = $request->query('id'); // ID bài viết hiện tại nếu có

    $slug = \Illuminate\Support\Str::slug($title);

    $query = \App\Models\Post::where('slug', $slug);
    if ($id) {
        $query->where('id', '!=', $id); // Bỏ qua bài viết hiện tại
    }

    $exists = $query->exists();

    return response()->json([
        'slug' => $slug,
        'exists' => $exists
    ]);
}

    public function destroy(Post $post)
    {
        $post->active = 0;
        $post->save();
        
        return redirect()->route('posts.index')->with('success', 'Xóa bài viết thành công!');
    }
    
    
}