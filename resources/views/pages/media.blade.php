@extends('layouts.app')

@section('title', 'Danh mục tác phẩm | ' . (!empty($settings) ? $settings->name : ''))
@section('meta_title', 'Danh mục tác phẩm | ' . (!empty($settings) ? $settings->meta_title : ''))
@section('meta_description', 'Danh mục tác phẩm ' . (!empty($settings) ? $settings->meta_description : ''))
@section('meta_keywords', $settings->meta_keyword ?? '')

@section('content')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<style>
.dataTables_wrapper .dataTables_paginate .paginate_button, .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
    border-color: #eb5f19 !important;
    color: #eb5f19 !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button:hover, .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover, .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
    background: #eb5f19 !important;
    border-color: #eb5f19;
    color: #fff !important;
}
</style>
<meta name="csrf-token" content="{{ csrf_token() }}">
<main class="page-content ">
	<section id="hero" class="hero section dark-background animate__animated animate__zoomIn">
          <div class="overlay_bg"></div>
          <div class="container text-center" >
            <div class="row justify-content-center">
                <h1>{{ __('messages.lookup_title') }}</h1>
              </div>
          </div>
    </section>
<div class="container">
		<div class="box_title_178 row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-12">
				<h2 class="h2-title-sub">{{ __('messages.music_usage_vips') }}</h2>
			</div>
		</div>
		
		<div class="row" style="display: block;">
			<div class="col-lg-9 col-md-9 col-sm-9 col-12">
				<div class="panel filterable " style="background: none;box-shadow: none;" >
    				<div class="row" >
    					<div class="col-lg-6 col-md-6 col-sm-6">
    						<p class="panel-title">{{ __('messages.search') }}</p>
    					</div>
    					<!-- 
    					<div class="col-lg-6 col-md-6 col-sm-6">
    						<a href="javascript:void(0)" class="btn btn-info " data-toggle="modal" data-target="#myModal" style="float: right;" >Xem Lyric</a>
    					</div>
    					 -->
    				</div>
    				<div class="col-md-2 col-xs-12" style="padding: 0px; text-align: right; position: absolute; right: 0px; margin: -45px 30px 0px 0px;" ></div>
					<!-- Form {{ __('messages.search') }} -->
					<form method="get" class="table-responsive form_media"  id="searchForm"  >
						<div class="row">
							<div class="col-md-5 col-sm-5 col-xs-12 col_form position-relative">
								<input type="text" class="form-control" placeholder="{{ __('messages.song_title') }}" id="searchTitle" value="{{ request()->input('title') }}" >
								<div id="suggestionsBoxTitle" ></div>
							</div>
							<div class="col-md-5 col-sm-5 col-xs-12 col_form position-relative">
								<input type="text" class="form-control" placeholder="{{ __('messages.author') }}" id="searchWriter" value="{{ request()->input('writer') }}" >
								<div id="suggestionsBoxWriter"></div>
							</div>
							<div class="col-md-2 col-sm-2 col-xs-12 col_form">
								<button type="submit" class="rgb-btn animated-button1" style="height: 34px; padding: 0px 7px;font-weight: normal;display:block;border-radius: 10px;font-size: 16px;width:100%"  id="btnSearch">{{ __('messages.search') }} <span></span><span></span><span></span><span></span><i class="fa fa-search" style="margin-left: 1px;" ></i></button>
							</div>
						</div>
					</form>
                  	<div class="row">
                  		<div class="col-md-12 box_nghesi">
                  			<div id="alphabetFilter" class="mb-2">
                                <strong>{{ __('messages.artist') }}: </strong>
                                <button class="btn btn-sm btn-outline-primary" data-letter="">{{ __('messages.all') }}</button>
                                @foreach (range('A', 'Z') as $char)
                                    <button class="btn btn-sm btn-outline-primary" data-letter="{{ $char }}">{{ $char }}</button>
                                @endforeach
                            </div>
                        </div>
                  	</div>
    				<!-- Bảng dữ liệu -->
    				<table id="example1" class="table table-striped" style="width:100%;">
                        <thead>
                            <tr style="background: #ffca94;">
                                <th>#</th>
                                <th>{{ __('messages.song_title') }}</th>
                                <th>{{ __('messages.author') }}</th>
                               	@if (session('user'))
                                    <th>Lời bài hát</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
    			</div>
    			<div class="layout_page" >
                    <div class="news-detail page-content" id="more-info" style="max-height:180px; overflow:hidden; transition:max-height 0.5s;" >
                        {!! $page->content !!}
                    </div>
            		<button id="toggleButton"  >Xem thêm <i class="fa fa-angle-double-down"></i></button>
                </div>
                
			</div>
			<div class="col-lg-3 col-md-3 col-sm-3 col-12">
                  <div class="sidebar" data-aos="zoom-in-left">
                  	
                      <div class="serch-box">
                        <div class="title">{{ __('messages.search') }}</div>
                        <form action="{{ route('search') }}" method="GET">
                          <div class="form-group">
                          		<input type="text"   class="form-control" name="q" value="{{ old('q') }}" placeholder="{{ __('messages.search') }}..." required>
                          	 	<button type="submit" class="btn"><i class='fa fa-search'></i></button>
                          </div>
                        </form>
                      </div>
                     
                        
                      <div class="form-sidebar">
                            	<form action="{{ route('contact.subscription') }}" method="POST" id="form_sidebar">
                                    @csrf
                                    <div class="form-title text-center">{{ __('messages.register_consultation') }}!</div>
                                    
                                    <div class="form-row">
                                        <input type="text" name="name" placeholder="{{ __('messages.full_name') }} *" class="form-control" value="{{ old('name') }}" required >
                                    </div>
                                
                                    <div class="form-row">
                                        <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('messages.email') }} *" class="form-control" required >
                                    </div>
                                
                                    <div class="form-row">
                                        <input type="text" name="phone" placeholder="{{ __('messages.phone') }} *" class="form-control" value="{{ old('phone') }}" required >
                                    </div>
                                
                                    <div class="form-row">
                                        <input type="text" name="title" placeholder="{{ __('messages.subject') }} *" class="form-control" required >
                                    </div>
                                
                                    <div class="form-row">
                                        <textarea name="content" rows="3" class="form-control" placeholder="{{ __('messages.content') }}" required >{{ old('content') }}</textarea>
                                    </div>
                                
                                    <button type="submit" class="rgb-btn" style="margin-bottom: 10px;">{{ __('messages.receive_consultation') }}</button>
                                
                                    @if(session('success'))
                                        <p style="color: green;">{{ session('success') }}</p>
                                    @endif
                                
                                    @if($errors->any())
                                        <ul style="color: red">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </form>
                            </div>
                  </div>
              </div>
		</div>
	</div>
