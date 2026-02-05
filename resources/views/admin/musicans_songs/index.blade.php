@extends('admin.layouts.app')

@section('content')
<h2>Danh sách Bài Hát Nghệ Sĩ</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="row" >
<div class="col-sm-4 col-md-4" >
    <form action="{{ route('musicans_songs.index') }}" method="GET" style="position: relative;" >
        <input type="text" name="search" placeholder="Tìm kiếm ..." value="{{ request('search') }}" class="form-control" >
        <button type="submit" class="btn btn-primary mb-3" style="position: absolute; right: 0px;  top: 0px;" >Tìm kiếm</button>
    </form>
    </div>
    <div class="col-sm-6 col-md-6" ></div>
    <div class="col-sm-2 col-md-2" style="float: right;text-align: right;">
        <a href="{{ route('musicans_songs.create') }}" class="btn btn-success mb-3">Thêm mới</a>
    </div>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tiêu đề</th>
            <th>Ảnh nền</th>
            <th>Nghệ sĩ</th>
            <th>Created</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($songs as $song)
            <tr>
                <td>{{ $song->title }}</td>
                <td><img src="{{ thumbnailSong($song->thumbnail) }}" height="150"></td>
                <td>
                    @foreach ($song->musican as $item)
                      <button class="btn btn-secondary">{{$item->name}}</button>
                    @endforeach
                </td>
                <td>{{ reformatDateTime($song->created_at) }}</td>
                <td>
                    <a href="{{ $song->link }}" target="_blank"  class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                    <a href="{{ route('musicans_songs.edit', $song->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                    <form action="{{ route('musicans_songs.destroy', $song->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Không có Bài hát nào.</td></tr>
        @endforelse
    </tbody>
</table>


@endsection