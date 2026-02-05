<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Chia sẻ $settings cho tất cả các view
        View::composer('*', function ($view) {
            $settings = Setting::first(); // Lấy thông tin settings từ bảng Settings
            $view->with('settings', $settings);
        });
    }
    
    public function register()
    {
        //
    }
}