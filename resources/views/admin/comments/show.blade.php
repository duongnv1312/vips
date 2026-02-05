<style>
    #comment .btn {
        opacity: 0.5;
        border-radius: 5px;
    }
    #comment .btn.active ,  #comment .btn:hover {
        opacity: 1;
    }
</style>
<p><strong>Bài viết :</strong>
	<a href="{{ url($comment->post->slug) }}" target="_blank">{{ $comment->post->title }}</a>
</p>
<p><strong>Họ tên:</strong> {{ $comment->name }}</p>
<p><strong>Email:</strong> {{ $comment->email }}</p>
<p><strong>Rating:</strong> @for ($i = 1; $i <= 5; $i++)
    @if ($i <= $comment->rating)
        <span style="color: gold;font-size: 24px;">&#9733;</span> {{-- Sao vàng đầy --}}
    @else
        <span style="color: #ccc;font-size: 24px;">&#9733;</span> {{-- Sao xám rỗng --}}
    @endif
@endfor</p>
<p><strong>Nội dung:</strong> {{ $comment->content }}</p>
<p><strong>Ngày gửi:</strong> {{ $comment->created_at->format('d/m/Y H:i') }}</p>
<p>
<form action="{{ route('admin.comments.update', $comment->id) }}" method="POST" id="comment" >
    @csrf @method('PUT')

    <!-- Hai nút cho "Đã duyệt" và "Chưa duyệt" -->
    <div class="btn-group mt-2">
        <button type="submit" name="active" value="1" class="btn btn-success {{ $comment->active ? 'active' : '' }}" style="margin: 0px 15px 0px 0px;" >Đã duyệt</button>
        <button type="submit" name="active" value="0" class="btn btn-warning {{ !$comment->active ? 'active' : '' }}">Chưa duyệt</button>
    </div>
</form>
</p>