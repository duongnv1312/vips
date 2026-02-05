@extends('admin.layouts.app')
@php
    $templates = [
        '' => 'Mặc định',
        'home' => 'Trang chủ',
        'about' => 'Giới thiệu',
        'author' => 'Tác giả',
        'user' => 'Người dùng',
    ];
@endphp
@section('content')
<div class="container">
    <h2>Quản lý Trang</h2>
    
	<div class="row" >
    	<div class="col-sm-10 col-md-10" >
             	<form action="{{ route('pages.index') }}" method="GET" style="position: relative;" >
             		<div class="row" >
                 		<div class="col-sm-4 col-md-4" >
                        	<input type="text" name="search" placeholder="Tìm kiếm ..." value="{{ request('search') }}" class="form-control" >
                        </div>
                        <div class="col-sm-3 col-md-3" >
                           <select name="template" class="form-control">
                            @foreach($templates as $key => $label)
                                <option value="{{ $key }}" {{ request('template') == $key ? 'selected' : '' }} >{{ $label }}</option>
                            @endforeach
                        </select>
                        </div>
                        <div class="col-sm-3 col-md-3">
                            <select name="language" class="form-control">
                                <option value="" {{ request('language') == '' ? 'selected' : '' }}>-- Chọn ngôn ngữ --</option>
                                <option value="vn" {{ request('language') == 'vi' ? 'selected' : '' }}>Tiếng Việt</option>
                                <option value="en" {{ request('language') == 'en' ? 'selected' : '' }}>Tiếng Anh</option>
                            </select>
                        </div>
                        <div class="col-sm-2 col-md-2">
                       	 	<button type="submit" class="btn btn-primary mb-3"  >Tìm kiếm</button>
                   	 	</div>
                        </div>
                </form>
            
         </div>
        
         <div class="col-sm-2 col-md-2" style="float: right;margin: 0px 0px 15px;text-align: right;">
         	<a href="{{ route('pages.create') }}" class="btn btn-success mb-3">Thêm mới</a>
         </div>
	</div>
	<div class="row" >
		<div class="col-sm-12 col-md-12" >
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Ảnh</th>
                        <th>Giao diện</th>
                        <th>Ngôn ngữ</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pages as $page)
                    <tr>
                        <td>{{ $page->title }}</td>
                        <td> @if($page->image)
                                <img src="{{ asset('storage/' . $page->image) }}" width="120" >
                            @endif
                            </td>
                        <td>{{ $templates[$page->template] ?? 'Mặc định' }}</td>
                        <td>{{ $page->language }}</td>
                        <td>{{ $page->status ? 'Hiển thị' : 'Ẩn' }}</td>
                        <td>{{ $page->created_at->format('d/m/Y') }}</td>
                        <td>
                        	<a href="{{ url($page->slug) }}" target="_blank"  class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('pages.edit', $page->id) }}" class="btn  btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                            <form action="{{ route('pages.destroy', $page->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()" >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn  btn-danger btn-sm"><i class="fa fa-close"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
	</div>
    {{ $pages->links() }}
</div>
@endsection