<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting; // Nếu muốn lấy dữ liệu từ bảng settings
use Illuminate\Support\Facades\App;
use App\Models\Page;
use App\Models\PageSection;

class HomeController extends Controller
{
    public function index()
    {
        $page = Page::find(3); // Trang chủ
        App::setLocale($page->language);
        session(['locale' => $page->language]);
        $language = app()->getLocale();
        
        $sections = PageSection::where('page_id', $page->id)->get()->keyBy('section');
        
        $settings = Setting::first();
        
        return view('home', compact('page', 'sections','settings'));
    }
}