<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <!-- CSS Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/style_admin.css') }}">
	
	<meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    @include('admin.layouts.header')
	
<!-- Nhúng TinyMCE từ CDN -->
<script src="{{ asset('tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>
<script>
tinymce.init({
	selector: 'textarea.editor',
	height: 500,
    plugins: [
        'advlist autolink lists link image charmap print preview anchor',
        'searchreplace visualblocks code fullscreen',
        'insertdatetime media table code help wordcount',
        'emoticons hr pagebreak directionality'
     ],
    toolbar1: 'undo redo | formatselect | fontsizeselect | fontselect | bold italic underline strikethrough | forecolor backcolor',
    toolbar2: 'alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media | table | emoticons | hr | removeformat | code fullscreen',
    menubar: 'file edit view insert format tools table help',
    branding: false,
    automatic_uploads: true,
    images_upload_credentials: true,
    image_caption: true,
	entity_encoding: 'raw', 
    
    images_upload_url: '{{ route('admin.upload-image') }}',
    images_upload_handler: function (blobInfo, success, failure) {
    var xhr = new XMLHttpRequest();
    xhr.withCredentials = true;
    xhr.open('POST', '{{ route('admin.upload-image') }}');
    xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

    xhr.onload = function() {
      var json;
      if (xhr.status !== 200) {
        failure('HTTP Error: ' + xhr.status);
        return;
      }

      json = JSON.parse(xhr.responseText);
      if (!json || typeof json.location !== 'string') {
        failure('Invalid JSON: ' + xhr.responseText);
        return;
      }

      success(json.location);
    };

    var formData = new FormData();
    formData.append('file', blobInfo.blob(), blobInfo.filename());
    xhr.send(formData);
  },

  setup: function(editor) {
    editor.on('NodeChange', function(e) {
      const imgs = editor.getBody().querySelectorAll('img[alt]:not([data-caption-added])');
      imgs.forEach(img => {
        const alt = img.getAttribute('alt');
        if (alt && !img.closest('figure')) {
          const figure = document.createElement('figure');
          const figcaption = document.createElement('figcaption');
          figcaption.innerText = alt;
          figure.classList.add('image');
          img.parentNode.insertBefore(figure, img);
          figure.appendChild(img);
          figure.appendChild(figcaption);
          img.setAttribute('data-caption-added', 'true');
        }
      });
    });
  }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch("{{ route('update.dsbaihat') }}", {
        method: "POST",
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({})
    })
    .then(res => res.json())
    .then(data => {
        console.log("Cập nhật bài hát:", data.message);
    })
    .catch(error => {
        console.error("Lỗi cập nhật bài hát:", error);
    });
});
</script>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                @include('admin.layouts.sidebar')
            </div>
            <div class="main-content">
                <main class="py-1">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>
	
	@stack('scripts')
    @include('admin.layouts.footer')

</body>
</html>