@extends('admin.layouts.app')

@section('content')
<style>
.form-label {
    width: 15%;
    display: inline-block;
}
.form-control {
    width: 83%;
    display: inline-block;
}
.nav-tabs .nav-link.active{
    background-color: #51a3d3;
    color: #fff;
    font-weight: bold;
}
.tab-content{
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0px 7px 10px 1px #00000036;
    background: #f7f7f7;
}
.box_logo .form-control {
    width: 50%;
}
.box{
    background: #ffffff;
    margin: 0px 0px 30px 0px;
    padding: 15px;
    box-shadow: 1px 2px 6px 0px #00000036;
}
</style>
<div class="container">
    <h2>Chỉnh Sửa Trang</h2>
	@if(session('success'))
    <div class="alert alert-success mt-2">
        {{ session('success') }}
    </div>
@endif
	
    <form action="{{ route('pages.update', $page->id) }}" method="POST"  enctype="multipart/form-data" >
        @csrf
        @method('PUT')
        <ul class="nav nav-tabs" role="tablist">
          <li class="nav-item" role="presentation">
            <a class="nav-link active" id="home-tab" data-bs-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Nội dung chính</a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="nav-link" id="menu1-tab" data-bs-toggle="tab" href="#menu1" role="tab" aria-controls="menu1" aria-selected="false">Giao diện</a>
          </li>
        </ul>
        <div class="tab-content">
        	 <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <div class="mb-3">
                    <label class="form-label" >Tiêu đề</label>
                    <input type="text" name="title" class="form-control" value="{{ $page->title }}" required>
                </div>
        		<div class="mb-3">
                    <label class="form-label">Slug</label>
                    <div style="width: 83%; display: inline-block;">
                        <input type="text" class="form-control"  name="slug" value="{{ $page->slug }}" required  style="width: 100%;" >
                        <a href="{{ url($page->slug) }}" target="_blank" >{{ url($page->slug) }}</a>
                    </div>
                </div>
                <div class="mb-3 box_logo">
                	<label class="form-label">Ảnh đại diện</label>
                	<input type="file" name="image" id="image" class="form-control">
                    @if ($page->image)
                        <img src="{{ asset('storage/' . $page->image) }}" alt="Ảnh hiện tại" width="150">
                    @endif
                </div>
                   
                
                <div class="mb-3">
                    <label class="form-label" >Nội dung</label>
                    <div style=" width: 83%; display: inline-block;">
                    	<textarea name="content" class="form-control editor" rows="5">{{ $page->content }}</textarea>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" >Giao diện</label>
                    <select name="template" class="form-control">
                        <option value="0" {{ $page->template == '0' ? 'selected' : '' }}>Mặc định</option>
                        <option value="home" {{ $page->template == 'home' ? 'selected' : '' }}>Trang chủ</option>
                        <option value="about" {{ $page->template == 'about' ? 'selected' : '' }} >Giới thiệu</option>
                        <option value="author" {{ $page->template == 'author' ? 'selected' : '' }} >Tác giả</option>
                        <option value="user" {{ $page->template == 'user' ? 'selected' : '' }}>Người dùng</option>
                    </select>
                </div>
                <div class="mb-3">
                	<label class="form-label" >Ngôn ngữ</label>
                	<div style=" width: 83%; display: inline-block;">
                        <div class="form-check">
                        	<input type="radio" class="form-check-input" name="language" value="vi" {{ $page->language == 'vi' ? 'checked' : '' }}  >Tiếng việt
                        	<label class="form-check-label" for="radio1"></label>
                        </div>
                        <div class="form-check">
                        	<input type="radio" class="form-check-input"  name="language" value="en" {{ $page->language == 'en' ? 'checked' : '' }}>Tiếng Anh
                        	<label class="form-check-label" for="radio2"></label>
                        </div>
                    </div>
                </div>
                
        		<div class="mb-3">
                   <label class="form-label" >Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="{{ $page->meta_title }}" >
                </div>
        
                <div class="mb-3">
                    <label class="form-label" >Meta Keywords</label>
                    <input type="text" name="meta_keyword" class="form-control" value="{{ $page->meta_keyword }}" >
                </div>
        
                <div class="mb-3">
                    <label class="form-label" >Meta Description</label>
                    <textarea name="meta_description" class="form-control">{{ $page->meta_description }}</textarea>
                </div>
        
                <div class="mb-3">
                    <label class="form-label" >Trạng thái</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $page->status == '1' ? 'selected' : '' }} >Hiển thị</option>
                        <option value="0" {{ $page->status == '0' ? 'selected' : '' }} >Ẩn</option>
                    </select>
                </div>
            </div>
            <div class="tab-pane fade" id="menu1" role="tabpanel" aria-labelledby="menu1-tab">
                 {{-- Include các phần theo template --}}
                @if($page->template == 'home')
                    @include('admin.pages.home')
                @elseif($page->template == 'about')
                    @include('admin.pages.about')
               	@elseif($page->template == 'author')
                    @include('admin.pages.author')
               @elseif($page->template == 'user')
                    @include('admin.pages.user')
                @endif
              </div>
        </div>
       
        <button type="submit" class="btn btn-success">Cập nhật</button>
    </form>
</div>

@endsection
