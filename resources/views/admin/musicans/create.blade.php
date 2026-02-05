@extends('admin.layouts.app')

@section('content')
<h2>{{ isset($musican) ? 'Cập nhật Nghệ sĩ' : 'Thêm Nghệ sĩ' }}</h2>

{{-- Hiển thị lỗi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
<form action="{{ isset($musican) ? route('musicans.update', $musican->id) : route('musicans.store') }}" method="POST"  enctype="multipart/form-data">
    @csrf
    @if(isset($musican))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label>Tên</label>
        <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $musican->name ?? '') }}">
         <input type="hidden" name="slug" id="slug" class="form-control"  value="{{ old('slug', $musican->slug ?? '') }}">
    </div>
    <div class="mb-3">
        <label>Lượt xem</label>
        <input type="number" name="view"  class="form-control" required value="{{ old('view', $musican->view ?? '') }}">
    </div>
    <div class="mb-3 box_logo">
        <label>Ảnh đại diện</label>
        <input type="file" name="avatar" accept=".jpg, .png, .jpeg" class="form-control" {{ isset($musican) ? '' : '' }}>
        @if(isset($musican) && $musican->avatar)
                <img src="{{ avatarMusican($musican->avatar) }}" width="10%">
        @endif
    </div>
    <div class="mb-3">
        <label>Năm sinh </label>
        <input type="text" name="birthday" class="form-control"  value="{{ old('birthday', $musican->birthday ?? '') }}">
    </div>
    <div class="mb-3">
        <label>Quê quán </label>
        <input type="text" name="birthplace" class="form-control"  value="{{ old('birthplace', $musican->birthplace ?? '') }}"> 
    </div>
    <div class="mb-3">
        <label>Nghề nghiệp </label>
        <input type="text" name="occupation" class="form-control"  value="{{ old('occupation', $musican->occupation ?? '') }}" required>
    </div>

    {{-- <div class="mb-3">
        <label>Thể loại </label>
        <input type="text" name="genre" class="form-control"  value="{{ old('genre', $musican->genre ?? '') }}" required>
    </div> --}}

    <div class="mb-3">
        <label for="genre" class="form-label">Thể loại </label>
        <select class="form-control" name="genre">
            @if(isset($musican))
                <option value="{{ $musican->genre }}">{{ $musican->genre }}</option>
            @endif
            <option value="Nhạc Pop, Ballad">Nhạc Pop, Ballad</option>
            <option value="Nhạc Trẻ">Nhạc Trẻ</option>
            <option value="Nhạc Trữ Tình Bolero">Nhạc Trữ Tình Bolero</option>
            <option value="Nhạc Dân Ca Cải Lương">Nhạc Dân Ca Cải Lương</option>
            <option value="Nhạc Thiếu Nhi">Nhạc Thiếu Nhi</option>
        </select>
    </div>

    {{-- <div class="mb-3">
        <label>Youtube </label>
        <input type="text" name="youtube" class="form-control"  value="{{ old('youtube', $musican->youtube ?? '#') }}">
    </div>
    <div class="mb-3">
        <label>Facebook </label>
        <input type="text" name="facebook" class="form-control"  value="{{ old('facebook', $musican->facebook ?? '#') }}">
    </div> --}}
    <div class="mb-3">
        <label>Thông tin </label>
        <textarea name="content" id="content" class="form-control" >{!! old('content', $musican->content ?? '') !!}</textarea>
    </div>
    <button class="btn btn-primary">{{ isset($musican) ? 'Cập nhật' : 'Thêm mới' }}</button>
</form>
 <script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/super-build/ckeditor.js"></script>
 <script>
