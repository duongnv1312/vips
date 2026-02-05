<!-- ✅ jQuery phải được load đầu tiên -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- ✅ jQuery UI (nếu cần) -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<!-- ✅ Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- ✅ Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> 
<style>
    .select2-container {
        width: 100% !important;
    }
    .table thead {
           background: #c1c1c1;
    }
   #boxinfo-table tbody tr:hover,
#services-table tbody tr:hover {
    background-color: #f0f8ff; 
    cursor: move;
}

/* Đổi màu khi đang kéo */
.ui-sortable-helper {
    background-color: #f0f8ff !important; 
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
.form-control[type=file]:not(:disabled):not([readonly]) {
    cursor: pointer;
    max-width: 60%;
}
</style>
<div id="box_slider" class="box">
    <h4>Slider</h4>

    <table class="table table-bordered" id="slider-table">
        <thead>
            <tr>
                <th>Tiêu đề</th>
                <th>Mô tả</th>
                <th>Link</th>
                <th>Ảnh</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $sliders = $sections['slider']->data['items'] ?? []; @endphp
            @foreach($sliders as $index => $item)
                <tr>
                    <td><input type="text" name="sections[slider][items][{{ $index }}][title]" value="{{ $item['title'] ?? '' }}" class="form-control"></td>
                    <td><textarea name="sections[slider][items][{{ $index }}][description]" class="form-control">{{ $item['description'] ?? '' }}</textarea></td>
                    <td><input type="text" name="sections[slider][items][{{ $index }}][link]" value="{{ $item['link'] ?? '' }}" class="form-control"></td>
                    <td>
                        @if(!empty($item['image']))
                            <div style="margin-bottom: 5px;">
                                <img src="{{ asset($item['image']) }}" alt="slider" style="max-height: 60px;float: right;">
                            </div>
                        @endif
                    
                        <input type="file" name="sections[slider][items][{{ $index }}][image]" class="form-control">
                    
                        {{-- Giữ ảnh cũ nếu không upload mới --}}
                        <input type="hidden" name="sections[slider][items][{{ $index }}][image_old]" value="{{ $item['image'] ?? '' }}">
                    </td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-slider-row">X</button></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <button type="button" class="btn btn-success btn-sm" id="add-slider-row">+ Thêm slide</button>
</div>
<!-- Box info -->
<div id="box_info" class="box" >
    <h4>Box Info</h4>
    <table class="table table-bordered" id="boxinfo-table">
        <thead>
            <tr>
                <th>Tiêu đề</th>
                <th>Link</th>
                <th>Nội dung</th>
                <th>Ảnh</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $boxInfos = $sections['boxinfo']->data['items'] ?? []; @endphp
            @foreach($boxInfos as $index => $item)
                <tr>
                    <td><input type="text" name="sections[boxinfo][items][{{ $index }}][name]" value="{{ $item['name'] }}" class="form-control"></td>
                    <td><input type="text" name="sections[boxinfo][items][{{ $index }}][link]" value="{{ $item['link'] }}" class="form-control"></td>
                    <td><textarea name="sections[boxinfo][items][{{ $index }}][content]" class="form-control">{{ $item['content'] }}</textarea></td>
                    <td>
                        @if(!empty($item['image']))
                            <div style="margin-bottom: 5px;">
                                <img src="{{ asset($item['image']) }}" alt="box info image" style="max-height: 60px;float: right;">
                            </div>
                        @endif
                        <input type="file" name="sections[boxinfo][items][{{ $index }}][image]">
                        {{-- Giữ lại ảnh cũ nếu không upload ảnh mới --}}
                        <input type="hidden" name="sections[boxinfo][items][{{ $index }}][image_old]" value="{{ $item['image'] ?? '' }}">
                    </td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-boxinfo-row">X</button></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <button type="button" class="btn btn-success btn-sm" id="add-boxinfo-row">+ Thêm box</button>
</div>
<div id="box_about" class="box" >
	<h4>Giới thiệu</h4>
    
    @php
        $intro = $sections['intro']->data ?? [];
    @endphp
    
    <div class="mb-3">
        <label class="form-label" >Tiêu đề</label>
        <input type="text" name="sections[intro][title]" value="{{ $intro['title'] ?? '' }}" class="form-control" >
    </div>
    <div class="mb-3">
        <label class="form-label" >Link</label>
        <input type="text" name="sections[intro][link]" value="{{ $intro['link'] ?? '' }}" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label" >Nội dung</label>
        <div style=" width: 83%; display: inline-block;">
        	<textarea name="sections[intro][content]" class="form-control editor" rows="3">{{ $intro['content'] ?? '' }}</textarea>
        </div>
    </div>
        
       <div class="mb-3 box_logo ">
        <label class="form-label">Ảnh</label>
        <input type="file" name="sections[intro][image]" class="form-control">
    	 <div style=" width: 83%; display: inline-block;">
            @if(!empty($intro['image']))
                <div class="mb-2">
                    <img src="{{ asset($intro['image']) }}" alt="Ảnh giới thiệu" style="max-height:100px;float:right"">
                </div>
                {{-- Trường ẩn để giữ ảnh cũ --}}
                <input type="hidden" name="sections[intro][image_old]" value="{{ $intro['image'] }}">
            @endif
        </div>
    </div>
</div>
<div id="box_service" class="box">
    <h4>Dịch vụ</h4>

    <table class="table table-bordered" id="services-table">
        <thead>
            <tr>
                <th>Tên dịch vụ</th>
                <th>Icon</th>
                <th>Link</th>
                <th>Nội dung</th>
                <th>Ảnh</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $services = $sections['services']->data['items'] ?? []; @endphp
            @foreach($services as $index => $item)
                <tr>
                    <td><input type="text" name="sections[services][items][{{ $index }}][name]" value="{{ $item['name'] }}" class="form-control"></td>
                    <td><input type="text" name="sections[services][items][{{ $index }}][icon]" value="{{ $item['icon'] }}" class="form-control"></td>
                    <td><input type="text" name="sections[services][items][{{ $index }}][link]" value="{{ $item['link'] }}" class="form-control"></td>
                    <td><textarea name="sections[services][items][{{ $index }}][content]" class="form-control">{{ $item['content'] }}</textarea></td>
                    <td>
                        @if(!empty($item['image']))
                            <div style="margin-bottom: 5px;">
                                <img src="{{ asset($item['image']) }}" alt="service image" style="max-height: 60px;float:right">
                            </div>
                        @endif
                        <input type="file" name="sections[services][items][{{ $index }}][image]">
                        <input type="hidden" name="sections[services][items][{{ $index }}][image_old]" value="{{ $item['image'] ?? '' }}">
                    </td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-service-row">X</button></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <button type="button" class="btn btn-success btn-sm" id="add-service-row">+ Thêm dịch vụ</button>
</div>

<div id="box_partners" class="box">
    <h4>Khách hàng tiêu biểu</h4>

    <table class="table table-bordered" id="partners-table">
        <thead>
            <tr>
                <th>Tên đối tác</th>
                <th>Hình ảnh</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $partners = $sections['partners']->data['items'] ?? []; @endphp
            @foreach($partners as $index => $item)
                <tr>
                   
                    <td>
                        <input type="text" name="sections[partners][items][{{ $index }}][name]" value="{{ $item['name'] ?? '' }}" class="form-control">
                    </td>
                     <td>
                        <input type="file" name="sections[partners][items][{{ $index }}][image]" class="form-control">
                        <input type="hidden" name="sections[partners][items][{{ $index }}][image_old]" value="{{ $item['image'] ?? '' }}">
                        @if (!empty($item['image']))
                            <img src="{{ asset($item['image']) }}" style="height: 40px; margin-top: 5px;float: right;">
                        @endif
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-partner-row">X</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <button type="button" class="btn btn-success btn-sm" id="add-partner-row">+ Thêm logo</button>
</div>
<div id="box_blog" class="box"  >
	@php
    $selectedPosts = $sections['posts']->data['post_ids'] ?? [];
    $allPosts = \App\Models\Post::where('active', 1)->pluck('title', 'id');
    @endphp
    
    <label class="form-label" >Bài viết</label>
    <div style="display: inline-block; width: 84%;" >
    	<select name="sections[posts][post_ids][]" multiple class="form-control select2 w-100 select2" >
            @foreach($allPosts as $id => $title)
                <option value="{{ $id }}" {{ in_array($id, $selectedPosts) ? 'selected' : '' }}>{{ $title }}</option>
            @endforeach
        </select>
    </div>
</div>




<script>
    $(document).ready(function () {
        $('.select2').select2();
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Boxinfo
    let boxIndex = {{ count($boxInfos) }};
    document.getElementById('add-boxinfo-row').addEventListener('click', function () {
        const tbody = document.querySelector('#boxinfo-table tbody');
        const row = `
            <tr>
                <td><input type="text" name="sections[boxinfo][items][${boxIndex}][name]" class="form-control"></td>
                <td><input type="text" name="sections[boxinfo][items][${boxIndex}][link]" class="form-control"></td>
                <td><textarea name="sections[boxinfo][items][${boxIndex}][content]" class="form-control"></textarea></td>
                <td><input type="file" name="sections[boxinfo][items][${boxIndex}][image]"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-boxinfo-row">X</button></td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', row);
        boxIndex++;
    });
    document.body.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-boxinfo-row')) {
            e.target.closest('tr').remove();
        }
    });

    // Services
    let serviceIndex = {{ count($services) }};
    document.getElementById('add-service-row').addEventListener('click', function () {
        const tbody = document.querySelector('#services-table tbody');
        const row = `
            <tr>
                <td><input type="text" name="sections[services][items][${serviceIndex}][name]" class="form-control"></td>
                <td><input type="text" name="sections[services][items][${serviceIndex}][icon]" class="form-control"></td>
                <td><input type="text" name="sections[services][items][${serviceIndex}][link]" class="form-control"></td>
                <td><textarea name="sections[services][items][${serviceIndex}][content]" class="form-control"></textarea></td>
                <td><input type="file" name="sections[services][items][${serviceIndex}][image]"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-service-row">X</button></td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', row);
        serviceIndex++;
    });
    document.body.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-service-row')) {
            e.target.closest('tr').remove();
        }
    });

    // Slider
    let sliderIndex = {{ count($sliders) }};
    document.getElementById('add-slider-row').addEventListener('click', function () {
        const tbody = document.querySelector('#slider-table tbody');
        const row = `
            <tr>
                <td><input type="text" name="sections[slider][items][${sliderIndex}][title]" class="form-control"></td>
                <td><textarea name="sections[slider][items][${sliderIndex}][description]" class="form-control"></textarea></td>
                <td><input type="text" name="sections[slider][items][${sliderIndex}][link]" class="form-control"></td>
                <td>
                    <input type="file" name="sections[slider][items][${sliderIndex}][image]" class="form-control">
                    <input type="hidden" name="sections[slider][items][${sliderIndex}][image_old]" value="">
                </td>
                <td><button type="button" class="btn btn-danger btn-sm remove-slider-row">X</button></td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', row);
        sliderIndex++;
    });
    document.body.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-slider-row')) {
            e.target.closest('tr').remove();
        }
    });

    // Partners
    let partnerIndex = {{ count($partners) }};
    document.getElementById('add-partner-row').addEventListener('click', function () {
        const tbody = document.querySelector('#partners-table tbody');
        const row = `
            <tr>
                <td><input type="text" name="sections[partners][items][${partnerIndex}][name]" class="form-control"></td>
                <td><input type="file" name="sections[partners][items][${partnerIndex}][image]"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-partner-row">X</button></td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', row);
        partnerIndex++;
    });
    document.body.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-partner-row')) {
            e.target.closest('tr').remove();
        }
    });
});
</script>
<script>
$(function() {
    // Hàm chung cập nhật index cho từng loại section
    function updateIndexes(tableSelector, sectionName) {
        $(tableSelector + ' tbody tr').each(function(index) {
            $(this).find('input, textarea').each(function() {
                let name = $(this).attr('name');
                if (name) {
                    let regex = new RegExp(`sections\\[${sectionName}\\]\\[items\\]\\[\\d+\\]`);
                    name = name.replace(regex, `sections[${sectionName}][items][${index}]`);
                    $(this).attr('name', name);
                }
            });
        });
    }

    // Sortable cho boxinfo
    $('#boxinfo-table tbody').sortable({
        handle: 'td',
        update: function(event, ui) {
            updateIndexes('#boxinfo-table', 'boxinfo');
        }
    });

    // Sortable cho services
    $('#services-table tbody').sortable({
        handle: 'td',
        update: function(event, ui) {
            updateIndexes('#services-table', 'services');
        }
    });

    // Sortable cho slider
    $('#slider-table tbody').sortable({
        handle: 'td',
        update: function(event, ui) {
            updateIndexes('#slider-table', 'slider');
        }
    });

    // Sortable cho partners (logo đối tác)
    $('#partners-table tbody').sortable({
        handle: 'td',
        update: function(event, ui) {
            updateIndexes('#partners-table', 'partners');
        }
    });
});
</script>