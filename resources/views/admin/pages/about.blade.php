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
<h4>Thông tin</h4>

<table class="table table-bordered" id="abouts-table">
    <thead>
        <tr>
            <th>Icon</th>
            <th>Tiêu đề</th>
            <th>Nội dung</th>
            <th></th>
        </tr>
    </thead>
    <tbody id="sortable-abouts">
        @php $abouts = $sections['abouts']->data['items'] ?? []; @endphp
        @foreach($abouts as $index => $item)
            <tr>
                <input type="hidden" name="sections[abouts][items][{{ $index }}][sort]" value="{{ $index }}" class="sort-input">
                <td>
                    <input type="text" name="sections[abouts][items][{{ $index }}][icon]" value="{{ $item['icon'] }}" class="form-control" placeholder='<i class="fa fa-info text-white"></i>'>
                </td>
                <td>
                    <input type="text" name="sections[abouts][items][{{ $index }}][title]" value="{{ $item['title'] }}" class="form-control" placeholder="Tiêu đề">
                </td>
                <td>
                    <textarea name="sections[abouts][items][{{ $index }}][content]" class="form-control" rows="2" placeholder="Nội dung">{{ $item['content'] }}</textarea>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-about-row">X</button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<button type="button" class="btn btn-success btn-sm" id="add-about-row">+ Thêm dòng</button>
@push('scripts')
<script>
    $(function () {
        let aboutIndex = {{ count($abouts) }};

        // Kéo thả
        $("#sortable-abouts").sortable({
            handle: 'td',
            update: function () {
                updateSortOrder();
            }
        });

        function updateSortOrder() {
            $('#sortable-abouts tr').each(function (index) {
                $(this).find('.sort-input').val(index);
            });
        }

        $('#add-about-row').on('click', function () {
            const newRow = `
                <tr>
                    <input type="hidden" name="sections[abouts][items][${aboutIndex}][sort]" value="${aboutIndex}" class="sort-input">
                    <td><input type="text" name="sections[abouts][items][${aboutIndex}][icon]" class="form-control" placeholder='<i class="fa fa-info text-white"></i>'></td>
                    <td><input type="text" name="sections[abouts][items][${aboutIndex}][title]" class="form-control" placeholder="Tiêu đề"></td>
                    <td><textarea name="sections[abouts][items][${aboutIndex}][content]" class="form-control" rows="2" placeholder="Nội dung"></textarea></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-about-row">X</button></td>
                </tr>
            `;
            $('#sortable-abouts').append(newRow);
            aboutIndex++;
            updateSortOrder();
        });

        $('body').on('click', '.remove-about-row', function () {
            $(this).closest('tr').remove();
            updateSortOrder();
        });
    });
</script>
@endpush