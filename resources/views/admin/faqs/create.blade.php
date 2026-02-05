@extends('admin.layouts.app')

@section('content')
    <h1>{{ isset($faq) ? 'Sửa' : 'Thêm' }} FAQ</h1>

    <form method="POST" action="{{ isset($faq) ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
        @csrf
        @if(isset($faq)) @method('PUT') @endif

        <div class="mb-3">
            <label>Câu hỏi</label>
            <input type="text" name="question" class="form-control" value="{{ old('question', $faq->question ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label>Trả lời</label>
            <textarea name="answer" class="form-control editor" rows="5" >{{ old('answer', $faq->answer ?? '') }}</textarea>
        </div>
		<div class="mb-3">
        	<label class="form-label" >Ngôn ngữ</label>
        	<div style=" width: 83%; display: inline-block;">
                <div class="form-check">
                	<input type="radio" class="form-check-input" name="language" value="vi" checked >Tiếng việt
                	<label class="form-check-label" for="radio1"></label>
                </div>
                <div class="form-check">
                	<input type="radio" class="form-check-input"  name="language" value="en">Tiếng Anh
                	<label class="form-check-label" for="radio2"></label>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label>Thứ tự</label>
            <input type="number" name="orderby" class="form-control" value="{{ old('orderby', $faq->orderby ?? 0) }}">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" class="form-check-input" id="active" {{ old('active', $faq->active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="active">Hiển thị</label>
        </div>

        <button class="btn btn-success">Lưu</button>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form');
        form.addEventListener('submit', function () {
            if (typeof tinymce !== 'undefined') {
                tinymce.triggerSave(); // Đồng bộ dữ liệu từ TinyMCE về textarea
            }
        });
    });
</script>
@endsection