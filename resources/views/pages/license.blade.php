@extends('layouts.app')

@section('title', __('messages.apply_license_online'))
@section('meta_title', __('messages.apply_license_online'))
@section('meta_description', (!empty($settings) ? $settings->meta_description : ''))
@section('meta_keywords', $settings->meta_keyword ?? '')

@section('content')
<style>
.radio-group input {
    height: 25px;
    padding: 0 15px;
    width: 20px;
    margin: 0px 10px 0px 0px;
}
.radio-group {
    display: flex;
    gap: 20px;
    align-items: center;
}
.radio-group label {
    margin: 0;
    display: flex;
    align-items: center;
    font-weight: bold;
}
.form-section {
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 10px 20px;
    margin-bottom: 30px;
    align-items: center;
    margin: 15px 0px;
}

.form-section label {
    font-weight: bold;
    margin-bottom: 5px;
}

.form-section input {
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
    width: 100%;
    height: 36px;
}
.form-section textarea {
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
}
.form-section input:focus {
    border-color: #007bff;
    outline: none;
}

.organization-fields {
    display: none;
}
#box_email{
    display:none;
}
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<section id="hero" class="hero section dark-background">
      <div class="overlay_bg"></div>
      <div class="container text-center" >
        <div class="row justify-content-center">
            <h1>{{ __('messages.apply_license_online') }}</h1>
          </div>
      </div>
