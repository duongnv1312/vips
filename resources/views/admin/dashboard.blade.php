@extends('admin.layouts.app')
@section('content')
	<!-- Thêm Chart.js -->
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div class="container">
        <div class="row">
            <!-- Thống kê bài viết -->
			<div class="col-xl-3 col-md-6">
                <div class="card bg-c-yellow update-card">
                    <div class="card-block">
                        <div class="row align-items-end">
                            <div class="col-8">
                                <h4 class="text-white">{{ $postCount }}</h4>
                                <p class="text-white m-b-0">Bài viết</p>
                            </div>
                            <div class="col-4 text-right">
                            	<i class="fa fa-line-chart"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                    	<a class="nav-link" href="{{ url('/admin/posts') }}">Xem chi tiết <i class="fa fa-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-c-green update-card">
                    <div class="card-block">
                        <div class="row align-items-end">
                            <div class="col-8">
                                <h4 class="text-white">Liên hệ</h4>
                                <ul>
                                    <li>Chưa xử lý: <b>{{ $pendingContacts }}</b></li>
                                    <li>Đã xử lý: <b>{{ $processedContacts }}</b></li>
                                </ul>
                            </div>
                            <div class="col-4 text-right">
                            	<i class="fa fa fa-envelope-o"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                    	<a class="nav-link" href="{{ url('/admin/contacts') }}">Xem chi tiết <i class="fa fa-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-c-pink update-card">
                    <div class="card-block">
                        <div class="row align-items-end">
                            <div class="col-8">
                                <h4 class="text-white">Bình luận</h4>
                                <ul>
                            <li>Chưa xử lý: <b>{{ $pendingComments }}</b></li>
                            <li>Đã xử lý: <b>{{ $processedComments }}</b></li>
                        </ul>
                            </div>
                            <div class="col-4 text-right">
                            	<i class="fa fa-commenting"></i> 
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                    	<a class="nav-link" href="{{ url('/admin/comments') }}">Xem chi tiết <i class="fa fa-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
           <div class="col-xl-3 col-md-6">
                <div class="card bg-c-lite-green update-card">
                    <div class="card-block">
                        <div class="row align-items-end">
                            <div class="col-8">
                                <h4 class="text-white">Danh mục</h4>
                               <ul>
                                    @foreach($categories as $category)
                                        <li>{{ $category->name }}: {{ $category->posts_count }} bài viết</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="col-4 text-right">
                            	<i class="fa fa-list-alt"></i> 
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                    	<a class="nav-link" href="{{ url('/admin/categories') }}">Xem chi tiết <i class="fa fa-angle-double-right"></i></a>
                    </div>
                </div>
            </div>
            
        </div>
		<!-- Biểu đồ thống kê bài viết theo trạng thái -->
        <div class="row">
        	<div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">Thống kê bài viết theo tháng</div>
                    <div class="card-body">
                    	<div style="width: 100%; max-width: 100%;">
                            <canvas id="monthlyPostsChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Số lượng bài viết theo danh mục -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-c-yellow update-card" style="margin: 0px;" >Bài viết mới nhất</div>
                    <div class="card-body">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Tiêu đề</th>
                                    <th style="width: 110px;" >Danh mục</th>
                                    <th style="width: 110px;" >Ngày đăng</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($latestPosts as $post)
                                    <tr>
                                        <td>{{ \Illuminate\Support\Str::limit($post->title, 50) }}</td>
                                        <td>{{ $post->category->name }}</td>
                                        <td>{{ $post->created_at->format('d/m/Y') }}</td>
                                        <td><a href="{{ url($post->slug) }}" target="_blank" ><i class="fa fa-eye"></i></a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Bình luận mới nhất -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header card bg-c-lite-green update-card" style="margin: 0px;" >Bình luận mới nhất</div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Bài viết</th>
                                    <th>Nội dung</th>
                                    <th>Ngày</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestComments as $comment)
                                    <tr>
                                        <td><a href="{{ url($comment->post->slug) }}" target="_blank">{{ $comment->post->title }}</a></td>
                                        <td>{{ \Illuminate\Support\Str::limit($comment->content, 100) }}</td>
                                        <td>{{ $comment->created_at->format('d/m/Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
    const months = @json($months);
    const labels = months.map(item => item.label); 
    const data = months.map(item => item.total);

    const ctx = document.getElementById('monthlyPostsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Số bài viết',
                data: data,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0,
                }
            }
        }
    });
</script>
@endsection