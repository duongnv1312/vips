@extends('admin.layouts.app')

@section('content')
<h3>Danh sách tác giả</h3>
<div class="row">
	<div class="col-md-10">
        <form method="GET" action="" >
            <div class="row">
        
                {{-- Tìm kiếm theo tên tác giả --}}
                <div class="col-md-4">
                    <input type="text" name="name" class="form-control"  placeholder="Tìm tác giả..." value="{{ request('name') }}" >
                </div>
        
                {{-- Lọc theo thể loại --}}
                <div class="col-md-3">
                    <select name="category_id" class="form-control">
                        <option value="">-- Thể loại âm nhạc --</option>
        
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
        
                {{-- Sắp xếp --}}
                <div class="col-md-3">
                    <select name="sort" class="form-control">
                        <option value="">-- Sắp xếp --</option>
                        <option value="name_asc"  {{ request('sort')=='name_asc' ? 'selected':'' }}>Tên A-Z</option>
                        <option value="name_desc" {{ request('sort')=='name_desc' ? 'selected':'' }}>Tên Z-A</option>
                        <option value="stt_asc"  {{ request('sort')=='stt_asc' ? 'selected':'' }}>Theo STT tăng dần</option>
                        <option value="stt_desc"  {{ request('sort')=='stt_desc' ? 'selected':'' }}>Theo STT giảm dần</option>
                        <option value="view_desc" {{ request('sort')=='view_desc' ? 'selected':'' }}>Lượt xem giảm dần</option>
                        <option value="view_asc"  {{ request('sort')=='view_asc' ? 'selected':'' }}>Lượt xem tăng dần</option>
                    </select>
                </div>
        
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Tìm kiếm</button>
                </div>
            </div>
        </form>
    </div>
      <div class="col-md-1">
    	<a href="{{ route('admin.authors.sort.page') }}" class="btn btn-warning" style="width: 100%;" ><i class="fa fa-sort"></i>Sắp xếp</a>
    	
    </div>
    <div class="col-md-1">
    	<a href="{{ route('admin.authors.create') }}" class="btn btn-success mb-3" style="width: 100%;" >Thêm mới</a>
    </div>
</div>



<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Ảnh</th>
        <th>Tên</th>
        <th>Ngày sinh</th>
        <th>Quê quán</th>
        <th>Lượt xem</th>
        <th>Thể loại âm nhạc</th>
        <th>Thứ tự</th>
        <th>Trạng thái</th>
        <th style="width: 110px;" ></th>
    </tr>

    @foreach($authors as $author)
    @php
        $b = $author->birthday;
    
        if ($b && preg_match('/^\d{4}$/', $b)) {
            // chỉ có năm
            $birthday = "01/01/" . $b;
        } elseif ($b) {
            $fmts = ['d/m/Y', 'm/d/Y', 'Y-m-d', 'd-m-Y', 'Y/m/d'];
            $birthday = null;
    
            foreach ($fmts as $fmt) {
                $d = DateTime::createFromFormat($fmt, $b);
                if ($d && $d->format($fmt) === $b) {
                    $birthday = $d->format('d/m/Y');
                    break;
                }
            }
        } else {
            $birthday = null;
        }
    @endphp
    
    <tr>
        <td>{{ $author->id }}</td>
        <td>
            @if($author->avatar)
                <img src="{{ asset('/storage/musicans/'.$author->avatar) }}" width="120" >
            @endif
        </td>
        <td>{{ $author->name }}</td>
        <td>{{ $birthday }}</td>
        <td>{{ $author->birthplace }}</td>
        <td>{{ $author->view }}</td>
        <td>{{ $author->musicCategories->pluck('name')->join(', ') }}</td>
        <td>{{ $author->stt }}</td>
        <td class="text-center" >
            @if($author->active)
                <i class="fa fa-check-circle text-success" title="Hiển thị"></i>
            @else
                <i class="fa fa-times-circle text-danger" title="Ẩn"></i>
            @endif
        </td>
        <td>
            <a href="{{ route('admin.authors.edit', $author->id) }}" class="btn btn-warning btn-sm">Sửa</a>
            <form action="{{ route('admin.authors.destroy', $author->id) }}" method="POST" style="display:inline-block;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $authors->links() }}
@endsection