<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sắp xếp thứ tự tác giả</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome 4 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- jQuery UI --}}
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <style>
        body {
            background: #f5f6f8;
        }
        #sortable li {
            cursor: move;
        }
        #sortable li.ui-sortable-helper {
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,.15);
        }
        .drag-icon {
            color: #6c757d;
            margin-right: 12px;
        }
        .avatar{
            width: 100px;
            height: 100px;
            margin: 0px 15px 0px 0px;
        }
         .avatar img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
    </style>
</head>
<body>

<div class="container py-4">

    <div class="card shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fa fa-sort"></i> Sắp xếp thứ tự tác giả
            </h5>
            <a href="{{ route('admin.authors.index') }}" class="btn btn-sm btn-secondary">
                <i class="fa fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card-body">
            <p class="text-muted mb-3">
                Kéo thả để thay đổi thứ tự hiển thị tác giả.
            </p>

            <ul id="sortable" class="list-group">
                @foreach($authors as $author)
                    <li class="list-group-item d-flex align-items-center justify-content-between"
                        data-id="{{ $author->id }}">

                        <div class="d-flex align-items-center">
                            <i class="fa fa-bars drag-icon"></i>
							<div class="avatar" >
                            	<img src="{{ $author->avatar  ? asset('/storage/musicans/'.$author->avatar)   : asset('assets/images/user-default.jpg') }}"  class="avatar" 
                            	 onerror="this.src='{{ asset('assets/images/user-default.jpg') }}'"  alt="{{ $author->name }}"  >
							</div>
                            <div>
                                <strong>{{ $author->name }}</strong><br>
                            </div>
                        </div>
                        <span class="badge bg-secondary">{{ $author->stt }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

</div>

<script>
$(function () {
    $('#sortable').sortable({
        placeholder: "list-group-item bg-light",
        update: function () {
            let order = [];

            $('#sortable li').each(function (index) {
                order.push({
                    id: $(this).data('id'),
                    stt: index + 1
                });
            });

            $.ajax({
                url: "{{ route('admin.authors.sort.save') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    order: order
                },
                success: function () {
                    console.log('Đã lưu thứ tự');
                }
            });
        }
    });
});
</script>

</body>
</html>