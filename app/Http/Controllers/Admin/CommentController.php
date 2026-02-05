<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::latest()->paginate(10);
        return view('admin.comments.index', compact('comments'));
    }
    
    public function show($id)
    {
        $comment = Comment::findOrFail($id);
        return view('admin.comments.show', compact('comment'));
    }
    
    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $comment->active = $request->input('active', 0);
        $comment->save();
        
        return back()->with('success', 'Cập nhật trạng thái thành công!');
    }
    
    public function destroy($id)
    {
        Comment::findOrFail($id)->delete();
        return redirect()->route('admin.comments.index')->with('success', 'Xóa bình luận thành công!');
    }
}