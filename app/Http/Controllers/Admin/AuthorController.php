<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\MusicCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $query = Author::query();
        
        // Tìm kiếm theo tên tác giả
        if ($request->name) {
            $query->where('name', 'like', '%'.$request->name.'%');
        }
        
        // Lọc theo thể loại âm nhạc (music_categories)
       
        if ($request->category_id) {
            $query->whereHas('musicCategories', function ($q) use ($request) {
                $q->where('music_categories.id', $request->category_id);
            });
        }
        
        // Sắp xếp
        if ($request->sort) {
            switch ($request->sort) {
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'view_asc':
                    $query->orderBy('view', 'asc');
                    break;
                case 'view_desc':
                    $query->orderBy('view', 'desc');
                    break;
                case 'stt_asc':
                    $query->orderBy('stt', 'asc');
                    break;
                case 'stt_desc':
                    $query->orderBy('stt', 'desc');
                    break;
            }
        } else {
            $query->orderBy('id', 'desc');
        }
        
        // Lấy danh sách thể loại âm nhạc
        $categories = MusicCategory::where('active', 1)->get();
        
        $authors = $query->paginate(20);
        
        return view('admin.authors.index', compact('authors', 'categories'));
    }
    
    public function create()
    {
        $musicCategories = MusicCategory::where('active', 1)->get();
        return view('admin.authors.create', compact('musicCategories'));
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'wiki_id'     => 'nullable|string|max:255',
            'name'        => 'required|string|max:255',
            'birthday'    => 'nullable|string|max:255',
            'birthplace'  => 'nullable|string|max:255',
            'occupation'  => 'nullable|string|max:255',
            'genre'       => 'nullable|string|max:255',
            'avatar'      => 'nullable|image',
            'content'     => 'nullable|string',
            'youtube'     => 'nullable|string|max:255',
            'facebook'    => 'nullable|string|max:255',
            'view'        => 'nullable|integer',
            'stt'        => 'nullable|integer',
            'active'        => 'nullable|integer',
            'music_categories'   => 'nullable|array',
            'music_categories.*' => 'exists:music_categories,id',
        ]);
        
        // upload avatar
        if ($request->hasFile('avatar')) {
            $file     = $request->file('avatar');
            $filename = time() . '-' . $file->getClientOriginalName();
            
            // Lưu file vào thư mục storage/app/public/musicans
            $file->storeAs('musicans', $filename, 'public');
            
            // Chỉ lưu tên file vào DB
            $data['avatar'] = $filename;
        }
        
        // slug tự sinh nếu chưa có
        $data['slug'] = Str::slug($data['name']);
        
        $author = Author::create($data);
        
        // gắn thể loại nhạc (many-to-many)
        if ($request->has('music_categories')) {
            $author->musicCategories()->sync($request->music_categories);
        }
        
        return redirect()->route('admin.authors.index')
        ->with('success', 'Thêm tác giả thành công');
    }
    
    public function edit(Author $author)
    {
        $musicCategories = MusicCategory::where('active', 1)->get();
        return view('admin.authors.edit', compact('author', 'musicCategories'));
    }
    
    public function update(Request $request, Author $author)
    {
        $data = $request->validate([
            'wiki_id'     => 'nullable|string|max:255',
            'name'        => 'required|string|max:255',
            'birthday'    => 'nullable|string|max:255',
            'birthplace'  => 'nullable|string|max:255',
            'occupation'  => 'nullable|string|max:255',
            'genre'       => 'nullable|string|max:255',
            'avatar'      => 'nullable|image',
            'content'     => 'nullable|string',
            'youtube'     => 'nullable|string|max:255',
            'facebook'    => 'nullable|string|max:255',
            'view'        => 'nullable|integer',
            'stt'        => 'nullable|integer',
            'active'        => 'nullable|integer',
            'music_categories'   => 'nullable|array',
            'music_categories.*' => 'exists:music_categories,id',
        ]);
        
        // upload ảnh
        if ($request->hasFile('avatar')) {
            $file     = $request->file('avatar');
            $filename = time() . '-' . $file->getClientOriginalName();
            
            // Lưu file vào thư mục storage/app/public/musicans
            $file->storeAs('musicans', $filename, 'public');
            
            // Chỉ lưu tên file vào DB
            $data['avatar'] = $filename;
        }
        
        // cập nhật slug nếu đổi tên
        $data['slug'] = Str::slug($data['name']);
        
        $author->update($data);
        
        // update thể loại nhạc
        if ($request->has('music_categories')) {
            $author->musicCategories()->sync($request->music_categories);
        } else {
            $author->musicCategories()->sync([]);
        }
        
        return redirect()->route('admin.authors.index')
        ->with('success', 'Cập nhật tác giả thành công');
    }
    public function sortPage()
    {
        $authors = Author::orderBy('stt')->get();
        return view('admin.authors.sort', compact('authors'));
    }
    
    public function sortSave(Request $request)
    {
        foreach ($request->order as $item) {
            Author::where('id', $item['id'])
            ->update(['stt' => $item['stt']]);
        }
        
        return response()->json(['status' => 'success']);
    }
    
    public function syncGenres()
    {
        $authors = Author::all();
        
        foreach ($authors as $author) {
            
            if (!$author->genre) continue;
            
            // Tách chuỗi "Pop, Ballad" → ["Pop", "Ballad"]
            $genres = array_map('trim', explode(',', $author->genre));
            
            $categoryIds = [];
            
            foreach ($genres as $genreName) {
                
                if ($genreName == '') continue;
                
                // Tìm category theo name
                $category = MusicCategory::firstOrCreate(
                    ['name' => $genreName],
                    ['slug' => Str::slug($genreName), 'active' => 1]
                    );
                
                $categoryIds[] = $category->id;
            }
            
            // Gán vào bảng trung gian
            $author->musicCategories()->syncWithoutDetaching($categoryIds);
        }
        
        return "Đồng bộ xong!";
    }
    
    public function destroy(Author $author)
    {
        $author->delete();
        return back()->with('success', 'Đã xóa tác giả');
    }
}