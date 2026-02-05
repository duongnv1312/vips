<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Request;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
                Schema::defaultStringLength(191);
        Paginator::useBootstrap();
        
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
        
        // Set locale từ session
        App::setLocale(Session::get('locale', config('app.locale')));
        
        // Chia sẻ biến $menus chỉ cho frontend (không phải admin)
        View::composer('*', function ($view) {
            if (!Request::is('admin/*')) {
                
                $menus = \App\Models\Menu::where('active', true)
                ->where('language', app()->getLocale())
                ->where(function ($q) {
                    $q->whereNull('parent_id')
                    ->orWhere('parent_id', 0);
                })
                ->orderBy('orderby')
                ->with(['children' => function ($q) {
                    $q->where('active', true)
                    ->where('language', app()->getLocale())
                    ->orderBy('orderby');
                }])
                ->get();
                
                $view->with('menus', $menus);
            }
        });
    }
}
