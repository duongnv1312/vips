<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'content' => 'required'
        ]);
        
        Comment::create([
            'post_id' => $request->post_id,
            'user_id' => auth()->id(),
            'content' => $request->content
        ]);
        
        return redirect()->back()->with('success', 'Bình luận của bạn đã được gửi và chờ duyệt.');
    }
}