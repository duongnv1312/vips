@extends('admin.layouts.app')

@section('content')
<h3>Thêm thể loại âm nhạc</h3>

<form action="{{ route('admin.music_categories.store') }}" method="POST">
    @csrf

    <label>Tên thể loại</label>
    <input type="text" name="name" class="form-control" required>

    <label>Mô tả</label>
    <textarea name="description" class="form-control"></textarea>

    <label>Hiển thị</label>
    <select name="active" class="form-control">
        <option value="1">Hiển thị</option>
        <option value="0">Ẩn</option>
    </select>

    <br>
    <button class="btn btn-success">Lưu</button>
</form>

@endsection
