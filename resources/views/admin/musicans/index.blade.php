@extends('admin.layouts.app')

@section('content')
<h2>Danh sách Nhạc Sĩ</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="row" >
<div class="col-sm-4 col-md-4" >
    <form action="{{ route('musicans.index') }}" method="GET" style="position: relative;" >
        <input type="text" name="search" placeholder="Tìm kiếm ..." value="{{ request('search') }}" class="form-control" >
        <button type="submit" class="btn btn-primary mb-3" style="position: absolute; right: 0px;  top: 0px;" >Tìm kiếm</button>
    </form>
    </div>
    <div class="col-sm-6 col-md-6" >
        <button style="float: right" id="btnAddwiki" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addwikiModal">Crawl</button>
    </div>
    <div class="col-sm-2 col-md-2" style="float: right;text-align: right;">
        <a href="{{ route('musicans.create') }}" class="btn btn-success mb-3">Thêm mới</a>
    </div>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tên</th>
            <th>Ảnh đại diện</th>
            <th>Nơi sinh</th>
            <th>Thời gian</th>
			 <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($musicans as $musican)
            <tr>
                <td>{{ $musican->name }}</td>
                <td><img src="{{  avatarMusican($musican->avatar) }}" height="150"></td>
                <td>{{ $musican->birthplace }}</td>
				<td>{{ $musican->created_at }}</td>
                <td>
                	<a href="{{ urlMusican($musican->slug) }}" target="_blank"  class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                    <a href="{{ route('musicans.edit', $musican->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                    <form action="{{ route('musicans.destroy', $musican->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')" class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Không có Nghệ Sĩ nào.</td></tr>
        @endforelse
    </tbody>
</table>

<!-- Modal Thêm mới -->
<div class="modal fade" id="addwikiModal" tabindex="-1" aria-labelledby="addwikiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addwikiModalLabel">Thêm danh sách ID</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <textarea id="wiki_ids" rows="10" class="form-control" placeholder="Nhập mỗi wiki ID trên 1 dòng..."></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="savewikis">Lưu</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
    // Lưu danh sách wiki
    $('#savewikis').click(function() {
        let wiki_ids = $('#wiki_ids').val();

        $.ajax({
            url: '{{ route("musicans.crawl") }}',
            type: 'POST',
            data: {
                wiki_ids: wiki_ids,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                alert('Đã thêm nhạc sĩ thành công!');
                location.reload();
            }
        });
    });

</script>
@endpush
