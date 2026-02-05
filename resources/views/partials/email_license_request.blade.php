<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Yêu cầu cấp phép</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; background: #f9f9f9; }
        .container { width: 100%; max-width: 700px; margin: 0 auto; background: #fff; padding: 20px; border: 1px solid #ddd; }
        h2 { color: #0066cc; }
        h3 { border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 15px; }
        p { margin: 5px 0; }
        .label { font-weight: bold; display: inline-block; width: 200px; vertical-align: top; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 8px; text-align: left; }
        .footer { margin-top: 30px; font-size: 12px; color: #888; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
    	
        <h2>YÊU CẦU CẤP PHÉP ONLINE</h2>

        <!-- Thông tin người yêu cầu -->
        <h3>1. Thông tin người yêu cầu</h3>

        <p><span class="label">Loại người yêu cầu:</span> {{ $license->applicant_type == 'individual' ? 'Cá nhân' : 'Tổ chức' }}</p>

        @if($license->applicant_type == 'individual')
            <p><span class="label">Họ tên:</span> {{ $license->full_name }}</p>
            <p><span class="label">Ngày sinh:</span> {{ date('d/m/Y', strtotime($license->dob)) }}</p>
            <p><span class="label">Số giấy tờ:</span> {{ $license->id_number }}</p>
            <p><span class="label">Địa chỉ thường trú:</span> {{ $license->permanent_address }}</p>
            <p><span class="label">Địa chỉ liên hệ:</span> {{ $license->contact_address }}</p>
            <p><span class="label">Điện thoại:</span> {{ $license->phone }}</p>
            <p><span class="label">Email:</span> {{ $license->email }}</p>
        @else
            <p><span class="label">Tên tổ chức:</span> {{ $license->org_name }}</p>
            <p><span class="label">Mã số thuế:</span> {{ $license->tax_code }}</p>
            <p><span class="label">Địa chỉ:</span> {{ $license->org_address }}</p>
            <p><span class="label">Người đại diện:</span> {{ $license->org_representative }}</p>
            <p><span class="label">Chức vụ:</span> {{ $license->org_position }}</p>
            <p><span class="label">Số điện thoại:</span> {{ $license->org_phone }}</p>
            <p><span class="label">Email:</span> {{ $license->org_email }}</p>
        @endif

        <!-- Danh sách tác phẩm -->
        <h3>2. Danh sách tác phẩm</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên tác phẩm</th>
                    <th>Tác giả</th>
                </tr>
            </thead>
            <tbody>
                @foreach($works as $index => $work)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $work->title }}</td>
                    <td>{{ $work->author }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Mục đích sử dụng -->
        <h3>3. Mục đích & phạm vi sử dụng</h3>
        <p><span class="label">Mục đích sử dụng:</span> 
            @if(is_array($license->usage))
                {{ implode(', ', array_map(fn($u) => __($u), $license->usage)) }}
            @else
                {{ __($license->usage) }}
            @endif
        </p>
        <p><span class="label">Nền tảng:</span> {{ $license->platform }}</p>
        <p><span class="label">Lãnh thổ:</span> {{ $license->territory }}</p>
        <p><span class="label">Thời hạn sử dụng:</span> {{ $license->usage_duration }}</p>
        <p><span class="label">Số bản sao:</span> {{ $license->copy_count }}</p>
        <p><span class="label">Mô tả sử dụng:</span> {{ $license->usage_description }}</p>

        <div class="footer">
        	Email này được tạo tự động từ hệ thống. Có đề gì cần hỗ trợ xin liên hệ kỹ thuật BHMedia hainh@bhmedia.vn, duongnv@bhmedia.vn; hoặc chat trực tiếp với bộ phận kỹ thuật để được hỗ trợ.
            
        </div>
    </div>
</body>
</html>