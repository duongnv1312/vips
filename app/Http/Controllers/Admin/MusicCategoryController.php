<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MusicCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MusicCategoryController extends Controller
{
    public function index()
    {
        $categories = MusicCategory::orderBy('id', 'DESC')->paginate(20);
        return view('admin.music_categories.index', compact('categories'));
    }
    
    public function create()
    {
        return view('admin.music_categories.create');
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'active'      => 'nullable|boolean',
        ]);
        
        $data['slug'] = Str::slug($request->name);
        
        MusicCategory::create($data);
        
        return redirect()->route('admin.music_categories.index')
        ->with('success', 'Thêm thể loại âm nhạc thành công');
    }
    
    public function edit(MusicCategory $music_category)
    {
        return view('admin.music_categories.edit', compact('music_category'));
    }
    
    public function update(Request $request, MusicCategory $music_category)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'active'      => 'nullable|boolean',
        ]);
        
        $data['slug'] = Str::slug($request->name);
        
        $music_category->update($data);
        
        return redirect()->route('admin.music_categories.index')
        ->with('success', 'Cập nhật thành công');
    }
    
    public function destroy(MusicCategory $music_category)
    {
        $music_category->delete();
        
        return back()->with('success', 'Đã xóa thể loại âm nhạc');
    }
}