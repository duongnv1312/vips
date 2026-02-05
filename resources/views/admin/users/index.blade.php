@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Quản lý User</h2>
    <div class="row" >
    	<div class="col-sm-4 col-md-4" >
         	<form action="{{ route('users.index') }}" method="GET" style="position: relative;" >
                <input type="text" name="search" placeholder="Tìm kiếm ..." value="{{ request('search') }}" class="form-control" >
                <button type="submit" class="btn btn-primary mb-3" style="position: absolute; right: 0px;  top: 0px;" >Tìm kiếm</button>
            </form>
         </div>
         <div class="col-sm-6 col-md-6" >
         	
         </div>
         <div class="col-sm-2 col-md-2" style="float: right;text-align: right;">
         	<a href="{{ route('users.create') }}" class="btn btn-success mb-3">Thêm mới</a>
         </div>
	</div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
	 <div class="row" >
    	<div class="col-sm-12 col-md-12" >
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tài khoản</th>
                        <th>Email</th>
                        <th>Họ và tên</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td> @if ($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="avatar" class="mt-2" width="100">
                                @endif
                                </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->fullname }}</td>
                            <td>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Sửa</a>
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa user này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
	</div>
    {{ $users->links() }}
</div>
@endsection