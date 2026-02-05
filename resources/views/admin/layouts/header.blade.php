<header class="header">
    <div class="left">
        <div class="d-flex align-items-center">
            @if(Request::is('admin/posts/*') && isset($post))
                <a href="{{ url($post->slug) }}" target="_blank" class="link_admin" >
                    <i class="fa fa-eye"></i> Xem bài viết
                </a>
            @elseif(Request::is('admin/categories/*') && isset($category))
                <a href="{{ url($category->slug) }}" target="_blank" class="link_admin" >
                    <i class="fa fa-eye"></i> Xem danh mục
                </a>
            @elseif(Request::is('admin/pages/*') && isset($page))
                <a href="{{ url($page->slug) }}" target="_blank" class="link_admin" >
                    <i class="fa fa-eye"></i> Xem trang
                </a>
            @endif
        </div>
    </div>
    <div class="right dropdown">
    <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        Xin chào, {{ auth()->user()->name }}
    </button>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
        <li><a class="dropdown-item" href="{{ url('/admin/profile') }}">👤 Thông tin tài khoản</a></li>
        <li><a class="dropdown-item" href="{{ url('/admin/change-password') }}">🔐 Đổi mật khẩu</a></li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">🚪 Đăng xuất</button>
            </form>
        </li>
    </ul>
</div>
</header>