$(function () {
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
                    }
                },
                pageLength: 20,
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
                        previous: "Trang trước",
                        next: "Trang sau"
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
                table.ajax.reload();       // Tải lại dữ liệu với điều kiện tìm kiếm mới
            });
		});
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
$('#loginForm').on('submit', function(e) {
    e.preventDefault();

    $.ajax({
        url: '/userlogin',
        type: 'POST',
        data: $(this).serialize(),
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            $('#loginMessage').text(res.message);
            if (res.success) {
                // Ví dụ: sau đăng nhập thành công, load lyric
                $('#example1').DataTable().ajax.reload(); 
            }
        },
        error: function(xhr) {
            $('#loginMessage').text(xhr.responseJSON.message);
        }
    });
});