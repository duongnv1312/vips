@csrf
@if(isset($media))
    @method('PUT')
@endif
<style>
.form-group {
    margin:0px 0px 10px;
}
.form-group label{
    width: 20%;
    display: inline-block;
}
.form-group .form-control{
    width: 75%;
    display: inline-block;
}
.box_logo .form-control{
    width: 50%;
}
.box_logo img{
    max-width: 25%;
    max-height: 150px;
    background: #ededed;
}
</style>
<div class="form-group">
    <label>Tiêu đề</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $media->title ?? '') }}" required="required" >
</div>

<div class="form-group">
    <label>Link</label>
    <input type="text" name="link" class="form-control" value="{{ old('link', $media->link ?? '') }}">
</div>

<div class="form-group">
    <label>Nội dung (ghi chú)</label>
    <textarea name="content" class="form-control">{{ old('content', $media->content ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Loại</label>
    <select name="type" class="form-control" required>
        <option value="1" {{ old('type', $media->type ?? '') == 1 ? 'selected' : '' }}>Slider</option>
        <option value="2" {{ old('type', $media->type ?? '') == 2 ? 'selected' : '' }}>Banner</option>
        <option value="3" {{ old('type', $media->type ?? '') == 3 ? 'selected' : '' }}>Đối tác</option>
    </select>
</div>

<div class="form-group">
    <label>Vị trí (nếu banner)</label>
    <input type="text" name="position" class="form-control" value="{{ old('position', $media->position ?? '') }}">
</div>



<div class="form-group box_logo">
    <label>Hình ảnh</label>
    <input type="file" name="image" class="form-control" {{ isset($media) ? '' : 'required' }}>
    @if(isset($media) && $media->image)
            <img src="{{ asset('storage/' . $media->image) }}" >
    @endif
</div>
<div class="form-group">
    <label>Thứ tự</label>
    <input type="number" name="orderby" class="form-control" value="{{ old('orderby', $media->orderby ?? 0) }}">
</div>

<div class="form-group">
    <label>Hiển thị</label>
    <input type="checkbox" name="active" value="1" {{ old('active', $media->active ?? true) ? 'checked' : '' }}>
</div>
<button type="submit" class="btn btn-success">Lưu</button>