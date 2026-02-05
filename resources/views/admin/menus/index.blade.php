@extends('admin.layouts.app')

@section('content')
<h2>Danh sách Menu</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="row" >
 	<div class="col-sm-10 col-md-10" >
        <form method="GET" class="mb-3">
            <select name="language" onchange="this.form.submit()" class="form-control" style="width: 200px; display: inline-block;">
                <option value="">-- Tất cả ngôn ngữ --</option>
                <option value="vi" {{ request('language') == 'vi' ? 'selected' : '' }}>Tiếng Việt</option>
                <option value="en" {{ request('language') == 'en' ? 'selected' : '' }}>English</option>
            </select>
        </form>
	</div>
        
     <div class="col-sm-2 col-md-2" style="float: right;margin: 0px 0px 15px;text-align: right;">
     	<a href="{{ route('menus.create') }}" class="btn btn-success mb-2">Thêm mới</a>
     </div>


<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tiêu đề</th>
            <th>Slug</th>
            <th>Ngôn ngữ</th>
            <th>Thứ tự</th>
            <th>Hiển thị</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($menus as $menu)
            {{-- MENU CHA --}}
            <tr class="table-primary">
                <td><strong>{{ $menu->title }}</strong></td>
                <td>{{ $menu->slug }}</td>
                <td>{{ $menu->language }}</td>
                <td>{{ $menu->orderby }}</td>
                <td>{!! $menu->active ? '✔' : '✖' !!}</td>
                <td>
                    <a href="{{ url($menu->slug) }}" target="_blank" class="btn btn-primary btn-sm">
                        <i class="fa fa-eye"></i>
                    </a>
                    <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                    <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-sm btn-danger">
                            Xóa
                        </button>
                    </form>
                </td>
            </tr>
        
            {{-- MENU CON --}}
            @foreach ($menu->children as $child)
                <tr>
                    <td style="padding-left:40px;">
                        └── {{ $child->title }}
                    </td>
                    <td>{{ $child->slug }}</td>
                    <td>{{ $child->language }}</td>
                    <td>{{ $child->orderby }}</td>
                    <td>{!! $child->active ? '✔' : '✖' !!}</td>
                    <td>
                        <a href="{{ url($child->slug) }}" target="_blank" class="btn btn-primary btn-sm">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="{{ route('menus.edit', $child->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('menus.destroy', $child->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-sm btn-danger">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        @empty
            <tr>
                <td colspan="6">Không có menu nào.</td>
            </tr>
        @endforelse
        </tbody>
</table>


@endsection