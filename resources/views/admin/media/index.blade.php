@extends('admin.layouts.app')

@section('content')
<h1>Danh sách ảnh</h1>
<form method="GET" action="{{ route('media.index') }}" class="row g-3 mb-3">
    <div class="col-md-4">
        <input type="text" name="title" class="form-control" placeholder="Tìm theo tiêu đề"
            value="{{ request('title') }}">
    </div>
    <div class="col-md-4">
        <select name="type" class="form-control">
            <option value="">-- Tất cả loại ảnh --</option>
            @foreach ($types as $key => $label)
                <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2" >
        <button class="btn btn-primary">Lọc</button>
        <a href="{{ route('media.index') }}" class="btn btn-secondary">Reset</a>
    </div>
    <div class="col-md-2" style="float: right;text-align: right;" >
        <a href="{{ route('media.create') }}" class="btn btn-success mb-3">Thêm ảnh mới</a>
    </div>
</form>


<table class="table table-bordered">
    <thead>
        <tr>
            <th>Ảnh</th>
            <th>Tiêu đề</th>
            <th>Loại</th>
            <th>Link</th>
            <th>Vị trí</th>
            <th>Thứ tự</th>
            <th>Hiển thị</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($media as $item)
        <tr>
            <td><img src="{{ asset('storage/' . $item->image) }}" height="150"></td>
            <td>{{ $item->title }}</td>
            <td>{{ $item->type == 1 ? 'Slider' : ($item->type == 2 ? 'Banner' : 'Đối tác') }}</td>
            <td>{{ $item->link }}</td>
            <td>{{ $item->position }}</td>
            <td>{{ $item->orderby }}</td>
            <td>{{ $item->active ? '✅' : '❌' }}</td>
            <td>
                <a href="{{ route('media.edit', $item) }}" class="btn btn-sm btn-warning">Sửa</a>
                <?php if($item->type == 1 or $item->type == 3){?>
                <a href="{{ route('media.editByType', $item) }}" class="btn btn-sm btn-info">Sửa hàng loạt</a>
                <?php }?>
                <form action="{{ route('media.destroy', $item) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Xóa ảnh này?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection