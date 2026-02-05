@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Quản lý Danh Mục</h2>
    <div class="row" >
    	<div class="col-sm-4 col-md-4" >
         	<form action="{{ route('categories.index') }}" method="GET" style="position: relative;" >
                <input type="text" name="search" placeholder="Tìm kiếm danh mục..." value="{{ request('search') }}" class="form-control" >
                <button type="submit" class="btn btn-primary mb-3" style="position: absolute; right: 0px;  top: 0px;" >Tìm kiếm</button>
            </form>
         </div>
         <div class="col-sm-7 col-md-7" >
         	
         </div>
         <div class="col-sm-1 col-md-1" style="float: right;margin: 0px 0px 15px;text-align: right;padding: 0px;">
         	<a href="{{ route('categories.create') }}" class="btn btn-success mb-3">Thêm mới</a>
         </div>
	</div> 

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
	<div class="row" >
		<div class="col-sm-12 col-md-12" >
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tên</th>
                        <th>Hình ảnh</th>
                        <th>Slug</th>
                        <th>Ngôn ngữ</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" width="150" >
                            @endif
                        </td>
                        <td>{{ $category->slug }}</td>
                         <td>{{ $category->language }}</td>
                        <td><span class="badge {{ $category->active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $category->active ? 'Công khai' : 'Bản nháp' }}
                                    </span>
                        </td>
                        <td>
                        	<a href="{{ url($category->slug) }}" target="_blank"  class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"  onsubmit="return confirmDelete()" >
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-close"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
	</div>
    {{ $categories->links() }}
</div>
@endsection
