@extends('admin.layouts.app')

@section('content')
<div class="container">
	<form method="GET" action="{{ route('admin.authors.index') }}" class="mb-3">
    <div class="input-group" style="max-width: 300px;">
        <input type="text" name="keyword" class="form-control"
               placeholder="Tìm theo tên..."
               value="{{ request('keyword') }}">
        <button class="btn btn-primary">Tìm kiếm</button>
    </div>
</form>

    <h2>Quản lý Liên hệ</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Họ và tên</th>
                <th>Email</th>
                <th>Kiểu</th>
                <th>Trạng thái</th>
                <th>Ngày gửi</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
            <tr>
                <td><a href="#" class="view-contact-btn"  data-id="{{ $contact->id }}" >{{ $contact->name }}</a></td>
                <td>{{ $contact->email }}</td>
                <td>{!! $contact->type == '2' ? '<span style="color: #e99600;" >Đăng ký tư vấn</span>' : 'Liên hệ' !!}</td>
                <td>
                    <span class="{{ $contact->status == 'pending' ? '' : 'text-success font-weight-bold' }}">
                        {{ $contact->status == 'pending' ? 'Chưa xử lý' : 'Đã xử lý' }}
                    </span>
                </td>
                <td>{{ $contact->created_at->format('d/m/Y') }}</td>
                <td>
                	<button class="btn btn-sm btn-primary view-contact-btn" data-id="{{ $contact->id }}"><i class="fa fa-eye"></i></button>
                    <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-close"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $contacts->links() }}
</div>

@push('scripts')
<script>
    $(document).on('click', '.view-contact-btn', function () {
        const contactId = $(this).data('id');
        $('#contactModalBody').html('<div class="text-center py-3">Đang tải...</div>');
        const modal = new bootstrap.Modal(document.getElementById('contactModal'));
        modal.show();

        $.get('/admin/contacts/' + contactId, function (data) {
            $('#contactModalBody').html(data);
        }).fail(function() {
            $('#contactModalBody').html('<div class="text-danger">Không thể tải dữ liệu!</div>');
        });
    });
</script>
@endpush

<!-- Modal hiển thị chi tiết liên hệ -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="contactModalLabel">Chi tiết liên hệ</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body" id="contactModalBody">
        <div class="text-center py-3">Đang tải...</div>
      </div>
    </div>
  </div>
</div>

@endsection