</section>
<section class="service-online" >
	<div class="container " >
		@if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <form action="{{ route('license.request.submit') }}" method="POST">
            @csrf
           <div class="box-form-section">
                <h3>1. {{ __('messages.applicant_info') }}</h3>
            
                <h4>{{ __('messages.applicant_type') }}:</h4>
                <div class="radio-group">
                    <label><input type="radio" name="applicant_type" value="individual" checked> {{ __('messages.individual') }}</label>
                    <label><input type="radio" name="applicant_type" value="organization"> {{ __('messages.organization') }}</label>
                </div>
            
                <div class="individual-fields" style="display: block;">
                    <div class="form-section">
                        <label>{{ __('messages.full_name') }} <span class="color-red">*</span></label>
                        <input type="text" name="full_name" required placeholder="{{ __('messages.full_name') }}">
            
                        <label>{{ __('messages.date_of_birth') }}</label>
                        <input type="date" name="dob" placeholder="{{ __('messages.date_of_birth') }}">
            
                        <label>{{ __('messages.id_number') }} <span class="color-red">*</span></label>
                        <input type="text" name="id_number" required placeholder="{{ __('messages.id_number') }}" >
            
                        <label>{{ __('messages.permanent_address') }}</label>
                        <input type="text" name="permanent_address" placeholder="{{ __('messages.permanent_address') }}">
            
                        <label>{{ __('messages.contact_address') }}</label>
                        <input type="text" name="contact_address" placeholder="{{ __('messages.contact_address') }}">
            
                        <label>{{ __('messages.phone') }} <span class="color-red">*</span></label>
                        <input type="tel" name="phone" required placeholder="{{ __('messages.phone') }}">
            
                        <label>{{ __('messages.email') }} <span class="color-red">*</span></label>
                        <input type="email" name="email" required placeholder="{{ __('messages.email') }}">
                    </div>
                </div>
            
                <div class="organization-fields" style="display: none;">
                    <div class="form-section">
                        <label>Tên tổ chức <span class="color-red">*</span></label>
                        <input type="text" name="org_name" placeholder="Tên công ty / tổ chức ">
            
                        <label>Mã số thuế <span class="color-red">*</span></label>
                        <input type="text" name="tax_code" placeholder="Mã số thuế">
            
                        <label>Địa chỉ trụ sở chính <span class="color-red">*</span></label>
                        <input type="text" name="org_address" placeholder="Địa chỉ trụ sở chính">
            
                        <label>Người đại diện pháp luật</label>
                        <input type="text" name="org_representative" placeholder="Người đại diện pháp luật">
            
                        <label>Chức vụ người đại diện</label>
                        <input type="text" name="org_position" placeholder="Chức vụ người đại diện">
            
                        <label>Số điện thoại liên hệ <span class="color-red">*</span></label>
                        <input type="tel" name="org_phone" placeholder="Số điện thoại">
            
                        <label>Email liên hệ <span class="color-red">*</span></label>
                        <input type="email" name="org_email" placeholder="Email">
                    </div>
                </div>
            </div>
        
            <div class="box-form-section">
                <h3>2. {{ __('messages.licensed_works') }}  <button type="button" class="btn btn-sm btn-primary" onclick="addWorkRow()">+ {{ __('messages.add_work') }}</button></h3>
            
                <table class="table table-bordered" id="works-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>{{ __('messages.work_title') }} <span class="color-red">*</span></th>
                            <th>{{ __('messages.author') }}</th>
                            <th>{{ __('messages.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><input type="text" name="works[0][title]" class="form-control title-input" required placeholder="{{ __('messages.work_title') }}"></td>
                            <td><input type="text" name="works[0][author]" class="form-control author-input" placeholder="{{ __('messages.author') }}" ></td>
                            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">{{ __('messages.delete') }}</button></td>
                        </tr>
                    </tbody>
                </table>
            
               
            </div>
        
            <div class="box-form-section">
                <h3>3. {{ __('messages.purpose_scope_use') }}</h3>
        
                <label>{{ __('messages.purpose_use') }}:</label>
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" name="usage[]" value="Biểu diễn công cộng" >
                        <label>{{ __('messages.public_performance') }}</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="usage[]" value="Sao chép" >
                        <label>{{ __('messages.reproduction') }}</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="usage[]" value="Phân phối" >
                        <label>{{ __('messages.distribution') }}</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="usage[]" value="Truyền đạt đến công chúng">
                        <label>{{ __('messages.communication_public') }}</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="usage[]" value="Làm tác phẩm phái sinh" >
                        <label>{{ __('messages.derivative_work') }}</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="usage[]" value="Sử dụng đồng bộ hóa" >
                        <label>{{ __('messages.synchronization') }}</label>
                    </div>
                </div>

        		<div class="form-section ">
                    <label>{{ __('messages.scope_use') }}</label>
                    <input type="text" name="platform" placeholder="{{ __('messages.platform_example') }}...">
            
                    <label>{{ __('messages.territory') }}</label>
                    <input type="text" name="territory" placeholder="{{ __('messages.territory_example') }}...">
            
                    <label>{{ __('messages.duration_of_use') }}</label>
                    <input type="text" name="usage_duration" placeholder="{{ __('messages.from_to_date') }}...">
            
                    <label>{{ __('messages.number_of_copies') }}</label>
                    <input type="text" name="copy_count" placeholder="{{ __('messages.number_of_copies') }}..." >
            
                    <label>{{ __('messages.use_description') }}</label>
                    <textarea name="usage_description" rows="3" placeholder="{{ __('messages.content') }}..." ></textarea>
                </div>
            </div>
        
            <div class="box-form-section">
                <button type="submit" class="btn_submit" >{{ __('messages.submit_request') }}</button>
            </div>
        </form>
    </div>
</section>
 @include('partials.faq')

 @include('partials.post')
<script>
function toggleApplicantFields() {
    // Lấy giá trị của applicant_type
    const applicantType = document.querySelector('input[name="applicant_type"]:checked').value;

    const individualFields = document.querySelector('.individual-fields');
    const organizationFields = document.querySelector('.organization-fields');

    // Ẩn/hiện các trường dựa trên loại người xin cấp phép
    if (applicantType === 'individual') {
        individualFields.style.display = 'block';
        organizationFields.style.display = 'none';
    } else {
        individualFields.style.display = 'none';
        organizationFields.style.display = 'block';
    }

    // Cập nhật trường required
    const requiredIndividual = ['full_name', 'id_number', 'phone', 'email'];
    const requiredOrganization = ['org_name', 'tax_code', 'org_address', 'org_phone', 'org_email'];

    // Đặt thuộc tính 'required' cho các trường cá nhân
    document.querySelectorAll('.individual-fields input').forEach(input => {
        if (applicantType === 'individual' && requiredIndividual.includes(input.name)) {
            input.setAttribute('required', 'required');
        } else {
            input.removeAttribute('required');
        }
    });

    // Đặt thuộc tính 'required' cho các trường tổ chức
    document.querySelectorAll('.organization-fields input').forEach(input => {
        if (applicantType === 'organization' && requiredOrganization.includes(input.name)) {
            input.setAttribute('required', 'required');
        } else {
            input.removeAttribute('required');
        }
    });
}

// Lắng nghe sự kiện thay đổi trên các radio button
document.querySelectorAll('input[name="applicant_type"]').forEach(radio => {
    radio.addEventListener('change', toggleApplicantFields);
});

// Chạy khi trang tải
document.addEventListener('DOMContentLoaded', toggleApplicantFields);
</script>
<script>
    let workIndex = 1;

    function addWorkRow() {
        const tableBody = document.querySelector('#works-table tbody');
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>${workIndex + 1}</td>
            <td><input type="text" name="works[${workIndex}][title]" class="form-control title-input" required placeholder="{{ __('messages.work_title') }}"></td>
            <td><input type="text" name="works[${workIndex}][author]" class="form-control author-input" placeholder="{{ __('messages.author') }}" ></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">{{ __('messages.delete') }}</button></td>
        `;

        tableBody.appendChild(row);
        workIndex++;
    }

    function removeRow(button) {
        const row = button.closest('tr');
        row.remove();
        updateSTT();
    }

    function updateSTT() {
        const rows = document.querySelectorAll('#works-table tbody tr');
        rows.forEach((row, index) => {
            row.children[0].textContent = index + 1;
        });
    }
    
</script>
<script>
$(document).ready(function () {
    // Gợi ý tên tác phẩm (title)
    $(document).on('focus', '.title-input', function () {
        $(this).autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: '{{ route('media.suggestCombined') }}',
                    data: {
                        term: request.term,
                        field: 'title'
                    },
                    success: function (data) {
                        response(data);
                    }
                });
            },
            minLength: 2
        });
    });

    // Gợi ý tên tác giả (writer)
    $(document).on('focus', '.author-input', function () {
        $(this).autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: '{{ route('media.suggestCombined') }}',
                    data: {
                        term: request.term,
                        field: 'writer'
                    },
                    success: function (data) {
                        response(data);
                    }
                });
            },
            minLength: 2
        });
    });
});
</script>
@endsection