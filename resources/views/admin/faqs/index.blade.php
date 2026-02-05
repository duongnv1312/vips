@extends('admin.layouts.app')

@section('content')
<style>
    #faqTable img{
        max-width: 100%;
        height: auto;
    }
     #faqTable .answer div{
        max-height: 300px;
        overflow: overlay;
    }
    #faqTable .table_th{
        width: 105px;
        padding-left: 0px;
        padding-right: 0px;
        text-align: center;
    }
</style>
    <h1>Danh sách FAQ</h1>
    <div class="row" >
    	<div class="col-md-8">
            <form action="{{ route('admin.faqs.index') }}" method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <input type="text" name="keyword" class="form-control" placeholder="Tìm theo câu hỏi..." value="{{ request('keyword') }}">
                </div>
                <div class="col-sm-3 col-md-3">
                    <select name="language" class="form-control">
                        <option value="" {{ request('language') == '' ? 'selected' : '' }}>-- Chọn ngôn ngữ --</option>
                        <option value="vi" {{ request('language') == 'vi' ? 'selected' : '' }}>Tiếng Việt</option>
                        <option value="en" {{ request('language') == 'en' ? 'selected' : '' }}>Tiếng Anh</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </div>
            </form>
        </div>
    	<div class="col-md-4" style="text-align: right;" >
        	<a href="{{ route('admin.faqs.create') }}" class="btn btn-success mb-2">+ Thêm FAQ</a>
    	</div>
    	
	</div>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered" id="faqTable" >
        <thead>
            <tr>
                <th>STT</th>
                <th>Câu hỏi</th>
                <th style="width: 60%;" >Đáp án</th>
                <th class="table_th" >Trạng thái</th>
                <th class="table_th" >Thứ tự</th>
                <th class="table_th" >Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($faqs as $key => $faq)
                <tr>
                    <td>{{ $faqs->firstItem() + $key }}</td>
                    <td>{{ $faq->question }}</td>
                    <td class="answer" ><div>{!! $faq->answer !!}</div></td>
                    <td>{{ $faq->active ? 'Hiển thị' : 'Ẩn' }}</td>
                    <td>{{ $faq->orderby }}</td>
                    <td>
                        <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Xác nhận xóa?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Không có kết quả phù hợp.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $faqs->appends(['keyword' => request('keyword')])->links() }}
@endsection