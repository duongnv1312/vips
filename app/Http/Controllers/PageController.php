<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Post; // Thêm dòng này để import Post model
use App\Models\Setting; 
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\Faq;
use Jenssegers\Agent\Agent;
use App\Models\PageSection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use App\Helpers\TocHelper;
use Illuminate\Support\Facades\URL;


class PageController extends Controller
{
    /**
     * Hiển thị trang ở frontend.
     */
    public function show(Page $page)
    {
        App::setLocale($page->language);
        session(['locale' => $page->language]);
        $language = app()->getLocale(); 
       
        $sections = PageSection::where('page_id', $page->id)->get()->keyBy('section');
       
        if ($page->template == 'home') {
            $template = 'home';
        } elseif ($page->template == 'about') {
            $template = 'pages.about';
        } elseif ($page->template == 'author') {
            $template = 'pages.author';
        } elseif ($page->template == 'user') {
            $template = 'pages.user';
        } else {
            $template = 'pages';
        }
        
        try {
            $result = TocHelper::generateTocWithAutop($page->content);
            $page->content = $result['content'];
            $toc = $result['toc'];
        } catch (\Throwable $e) {
            \Log::error('TOC Error: '.$e->getMessage());
            $page->content = $page->content;
            $toc = null;
        }
        
        $settings = Setting::first(); 
        return view($template, compact('page', 'sections','settings'));
    }
    public function about(Request $request)
    {
        $uri = $request->path(); // Lấy URI của trang hiện tại
        $page = Page::where('slug', $uri)->first();
       
        $settings = Setting::first(); 
        return view('pages.about',compact('settings','page'));
    }
    public function legaladvice() // tu van phap luat
    {
        $settings = Setting::first(); 
        return view('pages.legaladvice',compact('settings'));
    }
    public function media(Request $request)  // danh sach bai hat
    {
        $slug = $request->path();
        $page = DB::table('pages')->where('slug', $slug)->first();
        try {
            $result = TocHelper::generateTocWithAutop($page->content);
            $page->content = $result['content'];
            $toc = $result['toc'];
        } catch (\Throwable $e) {
            \Log::error('TOC Error: '.$e->getMessage());
            $page->content = $page->content;
            $toc = null;
        }
        
        $title = $request->input('title');  // Lấy giá trị từ ?title=
        $writer = $request->input('writer'); // Lấy giá trị từ ?writer=
        
        $media = DB::table('dsbaihat')
        ->where('title', 'like', '%'.trim($title).'%')
        ->where('writer', 'like', '%'.trim($writer).'%')
        ->where('status_pls', 1)
        ->paginate(10); // 10 là số lượng kết quả trên mỗi trang
        
        // Truyền $wpPosts vào view
        $settings = Setting::first(); 
        return view('pages.media', compact('media','settings','page'));
        
    }
    public function search(Request $request)
    {
        $title = $request->input('title', '');
        $writer = $request->input('writer', '');
        $letter = $request->input('letter', '');
        $hasSearch = $title || $writer || $letter;
        
        if (!$hasSearch) {
            $subQuery = DB::table('dsbaihat')
            ->select(DB::raw('MIN(id) as min_id'))
            ->where('status_pls', 1)
            ->groupBy('id');
            
            $baseQuery = DB::table('dsbaihat as b')
            ->joinSub($subQuery, 'sub', function ($join) {
                $join->on('b.id', '=', 'sub.min_id');
            })
            ->orderBy('b.title', 'asc');
            
            // Đếm tổng
            $total = $baseQuery->count();
            
            // Phân trang
            $data = $baseQuery
            ->select('b.id', 'b.title', 'b.writer')
            ->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get();
            
        }else{
            $query = DB::table('dsbaihat')
            ->select('id', 'title', 'writer')   // thêm select đúng tên cột không cần alias
            ->where('status_pls', 1)
            ->when($title, fn($q) => $q->where('title', 'like', "%$title%"))
            ->when($writer, fn($q) => $q->where('writer', 'like', "%$writer%"))
            ->when($letter, fn($q) => $q->where('writer', 'like', "$letter%"))
            ->orderBy('title', 'asc');
            
            $total = $query->count();
            
            $data = $query
            ->offset($request->input('start', 0))
            ->limit($request->input('length', 10))
            ->get();
        }
            
            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $data
            ]);
    }
    public function suggestCombined(Request $request)
    {
        $term = trim($request->input('term'));
        $field = $request->input('field', 'title'); // default là title
        
        if (!in_array($field, ['title', 'writer'])) {
            return response()->json([]);
        }
        
        $results = DB::table('dsbaihat')
        ->where('status_pls', 1)
        ->where($field, 'like', "%{$term}%")
        ->distinct()
        ->orderBy($field)
        ->limit(50)
        ->pluck($field);
        
        return response()->json($results);
    }
    public function userlogin(Request $request)
    {
        $usernameOrEmail = $request->input('user');
        $password = $request->input('password');
        
        $user = DB::table('tbl_user')
        ->where('status', 1)
        ->where(function ($query) use ($usernameOrEmail) {
            $query->where('UserEmail', $usernameOrEmail)
            ->orWhere('UserName', $usernameOrEmail);
        })
        ->first();
        
        if ($user && $user->UserPassword === md5($password)) {
            session(['logged_user' => $user]);
            
            return response()->json([
                'success' => true,
                'message' => 'Đăng nhập thành công'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Sai tài khoản hoặc mật khẩu'
        ], 401);
    }
    
    public function author() // page tác giả
    {
        $language = app()->getLocale(); 
        $faqs = Faq::where('active', true)
        ->where('language', $language) // hoặc $request->language nếu từ request
        ->orderBy('orderby')
        ->get();
        
        $settings = Setting::first();
        return view('pages.author',compact('settings','faqs'));
    }
    public function online() // cấp phép onlne
    {
        $service = [
            [
                'image' => 'assets/images/slider4.jpg',
                'title' => 'Phát hành trực tuyến',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/31.jpg',
                'title' => 'Phát hành album, sách nhạc, karaoke',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/32.jpg',
                'title' => 'Trung tâm thương mại, khách sạn, quán cà phê...',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/32.jpg',
                'title' => 'Biểu diễn',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/30.jpg',
                'title' => 'Phòng karaoke, phòng thu âm',
                'link' => '#',
            ],
            
            [
                'image' => 'assets/images/32.jpg',
                'title' => 'Phát thanh',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/31.jpg',
                'title' => 'Truyền hình',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/30.jpg',
                'title' => 'Nhạc chuông, nhạc chờ',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/32.jpg',
                'title' => 'Nhạc dùng trong phim',
                'link' => '#',
            ],
            
            [
                'image' => 'assets/images/31.jpg',
                'title' => 'Nhạc dùng trong quảng cáo',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/32.jpg',
                'title' => 'Làm tác phẩm phái sinh',
                'link' => '#',
            ],
            
        ];
        
        $faqs = Faq::where('active', true)->orderBy('orderby')->get();
        $settings = \App\Models\Setting::first();
        return view('pages.online',compact('service','settings','faqs'));
    }
    public function blog()
    {
        $hotPosts = Post::where('active', 1)->latest()->take(3)->get();
        $settings = Setting::first();
        $latestPosts = Post::where('active', 1)->latest()->take(10)->get();
        
        $posts_tintuc = Post::where('active', 1)
        ->whereHas('category', function ($query) {
            $query->where('slug', 'tin-tuc');
        })
        ->latest() ->take(6)->get();
        
        $posts_blog = Post::where('active', 1)
        ->whereHas('category', function ($query) {
            $query->where('slug', 'blog');
        })
        ->latest()
        ->take(5)
        ->get();
        
        return view('pages.blog', compact('settings', 'hotPosts', 'latestPosts', 'posts_tintuc', 'posts_blog'));
    }
    public function pagesearch(Request $request)
    {
        $settings = Setting::first();
        $query = $request->input('q');
        
        $posts = Post::where('title', 'LIKE', "%$query%")
        ->orWhere('content', 'LIKE', "%$query%")
        ->latest()
        ->paginate(10);
        $latestPosts = Post::latest()->take(10)->get();
        return view('pages.search', compact('posts', 'query','latestPosts','settings'));
    }
    public function user() // page tác giả
    {
       
        
        $service = [
            [
                'image' => 'assets/images/30.jpg',
                'title' => 'Phát hành trực tuyến',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/35.jpg',
                'title' => 'Phát hành album, sách nhạc, karaoke',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/32.jpg',
                'title' => 'Trung tâm thương mại, khách sạn, quán cà phê...',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/34.jpg',
                'title' => 'Biểu diễn',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/33.jpg',
                'title' => 'Phòng karaoke, phòng thu âm',
                'link' => '#',
            ],
            
            [
                'image' => 'assets/images/31.jpg',
                'title' => 'Phát thanh',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/32.jpg',
                'title' => 'Truyền hình',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/30.jpg',
                'title' => 'Nhạc chuông, nhạc chờ',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/35.jpg',
                'title' => 'Nhạc dùng trong phim',
                'link' => '#',
            ],
            
            [
                'image' => 'assets/images/33.jpg',
                'title' => 'Nhạc dùng trong quảng cáo',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/32.jpg',
                'title' => 'Làm tác phẩm phái sinh',
                'link' => '#',
            ],
            [
                'image' => 'assets/images/30.jpg',
                'title' => 'Hình thức khác',
                'link' => '#',
            ],
            
        ];
        
        $language = app()->getLocale();
        $faqs = Faq::where('active', true)
        ->where('language', $language) // hoặc $request->language nếu từ request
        ->orderBy('orderby')
        ->get();
        $settings = Setting::first();
        return view('pages.user',compact('settings','service','faqs'));
    }
	public function update_dsbaihat(){
		$today = date('Y-m-d'); 
		$latestId = DB::table('dsbaihat')->orderByDesc('id')->value('id');
		
		$response = Http::withBasicAuth('doisoat', 'dsbhptkn2021')
                ->withoutVerifying()
                ->get('https://doisoat.bhmedia.vn/doisoat/dsbaihat', [
                    'id' => $latestId
                ]);
		if ($response->successful()) {
			$data = $response->json();
			if($data !=false){
				foreach ($data as $item) {
					DB::table('dsbaihat')->updateOrInsert(
						['assetid' => $item['assetid']], // điều kiện để không trùng
						[
							'assetid' => $item['assetid'],
							'right_area' => $item['right_area'],
							'sr_id' => $item['sr_id'],
							'title' => $item['title'],
							'title_s' => $item['title_s'],
							'label' => $item['label'],
							'count_old' => $item['count_old'],
							'count_w' => $item['count_w'],
							'writer' => $item['writer'],
							'lyric' => $item['lyric'],
							'status' => $item['status'],
							'status_pls' => $item['status_pls'],
							'created_at' => $item['created_at'],
						]
					);
				}
			}
		}
	}
	public function artist() {
        $settings = Setting::first();
        return view('pages.artist',compact('settings'));
    }
    
}
