<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageSectionController extends Controller
{
    public function edit(Page $page)
    {
        // Lấy tất cả section của page, key theo section name
        $sections = $page->sections->keyBy('section');
        
        return view('admin.pages.sections.edit', compact('page', 'sections'));
    }
    
    public function update(Request $request, Page $page)
    {
        $data = $request->sections ?? [];
        
        // Xử lý upload ảnh cho các section (ví dụ: intro, box2col)
        if ($request->hasFile('intro_image')) {
            $path = $request->file('intro_image')->store('sections', 'public');
            $data['intro']['image'] = $path;
        }
        
        if ($request->hasFile('box2col_left_image')) {
            $path = $request->file('box2col_left_image')->store('sections', 'public');
            $data['box2col']['left_image'] = $path;
        }
        
        if ($request->hasFile('box2col_right_image')) {
            $path = $request->file('box2col_right_image')->store('sections', 'public');
            $data['box2col']['right_image'] = $path;
        }
        
        // Lưu từng section
        foreach ($data as $section => $sectionData) {
            PageSection::updateOrCreate(
                ['page_id' => $page->id, 'section' => $section],
                ['data' => $sectionData]
                );
        }
        
        return redirect()->back()->with('success', 'Đã lưu nội dung trang.');
    }
}