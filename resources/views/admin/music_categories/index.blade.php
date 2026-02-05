@extends('admin.layouts.app')

@section('content')
<h3>Danh sách thể loại âm nhạc</h3>

<a href="{{ route('admin.music_categories.create') }}" class="btn btn-success mb-3">Thêm mới</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Slug</th>
        <th>Kích hoạt</th>
        <th width="150px"></th>
    </tr>

    @foreach($categories as $cat)
    <tr>
        <td>{{ $cat->id }}</td>
        <td>{{ $cat->name }}</td>
        <td>{{ $cat->slug }}</td>
        <td>{{ $cat->active ? 'Hiển thị' : 'Ẩn' }}</td>
        <td>
            <a href="{{ route('admin.music_categories.edit', $cat->id) }}" class="btn btn-warning btn-sm">Sửa</a>

            <form action="{{ route('admin.music_categories.destroy', $cat->id) }}" 
                  method="POST" style="display:inline-block;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $categories->links() }}

@endsection