</main>

<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <p class="modal-title">Modal Header</p>
      </div>
      <div class="modal-body">
        <form id="loginForm">
            <input type="text" name="user" placeholder="Email hoặc tên đăng nhập">
            <input type="password" name="password" placeholder="Mật khẩu">
            <button type="submit">Đăng nhập</button>
        </form>
        <div id="loginMessage"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<script>
     $(function () {
     	let selectedLetter = '';
            let table = $('#example1').DataTable({
                processing: true,
                serverSide: true,
                lengthChange: false,
                searching: false,
                info: false,
                ajax: {
                    url: "{{ route('media.search') }}",
                    type: "GET",
                    data: function (d) {
                        d.title = $('#searchTitle').val();
                        d.writer = $('#searchWriter').val();
                        d.letter = selectedLetter;
                    }
                },
                pageLength: 10,
                ordering: true,
                columns: [
                    { 
                        data: null, 
                        render: function(data, type, row, meta) {
                            return meta.row + 1 + meta.settings._iDisplayStart;
                        }, 
                        orderable: false, 
                        searchable: false 
                    },
                    { data: 'title', name: 'title' },
                    { data: 'writer', name: 'writer' },
                    @if (session('user'))
                    {
                        data: 'lyric', 
                        name: 'lyric',
                        render: function(data) {
                            if (sessionStorage.getItem('loggedIn') == 'true') {
                                return '<textarea rows="4" style="font-size: 14px;width:100%;">' + data + '</textarea>';
                            } else {
                                return '';
                            }
                        }
                    }
                    @endif
                    
                ],
                language: {
                    paginate: {
                        previous: "{{ __('messages.previous_page') }}",
                        next: "{{ __('messages.next_page') }}"
                    },
                    lengthMenu: "Hiển thị _MENU_ dòng",
                    zeroRecords: "Không tìm thấy dữ liệu",
                    info: "Hiển thị _START_ đến _END_ của _TOTAL_ dòng",
                    infoEmpty: "Không có dữ liệu",
                    processing: "Đang xử lý..."
                },
                error: function (xhr) {
                    console.log('Lỗi AJAX:', xhr.responseText);
                }
            });
        
            $('#searchForm').on('submit', function(e) {
                e.preventDefault();         // Ngăn reload trang
                table.ajax.reload();      
            });
             $('#alphabetFilter').on('click', 'button', function () {
                selectedLetter = $(this).data('letter'); // lấy chữ cái
                $('#alphabetFilter button').removeClass('active'); // bỏ class active cũ
                $(this).addClass('active'); // đánh dấu nút đang chọn
                table.ajax.reload(); // tải lại bảng
            });
		});
</script>
<script>
$(document).ready(function() {
    function setupAutocomplete(inputId, boxId, routeParam) {
        $(inputId).on('keyup', function() {
            let keyword = $(this).val();
            if (keyword.length < 2) {
                $(boxId).hide();
                return;
            }

            $.ajax({
                url: "{{ route('media.suggestCombined') }}", // có thể thay đổi nếu bạn dùng route khác
                type: 'GET',
                data: { term: keyword, field: routeParam }, // field = title hoặc writer
                success: function(data) {
                    let suggestions = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            suggestions += `<a href="#" class="list-group-item list-group-item-action suggestion-item">${item}</a>`;
                        });
                    } else {
                        suggestions = `<div class="list-group-item disabled">Không có kết quả</div>`;
                    }
                    $(boxId).html(suggestions).show();
                }
            });
        });

        // Ẩn khi nhấn Enter
        $(inputId).on('keydown', function(e) {
            if (e.key === 'Enter') {
                $(boxId).hide();
            }
        });

        // Click chọn gợi ý
        $(document).on('click', boxId + ' .suggestion-item', function(e) {
            e.preventDefault();
            $(inputId).val($(this).text());
            $(boxId).hide();
            $('#searchForm').submit();
        });

        // Ẩn khi click ra ngoài
        $(document).click(function(e) {
            if (!$(e.target).closest(inputId + ', ' + boxId).length) {
                $(boxId).hide();
            }
        });
    }

    // Gọi hàm cho từng ô
    setupAutocomplete('#searchTitle', '#suggestionsBoxTitle', 'title');
    setupAutocomplete('#searchWriter', '#suggestionsBoxWriter', 'writer');
});
</script>
<script>
document.getElementById('toggleButton').addEventListener('click', function() {
	const el = document.getElementById('more-info');

	if (el.style.maxHeight === '180px') {
		el.style.maxHeight = 'inherit';
		el.classList.add('page-content-opened');
		this.textContent = 'Ẩn bớt';
	} else {
		el.style.maxHeight = '180px';
		el.classList.remove('page-content-opened');
		this.textContent = 'Xem thêm';
	}
});
</script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

@endsection