@extends('admin.layouts.app')

@section('content')
<h2>{{ isset($menu) ? 'Cập nhật menu' : 'Thêm menu' }}</h2>

<form action="{{ isset($menu) ? route('menus.update', $menu->id) : route('menus.store') }}" method="POST">
    @csrf
    @if(isset($menu))
        @method('PUT')
    @endif

    <div class="form-group">
        <label>Tiêu đề</label>
        <input type="text" name="title" class="form-control" required
               value="{{ old('title', $menu->title ?? '') }}">
    </div>

    <div class="form-group">
        <label>Slug (link)</label>
        <input type="text" name="slug" class="form-control" required
           list="slug-options"
           value="{{ old('slug', $menu->slug ?? '') }}">

            <datalist id="slug-options">
                @foreach($pages as $page)
                    <option value="{{ $page->slug }}">{{ $page->title }}</option>
                @endforeach
            </datalist>
            <small class="form-text text-muted">Bạn có thể nhập hoặc chọn từ danh sách.</small>
    </div>

    <div class="form-group">
        <label>Ngôn ngữ</label>
        <select name="language" class="form-control">
            @foreach ($languages as $key => $name)
                <option value="{{ $key }}"
                    {{ old('language', $menu->language ?? '') === $key ? 'selected' : '' }}>
                    {{ $name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Menu cha (nếu có)</label>
        <select name="parent_id" class="form-control">
            <option value="">Không</option>
            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}"
                    {{ old('parent_id', $menu->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                    {{ $parent->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Thứ tự</label>
        <input type="number" name="orderby" class="form-control"
               value="{{ old('orderby', $menu->orderby ?? 0) }}">
    </div>

    <div class="form-group">
        <label>Hiển thị</label><br>
        <input type="checkbox" name="active" value="1"
            {{ old('active', $menu->active ?? true) ? 'checked' : '' }}> Có
    </div>

    <button class="btn btn-primary">{{ isset($menu) ? 'Cập nhật' : 'Thêm mới' }}</button>
</form>
@endsection