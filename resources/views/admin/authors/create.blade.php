@extends('admin.layouts.app')

@section('content')
<h3>Thêm tác giả</h3>

<form action="{{ route('admin.authors.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
    @csrf
    @include('admin.authors.form')
    <div class="col-12">
    	<button class="btn btn-primary mt-3">Lưu lại</button>
	</div>
</form>

@endsection