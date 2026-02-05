<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting; // Nếu muốn lấy dữ liệu từ bảng settings
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Storage;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $settings = Setting::first();  // Lấy thông tin cấu hình từ bảng settings (nếu có)
        return view('auth.login', compact('settings'));
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);
        
        // Xác định đăng nhập bằng name hay email
        $loginField = filter_var($request->name, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        
        $user = User::where($loginField, $request->name)->first();
        
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return redirect()->route('admin.dashboard');
        }
        
        return back()->withInput()->withErrors([
            'name' => 'Sai tên đăng nhập hoặc mật khẩu.',
        ]);
    }
    
    public function profile()
    {
        $admin = Auth::user();
        return view('auth.profile', compact('admin'));
    }
    public function updateProfile(Request $request)
    {
        $admin = auth()->user();
        
        $request->validate([
            'fullname' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:1000',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        // Cập nhật các thông tin
        $admin->fullname = $request->fullname;
        $admin->excerpt = $request->excerpt;
        
        // Kiểm tra nếu có ảnh
        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $admin->avatar = $path;
        }
        
        // Lưu thông tin
        $admin->save();
        
        return back()->with('success', 'Cập nhật thông tin thành công!');
    }
    
    public function changePassword()
    {
        return view('auth.change-password');
    }
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);
        
        $admin = Auth::user();
        
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->with('error', 'Mật khẩu hiện tại không đúng');
        }
        
        $admin->password = Hash::make($request->new_password);
        $admin->save();
        
        return back()->with('success', 'Mật khẩu đã được cập nhật thành công!');
    }
    
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
    
}