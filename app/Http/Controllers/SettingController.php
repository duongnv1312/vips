<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }
    
    public function update(Request $request)
    {
        $setting = Setting::firstOrCreate([]);
        
        $data = $request->except(['_token', 'logo', 'logo_footer']);
        
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }
        
        if ($request->hasFile('logo_footer')) {
            $data['logo_footer'] = $request->file('logo_footer')->store('settings', 'public');
        }
        
        $setting->update($data);
        
        return redirect()->back()->with('success', 'Cập nhật thành công!');
    }
}