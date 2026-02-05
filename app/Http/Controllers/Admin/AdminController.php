<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Contact;
use App\Models\Comment;
use App\Models\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Thống kê cơ bản
        $postCount = Post::count();
        $commentCount = Comment::count();
        
        // Thống kê liên hệ (Chưa xử lý và Đã xử lý)
        $pendingContacts = Contact::where('status', 'pending')->count();
        $processedContacts = Contact::where('status', 'processed')->count();
        
        // Thống kê bình luận
        $pendingComments = Comment::where('active', 0)->count(); // Chưa xử lý
        $processedComments = Comment::where('active', 1)->count(); // Đã xử lý
        
        // Thống kê bài viết theo danh mục
        $categories = Category::withCount('posts')->get();
        
        // Bình luận mới nhất
        $latestComments = Comment::latest()->take(5)->get();
        
        $latestPosts = Post::orderBy('created_at', 'desc')->take(10) ->get();
        
        // Bieu do bai viet
        $fromDate = Carbon::now()->subMonths(5)->startOfMonth();
        $monthlyPosts = Post::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as total')
        ->where('created_at', '>=', $fromDate)
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->keyBy('month');
        
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthKey = $date->format('Y-m');
            $months->push([
                'month' => $monthKey,
                'label' => 'Tháng ' . $date->format('n/Y'), // Ví dụ: Tháng 4/2025
                'total' => $monthlyPosts[$monthKey]->total ?? 0,
            ]);
        }
        
        return view('admin.dashboard', compact(
            'postCount', 'commentCount', 'pendingContacts', 'processedContacts',
            'categories', 'latestPosts',
            'latestComments', 'pendingComments', 'processedComments','months'
            ));
    }
    
}