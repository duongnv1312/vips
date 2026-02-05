<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use App\Models\MusicCategory;
use App\Models\Setting;
use App\Models\PageSection;
use Illuminate\Support\Facades\DB;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $perPage = 20;
        
        // Build base query (áp dụng cùng filter nếu người dùng đã gửi query string)
        $query = Author::with('musicCategories')->where('active', 1);
        
        if ($request->search) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }
        
        if ($request->category_id) {
            $query->whereHas('musicCategories', function ($q) use ($request) {
                $q->where('music_category_id', $request->category_id);
            });
        }
        
        if ($request->letter) {
            $query->where('name', 'LIKE', $request->letter . '%');
        }
        
        if ($request->sort == 'name') {
            $query->orderBy('name', 'asc');
        } elseif ($request->sort == 'view') {
            $query->orderBy('view', 'desc');
        } else {
            $query->orderBy('stt', 'asc');
        }
        
        // Lấy 20 bản ghi đầu để hiển thị ban đầu
        $authors = $query->take($perPage)->get();
        
        // Tổng số bản ghi theo điều kiện filter hiện tại
        $total = $query->count();
        
        // Có thêm bản ghi hay không
        $hasMore = $total > $perPage;
        
        // Các dữ liệu khác bạn đang dùng
        $musicCategories = MusicCategory::where('active', 1)->get();
        
        $settings = Setting::first();
        
        return view('authors.index', compact('authors', 'musicCategories', 'settings',  'hasMore'));
    }
    
    // AJAX FILTER
    public function ajaxFilter(Request $request)
    {
        $query = Author::query()
        ->select('authors.*')
        ->with('musicCategories')
        ->distinct()
        ->where('active', 1);
        
        // ---- SEARCH chống trùng ----
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('authors.name', 'LIKE', "%{$search}%")
                ->orWhere('authors.slug', 'LIKE', "%{$search}%");
            });
        }
        
        // ---- FILTER CATEGORY ----
        if ($request->category_id) {
            $query->whereHas('musicCategories', function ($q) use ($request) {
                $q->where('music_category_id', $request->category_id);
            });
        }
        
        // ---- FILTER A–Z ----
        if ($request->letter) {
            $query->where('authors.name', 'LIKE', $request->letter . '%');
        }
        
        // ---- SORT ----
        if ($request->sort == 'name') {
            $query->orderBy('authors.name', 'asc');
        } elseif ($request->sort == 'view') {
            $query->orderBy('authors.view', 'desc');
        } else {
            $query->orderBy('stt', 'asc');
        }
        
        // ---- PAGINATION kiểu Load More ----
        $perPage = 20;
        $page = (int) ($request->page ?? 1);
        $offset = ($page - 1) * $perPage;
        
        // ⭐ Đếm tổng trước khi skip()
        $total = (clone $query)->count();
        
        // Lấy dữ liệu trang hiện tại
        $authors = $query
        ->skip($offset)
        ->take($perPage)
        ->get();
        
        // Render grid
        $html = view('authors.grid', compact('authors'))->render();
        
        return response()->json([
            'html'    => $html,
            'hasMore' => ($offset + $perPage) < $total
        ]);
    }
    
    
    public function show($slug)
    {
        $author = Author::with('musicCategories')->where('slug', $slug)->firstOrFail();
        
        // Tăng view
        $author->increment('view');
        
        // Lấy danh sách category ID của nghệ sĩ này
        $cateIds = $author->musicCategories->pluck('id');
        
        // Lấy nghệ sĩ cùng thể loại
        $relatedAuthors = Author::with('musicCategories')
        ->where('active', 1)
        ->where('id', '!=', $author->id)
        ->whereHas('musicCategories', function($q) use ($cateIds) {
            $q->whereIn('music_category_id', $cateIds);
        })
        ->orderBy('view', 'desc')
        ->take(10)
        ->get();
        
		$songs = DB::table('dsbaihat') ->where('writer', 'LIKE', '%' . $author->name . '%') ->where('status_pls', 1)->orderBy('title') ->limit(50)->get();
        
        $settings = Setting::first();
        
        return view('authors.show', compact('author', 'settings', 'relatedAuthors','songs'));
    }
}