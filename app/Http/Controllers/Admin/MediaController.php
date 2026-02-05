<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();
        
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        $media = $query->orderBy('orderby')->get();
        $types = [1 => 'Slider', 2 => 'Banner', 3 => 'Đối tác'];
        
        return view('admin.media.index', compact('media', 'types'));
    }

    public function create()
    {
        return view('admin.media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'nullable|string|max:255',
            'link' => 'nullable|string|max:500',
            'content'  => 'nullable|string',
            'type'     => 'required|integer|in:1,2,3',
            'position' => 'nullable|string|max:100',
            'orderby'  => 'nullable|integer',
            'active'   => 'nullable|boolean',
            'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('image')->store('media', 'public');

        Media::create([
            'title'    => $request->title,
            'link'     => $request->link,
            'content'  => $request->content,
            'image'    => $path,
            'type'     => $request->type,
            'position' => $request->position,
            'orderby'  => $request->orderby ?? 0,
            'active'   => $request->has('active') ? 1 : 0,
        ]);

        return redirect()->route('media.index')
            ->with('success', 'Ảnh đã được thêm thành công.');
    }

    public function edit(Media $media)
    {
        return view('admin.media.edit', compact('media'));
    }

    public function update(Request $request, Media $media)
    {
        $request->validate([
            'title'    => 'nullable|string|max:255',
            'link' => 'nullable|string|max:500',
            'content'  => 'nullable|string',
            'type'     => 'required|integer|in:1,2,3',
            'position' => 'nullable|string|max:100',
            'orderby'  => 'nullable|integer',
            'active'   => 'nullable|boolean',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only('title', 'link', 'content', 'type', 'position', 'orderby');
        $data['active'] = $request->has('active') ? 1 : 0;

        if ($request->hasFile('image')) {
            if ($media->image && Storage::disk('public')->exists($media->image)) {
                Storage::disk('public')->delete($media->image);
            }
            $data['image'] = $request->file('image')->store('media', 'public');
        }

        $media->update($data);

        return redirect()->route('media.index')
            ->with('success', 'Ảnh đã được cập nhật.');
    }
    public function editByType($id)
    {
        $media = Media::findOrFail($id);
        $type = $media->type;
        
        $mediaList = Media::where('type', $type)
        ->orderBy('orderby')
        ->get();
        
        return view('admin.media.bulk_edit', compact('mediaList', 'type'));
    }
    
    public function bulkUpdate(Request $request)
    {
        $items = $request->input('items', []);
        
        foreach ($items as $index => $item) {
            $media = Media::find($item['id'] ?? 0);
            if (!$media) continue;
            
            $data = [
                'title' => $item['title'] ?? $media->title,
                'link' => $item['link'] ?? $media->link,
                'content' => $item['content'] ?? $media->content,
                'orderby' => $item['orderby'] ?? $media->orderby,
                'active' => isset($item['active']) && $item['active'] == '1' ? 1 : 0,
                'type' => $item['type'] ?? $media->type,
            ];
            
            // Nếu upload ảnh mới thì lưu file mà không xóa ảnh cũ
            if ($request->hasFile("items.$index.image")) {
                $data['image'] = $request->file("items.$index.image")->store('media', 'public');
            } else {
                $data['image'] = $item['image_old'] ?? $media->image;
            }
            
            $media->update($data);
        }
        
        return redirect()->back()->with('success', 'Cập nhật thành công!');
    }
    public function destroy(Media $media)
    {
        if ($media->image && Storage::disk('public')->exists($media->image)) {
            Storage::disk('public')->delete($media->image);
        }

        $media->delete();

        return redirect()->route('media.index', ['type' => $media->type])
            ->with('success', 'Ảnh đã được xóa.');
    }
}