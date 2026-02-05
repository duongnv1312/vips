<div class="box-form-section">
    <h4>1. Thông tin người xin cấp phép</h4>

    <h5> @if($request->applicant_type == 'individual')
            Cá nhân
        @else
            Tổ chức
        @endif
    </h5>

    @if($request->applicant_type == 'individual')
        <p>Họ và tên: <b>{{ $request->full_name }}</b></p>
        <p>Ngày sinh: <b>{{ date('d/m/Y', strtotime($request->dob)) }}</b></p>
        <p>Số CMND/CCCD: <b>{{ $request->id_number }}</b></p>
        <p>Địa chỉ thường trú: <b>{{ $request->permanent_address }}</b></p>
        <p>Địa chỉ liên hệ: <b>{{ $request->contact_address }}</b></p>
        <p>Số điện thoại: <b>{{ $request->phone }}</b></p>
        <p>Email: <b>{{ $request->email }}</b></p>
    @else
        <p>Tên tổ chức: <b>{{ $request->org_name }}</b></p>
        <p>Mã số thuế: <b>{{ $request->tax_code }}</b></p>
        <p>Địa chỉ trụ sở: <b>{{ $request->org_address }}</b></p>
        <p>Người đại diện pháp luật: <b>{{ $request->org_representative }}</b></p>
        <p>Chức vụ: <b>{{ $request->org_position }}</b></p>
        <p>Điện thoại: <b>{{ $request->org_phone }}</b></p>
        <p>Email: <b>{{ $request->org_email }}</b></p>
    @endif
</div>

<div class="box-form-section">
    <h4>2. Thông tin tác phẩm xin cấp phép</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Tên tác phẩm</th>
                <th>Tác giả</th>
            </tr>
        </thead>
        <tbody>
            @foreach($works as $index => $work)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td><b>{{ $work->title }}</b></td>
                    <td><b>{{ $work->author }}</b></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="box-form-section">
    <h4>3. Mục đích và phạm vi sử dụng</h4>

    <p>Mục đích sử dụng: 
        <b>
        @if(is_array($request->usage))
            {{ implode(', ', array_map(fn($u) => __($u), $request->usage)) }}
        @elseif(!empty($request->usage))
            {{ __($request->usage) }}
        @else
            Không có
        @endif
        </b>
    </p>

    <p>Phạm vi sử dụng: <b>{{ $request->platform }}</b></p>
    <p>Lãnh thổ: <b>{{ $request->territory }}</b></p>
    <p>Thời hạn sử dụng: <b>{{ $request->usage_duration }}</b></p>
    <p>Số lượng bản sao: <b>{{ $request->copy_count }}</b></p>
    <p>Mô tả hình thức sử dụng: <b>{{ $request->usage_description }}</b></p>
</div>