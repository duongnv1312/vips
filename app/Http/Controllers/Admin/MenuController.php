<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Page;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $language = $request->input('language');
        
        $query = Menu::whereNull('parent_id')
        ->orWhere('parent_id', 0)
        ->orderBy('orderby');
        
        if ($language && in_array($language, ['vi', 'en'])) {
            $query->where('language', $language);
        }
        
        $menus = $query
        ->with(['children' => function ($q) use ($language) {
            if ($language && in_array($language, ['vi', 'en'])) {
                $q->where('language', $language);
            }
            $q->orderBy('orderby');
        }])
        ->paginate(10)
        ->appends(['language' => $language]);
        
        return view('admin.menus.index', compact('menus', 'language'));
    }
    
    
    public function create()
    {
        $languages = ['vi' => 'Tiếng Việt', 'en' => 'English'];
        $parents = Menu::all();
        $pages = Page::select('slug', 'title')->get();
        return view('admin.menus.create', compact('languages', 'parents','pages'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'language' => 'required|in:vi,en',
        ]);
        
        Menu::create($request->all());
        
        return redirect()->route('menus.index')->with('success', 'Thêm menu thành công!');
    }
    
    public function edit(Menu $menu)
    {
        $languages = ['vi' => 'Tiếng Việt', 'en' => 'English'];
        $parents = Menu::where('id', '!=', $menu->id)->get();
        $pages = Page::select('slug', 'title')->get();
        return view('admin.menus.create', compact('menu', 'languages', 'parents','pages'));
    }
    
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'language' => 'required|in:vi,en',
        ]);
        
        $menu->update($request->all());
        
        return redirect()->route('menus.index')->with('success', 'Cập nhật menu thành công!');
    }
    
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Xóa menu thành công!');
    }
}