<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();
        if ($request->has('search') && $request->search) {
            // Tìm kiếm theo tên danh mục
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $categories = $query->paginate(10);
        
        return view('admin.categories.index', compact('categories'));
    }
    
   
    public function create()
    {
        return view('admin.categories.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name|max:255',
            'image' => 'nullable|image|max:2048',
        ]);
        
        $imagePath = $request->file('image') ? $request->file('image')->store('categories', 'public') : null;
        
        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'content' => $request->content,
            'image' => $imagePath,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'language' => $request->language,
            'active' => $request->active,
        ]);
        
        return redirect()->route('categories.index')->with('success', 'Danh mục đã được tạo!');
    }
    
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }
    
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
            'image' => 'nullable|image|max:2048',
        ]);
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        } else {
            $imagePath = $category->image;
        }
        
        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'content' => $request->content,
            'image' => $imagePath,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'active' => $request->active,
            'language' => $request->language,
        ]);
        
        return redirect()->route('categories.index')->with('success', 'Danh mục đã được cập nhật!');
    }
    
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Danh mục đã được xóa!');
    }
}