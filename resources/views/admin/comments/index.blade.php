@extends('admin.layouts.app')

@section('content')

<div class="container">
    <h1>Danh sách bình luận</h1>

    <table class="table">
        <thead>
            <tr>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Bài viết</th>
                <th>Rating</th>
                <th>Trạng thái</th>
                <th>Ngày gửi</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($comments as $comment)
            <tr>
                <td>{{ $comment->name }}</td>
                <td>{{ $comment->email }}</td>
                <td><a href="{{ url($comment->post->slug) }}" target="_blank">{{ $comment->post->title }}</a></td>
                <td style="font-size: 20px;" >
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $comment->rating)
                            <span style="color: gold;">&#9733;</span> {{-- Sao vàng đầy --}}
                        @else
                            <span style="color: #ccc;">&#9733;</span> {{-- Sao xám rỗng --}}
                        @endif
                    @endfor
                </td>
                <td>
                    @if($comment->active)
                        <span class="badge bg-success">Đã duyệt</span>
                    @else
                        <span class="badge bg-warning text-dark">Chưa duyệt</span>
                    @endif
                </td>
                <td>{{ $comment->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <button class="btn btn-sm btn-info view-comment-btn"  data-id="{{ $comment->id }}" >Xem</button>
                    <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Xóa bình luận này?')" class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $comments->links() }}
</div>

@push('scripts')
<script>
    $(document).on('click', '.view-comment-btn', function () {
        const commentId = $(this).data('id');
        $('#commentModalBody').html('<div class="text-center py-3">Đang tải...</div>');
        $('#commentModal').modal('show');

        $.get('/admin/comments/' + commentId, function (data) {
            $('#commentModalBody').html(data);
        });
    });
</script>
@endpush
<!-- Modal -->
<div class="modal fade" id="commentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Chi tiết bình luận</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body" id="commentModalBody">
        <!-- Nội dung bình luận sẽ được load vào đây -->
        <div class="text-center py-3">Đang tải...</div>
      </div>
    </div>
  </div>
</div>

@endsection