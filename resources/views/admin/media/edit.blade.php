@extends('admin.layouts.app')

@section('content')
<h1>Cập nhật ảnh</h1>
<form action="{{ route('media.update', $media) }}" method="POST" enctype="multipart/form-data">
    @include('admin.media.form', ['media' => $media])
</form>
@endsection