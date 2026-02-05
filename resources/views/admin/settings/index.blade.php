@extends('admin.layouts.app')

@section('content')
<style>
.form-label{
    width: 20%;
    display: inline-block;
}
.form-control{
    width: 75%;
    display: inline-block;
}
.box_logo .form-control{
    width: 50%;
}
.box_logo img{
    max-width: 25%;
    max-height: 100px;
    background: #ededed;
    padding: 10px;
}
</style>
<div class="container">
    <h2>Cấu Hình Website</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Tên Website</label>
            <input type="text" name="name" class="form-control" value="{{ $setting->name ?? '' }}">
        </div>

        <div class="mb-3 box_logo">
            <label class="form-label">Logo</label>
            <input type="file" name="logo" class="form-control">
            @if(!empty($setting->logo))
                <img src="{{ asset('storage/' . $setting->logo) }}" width="100">
            @endif
        </div>

        <div class="mb-3 box_logo">
            <label class="form-label">Logo Footer</label>
            <input type="file" name="logo_footer" class="form-control">
            @if(!empty($setting->logo_footer))
                <img src="{{ asset('storage/' . $setting->logo_footer) }}" width="100">
            @endif
        </div>
		<div class="mb-3">
            <label class="form-label">Số điện thoại ( cách nhau dấu phẩy )</label>
            <input type="text" name="phone" class="form-control" value="{{ $setting->phone ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Email ( cách nhau dấu phẩy )</label>
            <input type="text" name="email" class="form-control" value="{{ $setting->email ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="address" class="form-control" value="{{ $setting->address ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Địa chỉ ( tiếng anh )</label>
            <input type="text" name="address_en" class="form-control" value="{{ $setting->address_en ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ $setting->meta_title ?? '' }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Meta Keyword</label>
            <textarea name="meta_keyword" class="form-control">{{ $setting->meta_keyword ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control">{{ $setting->meta_description ?? '' }}</textarea>
        </div>
		<div class="mb-3">
            <label class="form-label">Facebook</label>
            <input type="text" name="facebook" class="form-control" value="{{ $setting->facebook ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Zalo</label>
            <input type="text" name="zalo" class="form-control" value="{{ $setting->zalo ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Youtube</label>
            <input type="text" name="youtube" class="form-control" value="{{ $setting->youtube ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Google</label>
            <input type="text" name="google" class="form-control" value="{{ $setting->google ?? '' }}">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Email nhận liên hệ  <a href="#" data-toggle="tooltip" title="Các email cách nhau bằng dấu phẩy"><i class="fa fa-question-circle-o"></i></a></label>
            <input type="text" name="email_contact" class="form-control" value="{{ $setting->email_contact ?? '' }}" placeholder="Các email cách nhau bằng dấu phẩy" >
        </div>
        <div class="mb-3">
            <label class="form-label">Email nhận đăng ký tư vấn <a href="#" data-toggle="tooltip" title="Các email cách nhau bằng dấu phẩy"><i class="fa fa-question-circle-o"></i></a></label>
            <input type="text" name="email_sub" class="form-control" value="{{ $setting->email_sub ?? '' }}" placeholder="Các email cách nhau bằng dấu phẩy" >
        </div>
         <div class="mb-3">
            <label class="form-label">Email nhận cấp phép Online <a href="#" data-toggle="tooltip" title="Các email cách nhau bằng dấu phẩy"><i class="fa fa-question-circle-o"></i></a></label>
            <input type="text" name="email_online" class="form-control" value="{{ $setting->email_online ?? '' }}" placeholder="Các email cách nhau bằng dấu phẩy">
        </div>
        <div class="mb-3">
            <label class="form-label">Code Header</label>
            <textarea name="code_header" class="form-control">{{ $setting->code_header ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Code Footer</label>
            <textarea name="code_footer" class="form-control">{{ $setting->code_footer ?? '' }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Lưu Cấu Hình</button>
    </form>
</div>
<script>
    $(document).ready(function(){
      $('[data-toggle="tooltip"]').tooltip();   
    });
</script>
@endsection