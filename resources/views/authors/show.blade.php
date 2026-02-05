@extends('layouts.app')

@section('content')
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/css/dataTables.bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/authors.css?v=5') }}" >

<!-- Hero Section -->
<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg" style="background-image: url('https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=1920&h=600&fit=crop')"></div>
    <div class="hero-overlay"></div>

    <div class="container">
        <div class="row hero-content" style="padding-bottom: 40px;">
            
                <div class="row">
                    
                    <!-- Avatar -->
                    <div class="col-md-3 col-sm-3 text-center">
                    	@if($author->avatar)
                    		<img src="{{ asset('/storage/musicans/'.$author->avatar) }}" alt="{{ $author->name }}" class="artist-avatar img-responsive" >
                        @else
                            <img src="/no-image.jpg" class="img-fluid rounded mb-3" alt="{{ $author->name }}"  class="artist-avatar img-responsive">
                        @endif
                    </div>

                    <!-- Info -->
                    <div class="col-md-6 col-sm-6">
                        <h1 class="h1" style="font-weight:bold; margin-bottom:20px;">{{ $author->name }}</h1>

                        <div class="artist-meta" style="margin-bottom: 20px;">
                            <div style="display:inline-block;">
                            	@php
                                    $b = $author->birthday;
                                
                                    if ($b && preg_match('/^\d{4}$/', $b)) {
                                        // chỉ có năm
                                        $birthday = "01/01/" . $b;
                                    } elseif ($b) {
                                        $fmts = ['d/m/Y', 'm/d/Y', 'Y-m-d', 'd-m-Y', 'Y/m/d'];
                                        $birthday = null;
                                
                                        foreach ($fmts as $fmt) {
                                            $d = DateTime::createFromFormat($fmt, $b);
                                            if ($d && $d->format($fmt) === $b) {
                                                $birthday = $d->format('d/m/Y');
                                                break;
                                            }
                                        }
                                    } else {
                                        $birthday = null;
                                    }
                                @endphp
                                <i class="bi bi-calendar text-primary"></i> {{ $birthday  }}
                            </div>
                            <span style=" margin:0px 20px;" >|</span>
                            <div style="display:inline-block; margin-right:20px;">
                                <i class="bi bi-geo-alt text-primary"></i> {{ $author->birthplace }}
                            </div>
                            <div style="display:inline-block;">
                                <i class="bi bi-music-note text-primary"></i>
                                @foreach($author->musicCategories as $cate)
                                    <span class="badge bg-primary">{{ $cate->name }}</span>
                                @endforeach
                            </div>
                        </div>

                       @if(!empty($author->facebook))
                        <a href="{{ $author->facebook }}" target="_blank" class="btn btn-default">
                            <i class="fa fa-facebook-square"></i> Facebook
                        </a>
                        @endif
                        
                        <!-- Nút YouTube -->
                        @if(!empty($author->youtube))
                        <a href="{{ $author->youtube }}" target="_blank" class="btn btn-default">
                            <i class="fa fa-youtube-play"></i> YouTube
                        </a>
                        @endif
                        
                        <!-- Nút Chia Sẻ -->
                        <button class="btn btn-default">
                            <i class="fa fa-share-alt"></i> Chia Sẻ
                        </button>
                    </div>

                    <!--
                    <div class="col-md-3 col-sm-3 text-right">
                        <div>
                            <h3 style="margin:0; font-weight:bold;">{{ $songs->count() }}</h3>
                            <small class="text-muted">Bài Hát</small>
                        </div>
                        <br>
                        <div>
                            <h3 style="margin:0; font-weight:bold;">{{ number_format($author->view) }}</h3>
                            <small class="text-muted">Lượt Xem</small>
                        </div>
                    </div>
					 Stats -->

            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="container" style="padding:50px 0;">
    
    <!-- Tabs -->
    <ul class="nav nav-tabs" role="tablist">
    	<li  class="active" ><a href="#biography" data-toggle="tab">Tiểu sử</a></li>
        <li><a href="#all-songs" data-toggle="tab">Danh sách bài hát</a></li>
        <li><a href="#related" data-toggle="tab">Nghệ sĩ liên quan</a></li>
    </ul>

    <div class="tab-content">
		 <!-- Biography -->
        <div id="biography" class="tab-pane fade  in active">
            <div class="row">
                <div class="col-lg-12">
                    <div class="info-card">
                       @if($author->content)
                           {!! str_replace('<br>', '</p><p>', '<p>' . $author->content . '</p>') !!}
                   		@endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- All Songs -->
        <div id="all-songs" class="tab-pane fade">
			<div class="info-card-song">
                <table id="songsTable"  style="width:100%" >
                    <thead>
                        <tr>
                            <th>Tên bài hát</th>
                            <th>Tác giả</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($songs as $song)
                        <tr>
                            <td>{{ $song->title }}</td>
                            <td>{{ $song->writer }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
		</div>
		<div id="related" class="tab-pane fade">
            <div class="row">
                @if($relatedAuthors->count())
                <div class="related-authors mt-4">
                
                    <div class="row">
                        @foreach($relatedAuthors as $item)
                        <div class="col-xs-6 col-sm-4 col-md-2">
                            <div class="author-card animated fadeInUp">
                                <div class="author-avatar">
                                	<a href="{{ route('authors.show', $item->slug) }}">
                                        @if($item->avatar)
                                            <img src="{{ asset('/storage/musicans/'.$item->avatar) }}" alt="{{ $item->name }}">
                                        @endif
                                    </a>
                                </div>
                                <div class="author-info">
                                	<h3 class="author-name">
                                        <a href="{{ route('authors.show', $item->slug) }}">{{ $item->name }}</a>
                                    </h3>
                                    <small class="text-muted">
                                        @foreach($item->musicCategories as $cate)
                                            <span class="badge bg-secondary">{{ $cate->name }}</span>
                                        @endforeach
                                    </small>
                        
                                    <p>{{ number_format($item->view) }} <i class="fa fa-eye"></i></p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

        </div>
    </div>
</section>

<!-- jQuery + Bootstrap 3 JS -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#songsTable').DataTable({
        pageLength: 20,         // 20 bản ghi mỗi trang
        lengthMenu: [20, 50, 100],
        ordering: true,
        searching: true,        // ⭐ KHUNG TÌM KIẾM TỰ ĐỘNG
        language: {
            search: "Tìm kiếm bài hát:",
            lengthMenu: "Hiển thị _MENU_ bản ghi",
            info: "Trang _PAGE_ / _PAGES_",
            paginate: {
                next: "→",
                previous: "←"
            }
        }
    });
});
</script>
@endsection
