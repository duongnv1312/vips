<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class RedirectIfNotAuthenticated extends Middleware
{
    /**
     * Xử lý yêu cầu của middleware.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Nếu chưa đăng nhập và đang truy cập vào trang admin
        if (!auth()->check()) {
            // Redirect về trang login của admin
            return redirect()->route('admin.login');
        }
        
        // Nếu đã đăng nhập, cho phép tiếp tục xử lý request
        return $next($request);
    }
}