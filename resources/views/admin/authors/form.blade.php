<div class="col-md-6">
    <label class="form-label">Tên tác giả</label>
    <input type="text" name="name" value="{{ old('name', $author->name ?? '') }}" class="form-control" required>
</div>
@php
    try {
        if (!$author->birthday) {
            $birthday = null;
        } elseif (preg_match('/^\d{4}$/', $author->birthday)) {
            $birthday = "01/01/{$author->birthday}";
        } else {
            $birthday = \Carbon\Carbon::parse($author->birthday)->format('d/m/Y');
        }
    } catch (\Exception $e) {
        $birthday = null;
    }
@endphp
<div class="col-md-6">
    <label class="form-label">Ngày sinh</label>
    <input type="text" name="birthday" value="{{ old('birthday', $birthday ?? '') }}" class="form-control">
</div>
<div class="col-md-6">
    <label class="form-label">Nơi sinh</label>
    <input type="text" name="birthplace" value="{{ old('birthplace', $author->birthplace ?? '') }}" class="form-control">
</div>
<div class="col-md-6">
    <label class="form-label">Nghề nghiệp</label>
    <input type="text" name="occupation" value="{{ old('occupation', $author->occupation ?? '') }}" class="form-control">
</div>

<div class="col-md-6">
    <label class="form-label">YouTube</label>
    <input type="text" name="youtube" value="{{ old('youtube', $author->youtube ?? '') }}" class="form-control">
</div>
<div class="col-md-6">
    <label class="form-label">Facebook</label>
    <input type="text" name="facebook" value="{{ old('facebook', $author->facebook ?? '') }}" class="form-control">
</div>
<div class="col-md-12">
    <label class="form-label">Lượt xem</label>
    <input type="number" name="view" value="{{ old('view', $author->view ?? 0) }}" class="form-control">
</div>
<div class="col-md-12">
    <label class="form-label">Ảnh</label>
    <input type="file" name="avatar" class="form-control">
    @if (!empty($author->avatar))
        <img src="{{ asset('/storage/musicans/'.$author->avatar) }}" width="150" class="mt-2">
    @endif
</div>
<div class="col-12">
    <label class="form-label">Content</label>
    <textarea name="content" class="form-control editor" rows="5" >{{ old('content', $author->content ?? '') }}</textarea>
</div>
<div class="col-md-12">
    <label class="form-label">Thứ tự hiển thị</label>
    <input type="number" name="stt" value="{{ old('stt', $author->stt ?? 99) }}" class="form-control">
</div>
<div class="form-group">
    <label>Hiển thị</label>
    <select name="active" class="form-control">
        <option value="1" {{ old('active', $author->active) == 1 ? 'selected' : '' }}>Hiển thị</option>
        <option value="0" {{ old('active', $author->active) == 0 ? 'selected' : '' }}>Ẩn</option>
    </select>
</div>
<div class="col-12">
    <label class="form-label fw-bold">Thể loại nhạc</label>
    <div class="row">
        @foreach ($musicCategories as $cat)
        <div class="col-md-3">
            <label>
                <input type="checkbox" name="music_categories[]" value="{{ $cat->id }}" 
                @if (!empty($author) && $author->musicCategories->contains($cat->id)) checked @endif>
                {{ $cat->name }}
            </label>
        </div>
        @endforeach
    </div>
</div>
