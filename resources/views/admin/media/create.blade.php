@extends('admin.layouts.app')

@section('content')
<h1>Thêm ảnh</h1>
<form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
    @include('admin.media.form')
</form>
@endsection