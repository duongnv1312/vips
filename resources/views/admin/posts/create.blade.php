@extends('admin.layouts.app')


@section('content')
<style>
    #seo-notes li{
        list-style: none;
    }
</style>
<div class="container">
    <h2>Thêm Bài Viết</h2>

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Tiêu đề ( <b id="title_count">0</b>/70 ký tự )</label>
            <input type="text" class="form-control" name="title" id="title" required placeholder="Tên bài viết ..."  oninput="updateTitleCount()" onblur="generateSlug(this.value)" >
        </div>	
		<div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" class="form-control"  name="slug" id="slug" value="" oninput="checkSlugManual();" required >
			<small id="slug-warning" class="text-danger d-block mt-1"></small>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Danh mục</label>
            <select class="form-control" name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
		 <div class="mb-3">
            <label for="image" class="form-label">Hình ảnh</label>
            <input type="file" class="form-control" name="image">
        </div>
        <div class="mb-3">
            <label for="content" class="form-label"   >Nội dung</label>
            <textarea class="form-control editor" name="content" rows="10" placeholder="Nội dung ..." id="content" ></textarea>
        </div>

       
		<div class="mb-3">
            <label class="form-label">Meta Title</label>
            <input type="text" class="form-control" name="meta_title" required placeholder="Meta Title ..."  id="meta_title" >
        </div>
		<div class="mb-3">
            <label class="form-label">Meta Keyword</label>
            <textarea class="form-control" name="meta_keyword" placeholder="Meta Keyword ..." id="keyword" ></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Meta Description (<b id="meta_count">0</b>/160 ký tự)</label>
            <textarea class="form-control" name="meta_description" placeholder="Meta Description ..." id="meta_description" oninput="updateMetaCount()" ></textarea>
            
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Trạng thái</label>
            <select class="form-control" name="status" required>
             	<option value="published">Công khai</option>
                <option value="draft">Nháp</option>
            </select>
        </div>
		<div class="mb-3">
			<input type="hidden" name="seo_score" id="seo_score" value="0" >
           <div style="font-weight: bold;">Điểm SEO: <span id="seo-score" >0</span> điểm</div>
			<ul id="seo-notes" class="mt-2 text-sm text-gray-600 list-disc ps-4"></ul>
        </div>
		
		
        <button type="submit" class="btn btn-primary">Thêm Bài Viết</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let titleInput = document.querySelector("input[name='title']");
        let metaTitleInput = document.querySelector("input[name='meta_title']");
    
        titleInput.addEventListener("input", function() {
            metaTitleInput.value = titleInput.value;
        });
    });
</script>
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
</script>
<script>
function generateSlug(title) {
    if (title.length > 0) {
        fetch('{{ route('admin.posts.checkSlug') }}?title=' + encodeURIComponent(title))
            .then(response => response.json())
            .then(data => {
                document.getElementById('slug').value = data.slug;

                if (data.exists) {
                    document.getElementById('slug-warning').innerText = 'Slug đã tồn tại, vui lòng nhập tiêu đề khác!';
                } else {
                    document.getElementById('slug-warning').innerText = '';
                }
            });
    }
}

let manualSlugTimeout;
function checkSlugManual() {
    const slugInput = document.getElementById('slug').value;

    if (manualSlugTimeout) clearTimeout(manualSlugTimeout);
    manualSlugTimeout = setTimeout(() => {
        if (slugInput.length > 0) {
            fetch('{{ route('admin.posts.checkSlug') }}?title=' + encodeURIComponent(slugInput))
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