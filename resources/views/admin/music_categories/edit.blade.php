@extends('admin.layouts.app')

@section('content')
<h3>Sửa thể loại âm nhạc</h3>

<form action="{{ route('admin.music_categories.update', $music_category->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tên thể loại</label>
    <input type="text" name="name" class="form-control"
           value="{{ $music_category->name }}" required>

    <label>Mô tả</label>
    <textarea name="description" class="form-control">{{ $music_category->description }}</textarea>

    <label>Hiển thị</label>
    <select name="active" class="form-control">
        <option value="1" {{ $music_category->active ? 'selected' : '' }}>Hiển thị</option>
        <option value="0" {{ !$music_category->active ? 'selected' : '' }}>Ẩn</option>
    </select>

    <br>
    <button class="btn btn-success">Cập nhật</button>
</form>
@endsection