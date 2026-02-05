@extends('admin.layouts.app')

@section('content')
<style>
    #seo-notes li{
        list-style: none;
    }
</style>
<div class="container">

    <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
		<input type="hidden" id="post_id" value="{{ $post->id }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Tiêu đề ( <b id="title_count">0</b>/70 ký tự )</label>
            <input type="text" class="form-control" name="title" id="title" value="{{ $post->title }}" required oninput="updateTitleCount()" >
        </div>
		<div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" class="form-control" name="slug" id="slug" value="{{ $post->slug }}" required oninput="checkSlugEdit()" >
			<small id="slug-warning" class="text-danger d-block mt-1"></small>
            <a href="{{ url($post->slug) }}" target="_blank" >{{ url($post->slug) }}</a>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Danh mục</label>
            <select class="form-control" name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
		<div class="mb-3">
            <label for="image" class="form-label">Hình ảnh</label>
            <input type="file" class="form-control" name="image">
            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" alt="Hình ảnh bài viết" height="150" class="mt-2" >
            @endif
        </div>
         <div class="mb-3">
            <label for="content" class="form-label">Mô tả ngắn</label>
            <textarea class="form-control editor" name="excerpt" rows="5" > {{ $post->excerpt }}</textarea>
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Nội dung</label>
            <textarea class="form-control editor" name="content" rows="5" required  id="content" >{{ $post->content }}</textarea>
        </div>
	
        
		<div class="mb-3">
            <label class="form-label">Meta Title</label>
            <input type="text" class="form-control" name="meta_title" value="{{ $post->meta_title }}" id="meta_title" >
        </div>
		<div class="mb-3">
            <label class="form-label">Meta Keyword</label>
            <textarea class="form-control" name="meta_keyword" id="keyword" >{{ $post->meta_keyword }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Meta Description (<b id="meta_count">0</b>/160 ký tự)</label>
            <textarea class="form-control" name="meta_description" id="meta_description" oninput="updateMetaCount()" >{{ $post->meta_description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Trạng thái</label>
            <select class="form-control" name="status" required>
                <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Nháp</option>
                <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>Công khai</option>
            </select>
        </div>
		<div class="mb-3">
			<input type="hidden" name="seo_score" id="seo_score" value="{{ old('seo_score', $seo_score ?? 0) }}">
           <div style="font-weight: bold;">Điểm SEO: <span id="seo-score" ><?php echo $seo_score;?></span> điểm</div>
			<ul id="seo-notes" class="mt-2 text-sm text-gray-600 list-disc ps-4"></ul>
        </div>
        <button type="submit" class="btn btn-primary">Cập Nhật</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function updateSeoScoreDisplay(score) {
    const seoScoreEl = document.getElementById('seo-score');
    seoScoreEl.textContent = `${score}/100`;
    
    if (score >= 80) {
        seoScoreEl.style.color = 'green';  // xanh
    } else if (score >= 50) {
        seoScoreEl.style.color = 'orange'; // vàng/cam
    } else {
        seoScoreEl.style.color = 'red';    // đỏ
    }
}

function calculateSeoScore() {
	
	
    let title = document.getElementById('title')?.value || '';
    let meta_title = document.getElementById('meta_title')?.value || '';
    let keyword = document.getElementById('keyword')?.value || '';
    let meta_description = document.getElementById('meta_description')?.value || '';
    let content = '';
		
    if (typeof tinymce !== 'undefined') {
        let editor = tinymce.get('content');
        if (editor) {
            content = editor.getContent(); // Lấy nội dung HTML đầy đủ
        }
    } else {
        content = document.getElementById('content')?.value || '';
    }

    fetch('/seo-score', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({title, content, meta_title, keyword, meta_description})
    })
    .then(response => response.json())
    .then(data => {
     	
        updateSeoScoreDisplay(data.score);
		$('#seo_score').val(data.score);
        let notesEl = document.getElementById('seo-notes');
        notesEl.innerHTML = '';
        data.notes.forEach(note => {
            let li = document.createElement('li');
            li.textContent = note;
            notesEl.appendChild(li);
        });
    })
    .catch(err => {
        console.error('Lỗi chấm điểm SEO:', err);
    });
}

// Gắn sự kiện input cho các trường
['title', 'meta_title', 'keyword', 'meta_description'].forEach(id => {
    let el = document.getElementById(id);
    if(el) el.addEventListener('input', calculateSeoScore);
});

// Gắn sự kiện cho TinyMCE (nếu có)
if (typeof tinymce !== 'undefined') {
    tinymce.init({
        selector: '.editor',
        setup: function (editor) {
            editor.on('keyup change', function () {
                calculateSeoScore();
            });
        }
    });
}

</script>
<script>
    function updateMetaCount() {
        const textarea = document.getElementById('meta_description');
        const count = textarea.value.length;
        const counterDisplay = document.getElementById('meta_count');
        counterDisplay.textContent = count;
    
        // Gán màu theo điều kiện
        if (count < 130 || count > 180) {
            counterDisplay.style.color = 'red'; // ❌
        } else if (count >= 150 && count <= 160) {
            counterDisplay.style.color = 'green'; // ✅
        } else {
            counterDisplay.style.color = 'orange'; // ⚠️
        }
    }
    function updateTitleCount() {
        const input = document.getElementById('title');
        const count = input.value.length;
        const counterDisplay = document.getElementById('title_count');
        counterDisplay.textContent = count;
    
        if (count >= 50 && count <= 70) {
            counterDisplay.style.color = 'green';     // ✅ Tốt
        } else if ((count >= 40 && count < 50) || (count > 70 && count <= 80)) {
            counterDisplay.style.color = 'orange';    // ⚠️ Có thể chấp nhận
        } else {
            counterDisplay.style.color = 'red';       // ❌ Không nên
        }
    }
     window.onload = function() {
        updateTitleCount();
        updateMetaCount();
        calculateSeoScore();
    }
</script>
<script>
	let slugEditTimeout;

	function checkSlugEdit() {
		const slugInput = document.getElementById('slug').value;
		const postId = document.getElementById('post_id').value;

		if (slugEditTimeout) clearTimeout(slugEditTimeout);

		slugEditTimeout = setTimeout(() => {
			if (slugInput.length > 0) {
				fetch(`{{ route('admin.posts.checkSlug') }}?title=${encodeURIComponent(slugInput)}&id=${postId}`)
					.then(response => response.json())
					.then(data => {
						if (data.exists && data.slug === slugInput) {
							document.getElementById('slug-warning').innerText = 'Slug đã tồn tại, vui lòng nhập slug khác!';
						} else {
							document.getElementById('slug-warning').innerText = '';
						}
					});
			}
		}, 300);
	}
</script>
@endsection