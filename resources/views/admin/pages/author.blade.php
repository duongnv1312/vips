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
<h4>Lợi ích</h4>
@php
    $intro = json_decode($sections['intro']->data ?? '{}', true);
@endphp

<div class="mb-3 box_logo">
    <label class="form-label">Ảnh</label>
    <input type="file" name="sections[intro][image]" class="form-control">

    <div style="width: 83%; display: inline-block;">
        @if(!empty($intro['image']))
            <div class="mb-2">
                {{-- Hiển thị ảnh thực tế --}}
                <img src="{{ asset($intro['image']) }}" alt="Ảnh giới thiệu" style="max-height:100px; float:right;">
            </div>
            {{-- Giữ lại ảnh cũ khi submit --}}
            <input type="hidden" name="sections[intro][image_old]" value="{{ $intro['image'] }}">
        @else
            <p>Chưa có ảnh</p>
        @endif
    </div>
</div>
<table class="table table-bordered" id="benefits-table">
    <thead>
        <tr>
            <th>Icon</th>
            <th>Nội dung</th>
            <th></th>
        </tr>
    </thead>
    <tbody id="sortable-benefits">
        @php $benefits = $sections['benefits']->data['items'] ?? []; @endphp
        @foreach($benefits as $index => $item)
            <tr>
                <td>
                    <input type="text" name="sections[benefits][items][{{ $index }}][icon]" value="{{ $item['icon'] ?? '' }}" class="form-control" placeholder='<i class="fa fa-check"></i>'>
                </td>
                <td>
                    <textarea name="sections[benefits][items][{{ $index }}][content]" class="form-control" rows="2" placeholder="Nội dung">{{ $item['content'] ?? '' }}</textarea>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-benefit-row">X</button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<button type="button" class="btn btn-success btn-sm" id="add-benefit-row">+ Thêm lợi ích</button>
<script>
    $(document).ready(function () {
        let benefitIndex = {{ count($benefits) }};

        $('#add-benefit-row').click(function () {
            let newRow = `
                <tr>
                    <td><input type="text" name="sections[benefits][items][${benefitIndex}][icon]" class="form-control" placeholder='<i class="fa fa-check"></i>'></td>
                    <td><textarea name="sections[benefits][items][${benefitIndex}][content]" class="form-control" rows="2" placeholder="Nội dung"></textarea></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-benefit-row">X</button></td>
                </tr>
            `;
            $('#sortable-benefits').append(newRow);
            benefitIndex++;
        });

        $(document).on('click', '.remove-benefit-row', function () {
            $(this).closest('tr').remove();
        });
    });
</script>