$(document).ready(function(){
    $("#name").keyup(function(){
        name = $(this).val(); 
        $("#slug").val(ChangeToSEO(name));
    });
});
    function ChangeToSEO(seo){
        // Chuyển hết sang chữ thường
        seo = seo.toLowerCase();     
    
        // xóa dấu
        seo = seo.replace(/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/g, 'a');
        seo = seo.replace(/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/g, 'e');
        seo = seo.replace(/(ì|í|ị|ỉ|ĩ)/g, 'i');
        seo = seo.replace(/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/g, 'o');
        seo = seo.replace(/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/g, 'u');
        seo = seo.replace(/(ỳ|ý|ỵ|ỷ|ỹ)/g, 'y');
        seo = seo.replace(/(đ)/g, 'd');
    
        // Xóa ký tự đặc biệt
        seo = seo.replace(/([^0-9a-z-\s])/g, '');
    
        // Xóa khoảng trắng thay bằng ký tự -
        seo = seo.replace(/(\s+)/g, '-');
        
        // Xóa ký tự - liên tiếp
        seo = seo.replace(/-+/g, '-');
    
        // xóa phần dự - ở đầu
        seo = seo.replace(/^-+/g, '');
    
        // xóa phần dư - ở cuối
        seo = seo.replace(/-+$/g, '');
    
        // return
        return seo;
    }


        CKEDITOR.ClassicEditor.create(document.getElementById("content"), {
                // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format

                toolbar: {
                    items: [
                        'selectAll', '|',
                        'heading', '|',
                        'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                        'bulletedList', 'numberedList', 'todoList', '|',
                        'outdent', 'indent', '|',
                        'undo', 'redo',
                        '-',
                        'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                        'alignment', '|',
                        'link', 'blockQuote',  'codeBlock', 'htmlEmbed', '|',
                        'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                        'textPartLanguage', '|',
                        'sourceEditing'
                    ],
                    shouldNotGroupWhenFull: true
                },
                // Changing the language of the interface requires loading the language file using the <script> tag.
                // language: 'es',
                list: {
                    properties: {
                        styles: true,
                        startIndex: true,
                        reversed: true
                    }
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                        { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                        { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                    ]
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/editor-placeholder.html#using-the-editor-configuration
                placeholder: 'Thông tin tiểu sử nghệ sĩ',
                // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
                fontFamily: {
                    options: [
                        'default',
                        'Arial, Helvetica, sans-serif',
                        'Courier New, Courier, monospace',
                        'Georgia, serif',
                        'Lucida Sans Unicode, Lucida Grande, sans-serif',
                        'Tahoma, Geneva, sans-serif',
                        'Times New Roman, Times, serif',
                        'Trebuchet MS, Helvetica, sans-serif',
                        'Verdana, Geneva, sans-serif'
                    ],
                    supportAllValues: true
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
                fontSize: {
                    options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                    supportAllValues: true
                },
                // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
                // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
                htmlSupport: {
                    allow: [
                        {
                            name: /.*/,
                            attributes: true,
                            classes: true,
                            styles: true
                        }
                    ]
                },
                // Be careful with enabling previews
                // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
                htmlEmbed: {
                    showPreviews: true
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
                link: {
                    decorators: {
                        addTargetToExternalLinks: true,
                        defaultProtocol: 'https://',
                        toggleDownloadable: {
                            mode: 'manual',
                            label: 'Downloadable',
                            attributes: {
                                download: 'file'
                            }
                        }
                    }
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
                mention: {
                    feeds: [
                        {
                            marker: '@',
                            feed: [
                                '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                '@sugar', '@sweet', '@topping', '@wafer'
                            ],
                            minimumCharacters: 1
                        }
                    ]
                },
                // The "super-build" contains more premium features that require additional configuration, disable them below.
                // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
                removePlugins: [
                    // These two are commercial, but you can try them out without registering to a trial.
                    // 'ExportPdf',
                    // 'ExportWord',
                    'CKBox',
                    'CKFinder',
                    'EasyImage',
                    // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                    // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                    // Storing images as Base64 is usually a very bad idea.
                    // Replace it on production website with other solutions:
                    // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                    // 'Base64UploadAdapter',
                    'RealTimeCollaborativeComments',
                    'RealTimeCollaborativeTrackChanges',
                    'RealTimeCollaborativeRevisionHistory',
                    'PresenceList',
                    'Comments',
                    'TrackChanges',
                    'TrackChangesData',
                    'RevisionHistory',
                    'Pagination',
                    'WProofreader',
                    // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
                    // from a local file system (file://) - load this site via HTTP server if you enable MathType
                    'MathType'
                ]
            });
 </script>
@endsection
