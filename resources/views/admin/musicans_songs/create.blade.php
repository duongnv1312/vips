@extends('admin.layouts.app')

@section('content')
  <link rel="stylesheet" href="{{ asset('select2') }}/select2.min.css">

<h2>{{ isset($song) ? 'Cập nhật song Nhạc sĩ' : 'Thêm song Nhạc sĩ' }}</h2>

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
    
<form action="{{ isset($song) ? route('musicans_songs.update', $song->id) : route('musicans_songs.store') }}" method="POST"  enctype="multipart/form-data">
    @csrf
    @if(isset($song))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label>Tiêu đề</label>
        <input type="text" name="title" class="form-control" required value="{{ old('title', $song->title ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Đường dẫn Youtube</label>
        <input type="text" name="link" class="form-control" required value="{{ old('link', $song->link ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Ngày phát hành</label>
        <input type="date" name="created_at" class="form-control" required value="{{ isset($song) ? date('Y-m-d', strtotime($song->created_at)) : "" }}">
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Nghệ sĩ</label>
        <select class="form-control" name="musican_id[]" id="musican_id" multiple>
            @foreach ($musicans as $musican)
                <option {{ isset($song) && $song->musican->containsStrict('id', $musican->id) ? "selected" : "" }} value="{{ $musican->id }}">{{ $musican->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- <div class="mb-3 box_logo">
        <label>Ảnh nền</label>
        <input type="file" name="thumbnail" accept=".jpg, .png, .jpeg" class="form-control" {{ isset($song) ? '' : '' }}>
        @if(isset($song) && $song->thumbnail)
                <img src="{{ thumbnailSong($song->thumbnail) }}" width="10%">
        @endif
    </div> --}}


    <button id="submit" class="btn btn-primary">{{ isset($song) ? 'Cập nhật' : 'Thêm mới' }}</button>
</form>
<script src="{{ asset('select2') }}/select2.min.js"></script>
<script>
  $(document).ready(function() {
      $("#submit").on("click",function(){
          if ($("#musican_id").val() == "") {
              alert("Chọn Nghệ sĩ !");
              return false;
          }
      });
      $("#musican_id").select2();
  });
		
</script>
@endsection
