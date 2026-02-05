@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Chỉnh Sửa Danh Mục</h2>
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Tên danh mục</label>
            <input type="text" class="form-control"  name="name" value="{{ $category->name }}" required >
        </div>
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" class="form-control"  name="slug" value="{{ $category->slug }}" required >
            <a href="{{ url($category->slug) }}">{{ url($category->slug) }}</a>
        </div>
		<div class="mb-3">
            <label class="form-label">Hình ảnh</label>
            <input type="file" class="form-control" name="image">
            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="Hình ảnh bài viết" width="100" class="mt-2">
            @endif
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control editor" name="content" >{{ $category->content }}</textarea>
        </div>
        <div class="mb-3">
        	<label class="form-label" >Ngôn ngữ</label>
        	<div style=" width: 83%; display: inline-block;">
                <div class="form-check">
                	<input type="radio" class="form-check-input" name="language" value="vi" {{ $category->language == 'vi' ? 'checked' : '' }}  >Tiếng việt
                	<label class="form-check-label" for="radio1"></label>
                </div>
                <div class="form-check">
                	<input type="radio" class="form-check-input"  name="language" value="en" {{ $category->language == 'en' ? 'checked' : '' }}>Tiếng Anh
                	<label class="form-check-label" for="radio2"></label>
                </div>
            </div>
        </div>
		<div class="mb-3">
            <label class="form-label">Meta Title</label>
            <input type="text" class="form-control" name="meta_title" value="{{ $category->meta_title }}"  required >
        </div>
		<div class="mb-3">
            <label class="form-label">Meta Keyword</label>
            <textarea class="form-control" name="meta_keyword"  >{{ $category->meta_keyword }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Meta Description</label>
            <textarea class="form-control" name="meta_description" >{{ $category->meta_description }}</textarea>
        </div>
       <div class="mb-3">
       		<label class="form-label">Trạng thái</label>
			<select class="form-control" name="active" required >
				<option value="1" {{ $category->active == '1' ? 'selected' : '' }} > Công khai</option>
                <option value="0" {{ $category->active == '0' ? 'selected' : '' }} > Bản Nháp</option>
            </select>
        </div>
      
        <button type="submit" class="btn btn-primary">Cập Nhật</button>
    </form>
</div>
@endsection