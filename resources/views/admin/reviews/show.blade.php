<h3>Đánh giá bài viết</h3>

<form action="{{ route('reviews.store') }}" method="POST">
    @csrf
    <input type="hidden" name="post_id" value="{{ $post->id }}">

    <div class="mb-3">
        <label>Điểm đánh giá</label>
        <select name="rating" class="form-control">
            <option value="1">1 sao</option>
            <option value="2">2 sao</option>
            <option value="3">3 sao</option>
            <option value="4">4 sao</option>
            <option value="5">5 sao</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Bình luận</label>
        <textarea name="comment" class="form-control" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
</form>