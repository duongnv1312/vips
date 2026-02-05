<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $query = Page::query();
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('template')) {
            $query->where('template', $request->template);
        }
        if ($request->filled('language')) {
            $query->where('language', $request->language);
        }
        
        $pages = $query->paginate(40);
        return view('admin.pages.index', compact('pages'));
    }
    
    
    public function create()
    {
        return view('admin.pages.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:pages,title',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        $imagePath = $request->file('image') ? $request->file('image')->store('pages', 'public') : null;
        
        Page::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
            'template' => $request->template,
            'language' => $request->language,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'status' => $request->status ?? 1,
            'userid' => auth()->id(),
            'image' => $imagePath,
        ]);
        
        return redirect()->route('pages.index')->with('success', 'Trang đã được tạo thành công!');
    }
    
    public function edit(Page $page)
    {
        $sections = PageSection::where('page_id', $page->id)->get()->keyBy('section');
        return view("admin.pages.edit", compact('page', 'sections'));
    }
    
    public function update(Request $request, Page $page)
    {
        // Validate cơ bản cho trang
        $request->validate([
            'title' => 'required|unique:pages,title,' . $page->id,
            'slug' => 'required|unique:pages,slug,' . $page->id,
            // Bạn có thể thêm validate cho các trường khác nếu cần
        ]);
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('pages', 'public');
        } else {
            $imagePath = $page->image;
        }
        
        // Cập nhật thông tin page chính
        $page->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'template' => $request->template,
            'language' => $request->language,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'status' => $request->status ?? 1,
            'image' => $imagePath,
        ]);
        
        $sectionsData = $request->input('sections', []);
        $files = $request->file('sections', []);
        
        foreach ($sectionsData as $section => $sectionData) {
            if (isset($sectionData['items'])) {
                // Reset index để liên tục từ 0, 1, 2,...
                $items = array_values($sectionData['items']);
                
                foreach ($items as $index => &$item) {
                    // Xử lý file ảnh
                    if (isset($files[$section]['items'][$index]['image']) && $files[$section]['items'][$index]['image']->isValid()) {
                        $path = $files[$section]['items'][$index]['image']->store("uploads/pages", 'public');
                        $item['image'] = 'storage/' . $path;  // Thêm storage/ vào đường dẫn
                    } else {
                        // Ảnh cũ có thể đã có hoặc chưa có tiền tố storage/
                        $oldImage = $item['image_old'] ?? null;
                        if ($oldImage && !str_starts_with($oldImage, 'storage/')) {
                            $oldImage = 'storage/' . $oldImage;
                        }
                        $item['image'] = $oldImage;
                    }
                    unset($item['image_old']);
                }
                
                $sectionsData[$section]['items'] = $items; // gán lại mảng đã reset index
            }
            
            // Lưu lại dữ liệu section
            PageSection::updateOrCreate(
                ['page_id' => $page->id, 'section' => $section],
                ['data' => $sectionsData[$section], 'active' => 1]
                );
        }
        
        // Xử lý riêng phần intro (không có items)
        if (isset($sectionsData['intro'])) {
            if (isset($files['intro']['image']) && $files['intro']['image']->isValid()) {
                $path = $files['intro']['image']->store("uploads/pages", 'public');
                $sectionsData['intro']['image'] = 'storage/' . $path;
            } else {
                $oldImage = $sectionsData['intro']['image_old'] ?? null;
                if ($oldImage && !str_starts_with($oldImage, 'storage/')) {
                    $oldImage = 'storage/' . $oldImage;
                }
                $sectionsData['intro']['image'] = $oldImage;
            }
            unset($sectionsData['intro']['image_old']);
            
            PageSection::updateOrCreate(
                ['page_id' => $page->id, 'section' => 'intro'],
                ['data' => $sectionsData['intro'], 'active' => 1]
                );
        }
        return redirect()->back()->with('success', 'Trang và các phần đã được cập nhật thành công.');
        
    }
    
    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'Trang đã bị xóa!');
    }
}