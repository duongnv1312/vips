@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Cập nhật thông tin tài khoản</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow p-4">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
			{{-- Username (readonly) --}}
            <div class="mb-3">
                <label class="form-label">Tên đăng nhập:</label>
                <input type="text" class="form-control" value="{{ $admin->name }}" readonly>
            </div>

            {{-- Email (readonly hoặc có thể cho sửa nếu bạn muốn) --}}
            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" class="form-control" value="{{ $admin->email }}" readonly>
            </div>
            {{-- Ảnh đại diện --}}
            <div class="mb-3">
                <label class="form-label">Ảnh đại diện:</label><br>
                @if($admin->avatar)
                    <img src="{{ asset('storage/' . $admin->avatar) }}" alt="Avatar" class="rounded-circle mb-2" width="100" height="100">
                @endif
                <input type="file" name="avatar" class="form-control">
            </div>

            {{-- Họ tên --}}
            <div class="mb-3">
                <label class="form-label">Họ tên:</label>
                <input type="text" name="fullname" class="form-control" value="{{ old('fullname', $admin->fullname) }}">
            </div>

            

            {{-- Giới thiệu --}}
            <div class="mb-3">
                <label class="form-label">Giới thiệu ngắn:</label>
                <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt', $admin->excerpt) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">💾 Cập nhật</button>
        </form>
    </div>
</div>
@endsection