@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Quản lý Đánh giá</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Bài viết</th>
                <th>Người dùng</th>
                <th>Điểm</th>
                <th>Bình luận</th>
                <th>Ngày đánh giá</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
            <tr>
                <td>{{ $review->post->title }}</td>
                <td>{{ $review->user->name ?? 'Ẩn danh' }}</td>
                <td>{{ $review->rating }}/5</td>
                <td>{{ $review->comment }}</td>
                <td>{{ $review->created_at->format('d/m/Y') }}</td>
                <td>
                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $reviews->links() }}
</div>
@endsection