<style>
    .sidebar ul.nav li a i{
        font-size: 18px;
        margin: 0px 5px 0px 0px;
    }
</style>
<div class="sidebar">
     <h2>
    	<a  href="{{ url('/') }}" style="display: inline-block;padding: 0px 20px 0px 0px;"  ><i class="fa fa-home"></i></a>
    	Quản trị
    	<a  href="{{ url('/clear-cache') }}" style="display: inline-block;padding: 0px 0px 0px 20px;" target="_blank" ><i class="fa fa-refresh" aria-hidden="true"></i></a>
	</h2>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/posts') }}"><i class="fa fa-newspaper-o"></i> Bài viết</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/categories') }}"><i class="fa fa-folder-open"></i> Danh mục</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/pages') }}"><i class="fa fa-clone"></i> Quản lý trang</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/authors') }}"><i class="fa fa-vcard"></i> Tác giả</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/music_categories') }}"><i class="fa fa-flag"></i> Thể loại âm nhạc</a></li>
        
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/contacts') }}"><i class="fa fa-envelope"></i> Liên hệ</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/license_requests') }}"><i class="fa fa-handshake-o"></i> Xin cấp phép online</a></li>
        <!-- 
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/media') }}"><i class="fa fa-image"></i> Thư viện ảnh</a></li>
         -->
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/comments') }}"><i class="fa fa-comment"></i> Bình luận và đánh giá</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/faqs') }}"><i class="fa fa-question-circle"></i> Câu hỏi thường gặp</a></li>
        
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/menus') }}"><i class="fa fa-reorder"></i> Menus</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/users') }}"><i class="fa fa-user-circle"></i> Quản lý tài khoản</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/settings') }}"><i class="fa fa-wrench"></i> Cài đặt</a></li>
    </ul>
</div>
