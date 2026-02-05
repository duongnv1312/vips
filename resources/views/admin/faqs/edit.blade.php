@extends('admin.layouts.app')

@section('content')
    <h1>Chỉnh sửa FAQ</h1>

    <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Câu hỏi:</label>
            <input type="text" name="question" class="form-control" value="{{ old('question', $faq->question) }}" required>
        </div>

        <div class="mb-3">
            <label>Trả lời:</label>
            <textarea name="answer" class="form-control editor" rows="5" required>{{ old('answer', $faq->answer) }}</textarea>
        </div>
		<div class="mb-3">
        	<label class="form-label" >Ngôn ngữ</label>
        	<div style=" width: 83%; display: inline-block;">
                <div class="form-check">
                	<input type="radio" class="form-check-input" name="language" value="vi" {{ $faq->language == 'vi' ? 'checked' : '' }}  >Tiếng việt
                	<label class="form-check-label" for="radio1"></label>
                </div>
                <div class="form-check">
                	<input type="radio" class="form-check-input"  name="language" value="en" {{ $faq->language == 'en' ? 'checked' : '' }}>Tiếng Anh
                	<label class="form-check-label" for="radio2"></label>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label>Thứ tự:</label>
            <input type="number" name="orderby" class="form-control" value="{{ old('orderby', $faq->orderby) }}">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="active" class="form-check-input" id="active" {{ $faq->active ? 'checked' : '' }}>
            <label class="form-check-label" for="active">Hiển thị</label>
        </div>

        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
@endsection