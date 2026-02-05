@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Quản lý Bài Viết</h2>
    <div class="row" >
    	<div class="col-sm-10 col-md-10" >
         	<form action="{{ route('posts.index') }}" method="GET" style="position: relative;" >
				 <div class="row" >
					<div class="col-sm-5 col-md-5" >
						<input type="text" name="search" placeholder="Tìm kiếm ..." value="{{ request('search') }}" class="form-control" >
					</div>
					<div class="col-sm-5 col-md-5" >
						<input type="text" name="slug" placeholder="URL..." value="{{ request('slug') }}" class="form-control" >
					</div>
					<div class="col-sm-2 col-md2" >
						<button type="submit" class="btn btn-primary " >Tìm kiếm</button>
					</div>
				</div>
            </form>
         </div>
        
         <div class="col-sm-2 col-md-2" style="float: right;text-align: right;">
         	<a href="{{ route('posts.create') }}" class="btn btn-success mb-3">Thêm mới</a>
         </div>
	</div>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
	<div class="row" >
    	<div class="col-sm-12 col-md-12" >
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th style="width: 25%;" >Tên bài viết</th>
                        <th>Ảnh</th>
						<th style="width: 25%;" >URL</th>
                        <th>Danh mục</th>
                        <th>SEO</th>
                        <th>Ngày đăng</th>
                        <th>Trạng thái</th>
                        <th style="width: 130px;" >Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        <tr>
                            <td>{{ $post->title }}</td>
                            <td> @php
									$img = $post->image;
								@endphp

								@if($img)
									@if(strpos($img, 'vietnamcopyright.vn') !== false)
										<img src="{{ $img }}" width="120">
									@else
										<img src="{{ asset('storage/' . $img) }}" width="120">
									@endif
								@endif
                            </td>
							<td><a href="{{ url($post->slug) }}" target="_blank" >{{ url($post->slug) }}</a></td>
                            <td>{{ $post->category->name }}</td>
                             <td>
                                @if($post->seoScore)
                                    @php
                                        $score = $post->seoScore->score;
                                        if ($score >= 80) {
                                            $color = 'green';
                                        } elseif ($score >= 50) {
                                            $color = 'orange';
                                        } else {
                                            $color = 'red';
                                        }
                                    @endphp
                                    <span style="color: {{ $color }};font-weight:bold">{{ $score }}</span>
                                @endif
                            </td>
                            <td>{{ date('H:i d/m/Y', strtotime($post->created_at)) }}</td>
                            <td>
                            	@if($post->status == 'published')
                                    <span class="badge bg-success">Công khai</span>
                                @elseif($post->status == 'draft')
                                    <span class="badge bg-warning text-dark">Bản nháp</span>
                                @else
                                    <span class="badge bg-secondary">Không xác định</span>
                                @endif
                            </td>
                            <td>
                            	<a href="{{ url($post->slug) }}" target="_blank"  class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa bài viết này?')" ><i class="fa fa-close"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
	</div>

    {{ $posts->links() }}
</div>
@endsection