@extends('admin.layouts.app')
<style>
#licenseRequestModal .modal-header{
    background: #ff9900;
    color: #fff;
    text-align: center;
    text-transform: uppercase;
    width: 100%;
    padding: 10px;
    display: block;
}
#licenseRequestModal .modal-header .btn-close{
    position: absolute;
    right: 15px;
    top: 15px;
    color: red;
}
#licenseRequestModal .modal-dialog{
    width: 1300px;
    max-width: 95%;
}
#licenseRequestModal p{
    margin-bottom: 10px;
}
#licenseRequestModalBody{
    max-height: 90vh;
    overflow: auto;
    display: block;
}
</style>
@section('content')
    <h1>Danh sách yêu cầu cấp phép</h1>

    <table class="table">
        <thead>
            <tr>
                <th>STT</th>
                <th>Loại người nộp</th>
                <th>Họ và tên</th>
                <th>Số điện thoại</th>
                <th>Email</th>
                <th>Ngày gửi</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        	@foreach($requests as $index => $item)
            <tr>
  				<td>{{ $index + 1 }}</td>
                <td>{{ $item->applicant_type == 'individual' ? 'Cá nhân' : 'Tổ chức' }}</td>
                <td>{{ $item->applicant_type == 'individual' ? $item->full_name : $item->org_name }}</td>
                <td>{{ $item->phone ?? $item->org_phone }}</td>
                <td>{{ $item->email ?? $item->org_email }}</td>
                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                <td> <button class="btn btn-sm btn-primary view-detail-btn" data-id="{{ $item->id }}"><i class="fa fa-eye"></i></button></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $requests->links() }}

<script>
$(document).ready(function(){
    $('.view-detail-btn').on('click', function(){
        var id = $(this).data('id');
        $('#licenseRequestModalBody').html('<p>Đang tải...</p>');
        $('#licenseRequestModal').modal('show');

        $.ajax({
            url: '/admin/license-requests/' + id,
            method: 'GET',
            success: function(res){
                $('#licenseRequestModalBody').html(res);
            },
            error: function(){
                $('#licenseRequestModalBody').html('<p>Lỗi tải dữ liệu</p>');
            }
        });
    });
});
</script>

<!-- Modal -->
<div class="modal fade" id="licenseRequestModal" tabindex="-1" aria-labelledby="licenseRequestModalLabel" aria-hidden="true">
  <div class="modal-dialog"> 
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="licenseRequestModalLabel">Chi tiết xin cấp phép online</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="licenseRequestModalBody">
        <p>Đang tải...</p>
      </div>
    </div>
  </div>
</div>

@endsection