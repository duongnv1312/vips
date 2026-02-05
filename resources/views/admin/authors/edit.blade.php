@extends('admin.layouts.app')

@section('content')
<h3>Sửa tác giả</h3>

<form action="{{ route('admin.authors.update', $author->id) }}" method="POST" enctype="multipart/form-data" class="row g-3">
    @csrf @method('PUT')
    @include('admin.authors.form')
    <div class="col-12">
    	<button class="btn btn-success mt-3">Cập nhật</button>
	</div>
</form>

@endsection