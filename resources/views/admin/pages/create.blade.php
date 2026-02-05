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
</style>
<div class="container">
    <h2>Tạo Trang Mới</h2>

    <form action="{{ route('pages.store') }}" method="POST"  enctype="multipart/form-data" >
        @csrf
        <div class="mb-3">
            <label class="form-label" >Tiêu đề</label>
            <input type="text" name="title" class="form-control" required>
        </div>
		<div class="mb-3">
            <label class="form-label" >Ảnh</label>
             <input type="file" name="image" class="form-control" >
        </div>
        <div class="mb-3">
            <label class="form-label" >Nội dung</label>
            <div style=" width: 83%; display: inline-block;">
            	<textarea name="content" class="form-control editor " rows="5" ></textarea>
            </div>
            
        </div>
		<div class="mb-3">
            <label class="form-label" >Giao diện</label>
            <select name="template" class="form-control">
                <option value="0" >Mặc định</option>
                <option value="home">Trang chủ</option>
                <option value="about">Giới thiệu</option>
                <option value="author">Tác giả</option>
                <option value="user">Người dùng</option>
            </select>
        </div>
        <div class="mb-3">
        	<label class="form-label" >Ngôn ngữ</label>
        	<div style=" width: 83%; display: inline-block;">
                <div class="form-check">
                	<input type="radio" class="form-check-input" name="language" value="vi" checked >Tiếng việt
                	<label class="form-check-label" for="radio1"></label>
                </div>
                <div class="form-check">
                	<input type="radio" class="form-check-input"  name="language" value="en">Tiếng Anh
                	<label class="form-check-label" for="radio2"></label>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" >Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="" >
        </div>

        <div class="mb-3">
            <label class="form-label" >Meta Keywords</label>
            <input type="text" name="meta_keyword" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label" >Meta Description</label>
            <textarea name="meta_description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label" >Trạng thái</label>
            <select name="status" class="form-control">
                <option value="1">Hiển thị</option>
                <option value="0">Ẩn</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Lưu</button>
    </form>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let titleInput = document.querySelector("input[name='title']");
    let metaTitleInput = document.querySelector("input[name='meta_title']");

    titleInput.addEventListener("input", function() {
        metaTitleInput.value = titleInput.value;
    });
});
</script>
@endsection