<!-- jQuery (nếu chưa có) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<style>
    .table thead {
        background: #c1c1c1;
    }
    .table thead tr:hover{
        background: #c1c1c1;
    }
</style>
@php
$vipItems = $sections['vip']->data['items'] ?? [];
$usageItems = $sections['usage']->data['items'] ?? [];
@endphp

<div id="box_vip" class="box">
    <h4>VIP sẽ giúp bạn</h4>

    <table class="table table-bordered" id="vip-table">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Nội dung</th>
                <th>Ảnh</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $vipItems = $sections['vip']->data['items'] ?? []; @endphp
            @foreach($vipItems as $index => $item)
                <tr>
                    <td><input type="text" name="sections[vip][items][{{ $index }}][title]" value="{{ $item['title'] ?? '' }}" class="form-control"></td>
                    <td><textarea name="sections[vip][items][{{ $index }}][content]" class="form-control">{{ $item['content'] ?? '' }}</textarea></td>
                    <td>
                        @if(!empty($item['image']))
                            <div style="margin-bottom: 5px;">
                                <img src="{{ asset($item['image']) }}" alt="vip image" style="max-height: 60px;float:right">
                            </div>
                        @endif
                        <input type="file" name="sections[vip][items][{{ $index }}][image]">
                        <input type="hidden" name="sections[vip][items][{{ $index }}][image_old]" value="{{ $item['image'] ?? '' }}">
                    </td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-vip-row">X</button></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <button type="button" class="btn btn-success btn-sm" id="add-vip-row">+ Thêm VIP</button>
</div>

<hr>

<div id="box_usage" class="box">
    <h4>Các hình thức sử dụng</h4>

    <table class="table table-bordered" id="usage-table">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Link</th>
                <th>Ảnh</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $usageItems = $sections['usage']->data['items'] ?? []; @endphp
            @foreach($usageItems as $index => $item)
                <tr>
                    <td><input type="text" name="sections[usage][items][{{ $index }}][title]" value="{{ $item['title'] ?? '' }}" class="form-control"></td>
                    <td><input type="text" name="sections[usage][items][{{ $index }}][link]" value="{{ $item['link'] ?? '' }}" class="form-control"></td>
                    <td>
                        @if(!empty($item['image']))
                            <div style="margin-bottom: 5px;">
                                <img src="{{ asset($item['image']) }}" alt="usage image" style="max-height: 60px;float:right">
                            </div>
                        @endif
                        <input type="file" name="sections[usage][items][{{ $index }}][image]">
                        <input type="hidden" name="sections[usage][items][{{ $index }}][image_old]" value="{{ $item['image'] ?? '' }}">
                    </td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-usage-row">X</button></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <button type="button" class="btn btn-success btn-sm" id="add-usage-row">+ Thêm hình thức sử dụng</button>
</div>

<script>
    // Xóa dòng
    document.querySelectorAll('.remove-vip-row').forEach(btn => {
        btn.addEventListener('click', e => e.target.closest('tr').remove());
    });
    document.querySelectorAll('.remove-usage-row').forEach(btn => {
        btn.addEventListener('click', e => e.target.closest('tr').remove());
    });

    // Thêm dòng VIP
    document.getElementById('add-vip-row').addEventListener('click', () => {
        let tbody = document.querySelector('#vip-table tbody');
        let index = tbody.querySelectorAll('tr').length;
        let row = `
            <tr>
                <td><input type="text" name="sections[vip][items][${index}][title]" class="form-control"></td>
                <td><textarea name="sections[vip][items][${index}][content]" class="form-control"></textarea></td>
                <td><input type="file" name="sections[vip][items][${index}][image]"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-vip-row">X</button></td>
            </tr>`;
        tbody.insertAdjacentHTML('beforeend', row);
        attachRemoveHandlers();
    });

    // Thêm dòng usage
    document.getElementById('add-usage-row').addEventListener('click', () => {
        let tbody = document.querySelector('#usage-table tbody');
        let index = tbody.querySelectorAll('tr').length;
        let row = `
            <tr>
                <td><input type="text" name="sections[usage][items][${index}][title]" class="form-control"></td>
                <td><input type="text" name="sections[usage][items][${index}][link]" class="form-control"></td>
                <td><input type="file" name="sections[usage][items][${index}][image]"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-usage-row">X</button></td>
            </tr>`;
        tbody.insertAdjacentHTML('beforeend', row);
        attachRemoveHandlers();
    });

    function attachRemoveHandlers() {
        document.querySelectorAll('.remove-vip-row').forEach(btn => {
            btn.onclick = e => e.target.closest('tr').remove();
        });
        document.querySelectorAll('.remove-usage-row').forEach(btn => {
            btn.onclick = e => e.target.closest('tr').remove();
        });
    }
</script>
<script>
    $(function () {
        // Kéo thả sắp xếp dòng VIP
        $("#vip-table tbody").sortable({
            handle: 'td',
            helper: fixHelper,
            placeholder: "sortable-placeholder",
            axis: "y"
        }).disableSelection();

        // Kéo thả sắp xếp dòng Usage
        $("#usage-table tbody").sortable({
            handle: 'td',
            helper: fixHelper,
            placeholder: "sortable-placeholder",
            axis: "y"
        }).disableSelection();
    });

    // Giúp fix độ rộng các cột khi kéo
    var fixHelper = function (e, ui) {
        ui.children().each(function () {
            $(this).width($(this).width());
        });
        return ui;
    };
</script>

<style>
    .sortable-placeholder {
        background-color: #f0f0f0;
        height: 50px;
        border: 2px dashed #ccc;
    }
</style>