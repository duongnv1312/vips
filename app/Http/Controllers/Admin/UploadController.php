<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UploadController extends Controller
{
    public function uploadImage(Request $request)
    {
        // Kiểm tra có file upload không
        if (!$request->hasFile('file')) {
            return response()->json(['error' => 'Không có file được gửi'], 400);
        }
        
        // Validate file ảnh
        $request->validate([
            'file' => 'image|max:2048', // 2MB max
        ]);
        
        // Lưu file vào thư mục storage/app/public/uploads
        $path = $request->file('file')->store('uploads', 'public');
        
        // Trả về URL file đã upload cho TinyMCE
        return response()->json([
            'location' => asset('storage/' . $path),
        ]);
    }
}