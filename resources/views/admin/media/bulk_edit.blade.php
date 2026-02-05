@extends('admin.layouts.app')

@section('content')
@php
    $typeLabels = [
        1 => 'Slider',
        3 => 'Khách hàng tiêu biểu',
    ];
@endphp

<h2>Sửa ảnh: {{ $typeLabels[$type] ?? 'Không rõ loại ảnh' }}</h2>

<form action="{{ route('media.bulk.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <table class="table" id="mediaTable">
        <thead>
            <tr>
                <th>Tiêu đề</th>
                <th>Hình ảnh</th>
                <th>Link</th>
                <th>Nội dung</th>
                <th>Thứ tự</th>
                <th>Trạng thái</th>
                <th>Xóa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mediaList as $index => $item)
            <tr>
                <td>
                    <input type="text" name="items[{{ $index }}][title]" value="{{ $item->title }}" class="form-control" >
                    <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                    <input type="hidden" name="items[{{ $index }}][type]" value="{{ $type }}">
                </td>
                <td>
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt=""  style="display:block; margin-bottom:5px;max-width:250px;max-height:150px;">
                    @endif
                    <input type="file" name="items[{{ $index }}][image]">
                    {{-- Lưu đường dẫn hiện tại để dùng nếu không upload file mới --}}
                    <input type="hidden" name="items[{{ $index }}][image_old]" value="{{ $item->image }}">
                </td>
                <td><input type="text" name="items[{{ $index }}][link]" value="{{ $item->link }}" class="form-control"></td>
                <td><textarea name="items[{{ $index }}][content]" rows="2" class="form-control" >{{ $item->content }}</textarea></td>
                <td><input type="number" name="items[{{ $index }}][orderby]" value="{{ $item->orderby }}" class="form-control"></td>
                <td>
                    <select name="items[{{ $index }}][active]" class="form-control" >
                        <option value="1" {{ $item->active ? 'selected' : '' }}>Hiện</option>
                        <option value="0" {{ !$item->active ? 'selected' : '' }}>Ẩn</option>
                    </select>
                </td>
                <td><button type="button" onclick="removeRow(this)" class="btn btn-danger" >X</button></td>
            </tr>
            @endforeach
        </tbody>
    </table>
	<div>
		<button type="button" onclick="addRow()" class="btn btn-success" ><i class="fa fa-plus"></i> Thêm hàng</button></br></br>
		<button type="submit" class="btn btn-info"><i class="fa fa-save"></i> Lưu thay đổi</button>
		<a  href="{{ url('/admin/media') }}" class="btn btn-warning" ><i class="fa fa-angle-double-left" ></i> Thoát trang</a>
	</div>
    
   
</form>

<script>
    let rowIndex = {{ count($mediaList) }};
    
    function addRow() {
        const table = document.getElementById('mediaTable').getElementsByTagName('tbody')[0];
        const newRow = table.insertRow();
    
        newRow.innerHTML = `
            <td>
                <input type="text" name="items[${rowIndex}][title]" class="form-control">
                <input type="hidden" name="items[${rowIndex}][id]" value="">
                <input type="hidden" name="items[${rowIndex}][type]" value="{{ $type }}">
            </td>
            <td>
                <input type="file" name="items[${rowIndex}][image]" class="form-control">
            </td>
            <td>
                <input type="text" name="items[${rowIndex}][link]" class="form-control">
            </td>
            <td>
                <textarea name="items[${rowIndex}][content]" rows="2" class="form-control"></textarea>
            </td>
            <td>
                <input type="number" name="items[${rowIndex}][orderby]" value="0" class="form-control">
            </td>
            <td>
                <select name="items[${rowIndex}][active]" class="form-control">
                    <option value="1">Hiện</option>
                    <option value="0">Ẩn</option>
                </select>
            </td>
            <td>
                <button type="button" onclick="removeRow(this)" class="btn btn-danger" >X</button>
            </td>
        `;
        rowIndex++;
    }
    
    function removeRow(button) {
        button.closest('tr').remove();
    }
</script>
@endsection
