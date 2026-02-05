<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', $settings->title ?? '')
@section('meta_title', $settings->meta_title ?? '')
@section('meta_description', $settings->meta_description ?? '')
@section('meta_keywords', $settings->meta_keyword ?? '')

@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.touchswipe/1.6.18/jquery.touchSwipe.min.js"></script>
    <link href="{{ asset('assets/slider-master/bootstrap-touch-slider.css') }}" rel="stylesheet" media="all">
    <link rel="stylesheet" href="{{ asset('assets/owl-carousel/css/owl.carousel.min.css') }}" >
    <link rel="stylesheet" href="{{ asset('assets/owl-carousel/css/owl.theme.default.min.css') }}">
    <script src="{{ asset('assets/owl-carousel/owl.carousel.js') }}"></script>
    
    
    <main class="page-content">
    	<div id="bootstrap-touch-slider" class="carousel bs-slider fade  control-round indicators-line" data-ride="carousel"  data-interval="6000"  data-interval="false" data-pause="false" >
            <!-- Indicators -->
            <ol class="carousel-indicators">
                <li data-target="#bootstrap-touch-slider" data-slide-to="0" class="active"></li>
                <li data-target="#bootstrap-touch-slider" data-slide-to="1"></li>
                <li data-target="#bootstrap-touch-slider" data-slide-to="2"></li>
            </ol>
        
            <!-- Wrapper For Slides -->
            <div class="carousel-inner" role="listbox">
               @php  $sliders = $sections['slider']->data['items'] ?? []; @endphp
                
                @foreach($sliders as $index => $item)
                    <div class="item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ asset($item['image'] ?? 'assets/img/default-slider.jpg') }}" alt="{{ $item['title'] ?? 'Slide' }}" class="slide-image" />
                        <div class="bs-slider-overlay"></div>
                        <div class="container">
                            <div class="row">
                                <div class="slide-text slide_style_center">
                                    <p class="title_slider" data-animation="animated zoomIn">{{ $item['title'] ?? '' }}</p>
                                    <p data-animation="animated fadeInUp">{{ $item['description'] ?? '' }}</p>
                                    @if(!empty($item['link']))
                                        <a href="{{ url($item['link']) }}" class="btn btn-default" data-animation="animated flipInX">
                                            {{ $item['btn_text'] ?? __('messages.details') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- Controls -->
            <a class="left carousel-control" href="#bootstrap-touch-slider" role="button" data-slide="prev">
                <span class="fa fa-angle-left" aria-hidden="true"></span>
            </a>
            <a class="right carousel-control" href="#bootstrap-touch-slider" role="button" data-slide="next">
                <span class="fa fa-angle-right" aria-hidden="true"></span>
            </a>
        </div>
        
        <!-- Scripts -->
        
        <script src="{{ asset('assets/slider-master/bootstrap-touch-slider.js') }}"></script>
        <script>
            $('#bootstrap-touch-slider').bsTouchSlider();
            
        </script>
    	@php $boxInfos = $sections['boxinfo']->data['items'] ?? []; @endphp

        <section class="introduction"  data-aos="fade-up"  data-aos-duration="2000" >
            <div class="container">
                <div class="row">
                    <div class="col-md-1 hidden-sm hidden-xs"></div>
        
                    @foreach($boxInfos as $item)
                        <div class="col-md-5 col-sm-6">
                            <div class="author sparkle">
                                <a href="{{ url($item['link'] ?? '#') }}">
                                    <div class="img">
                                        <img src="{{ asset($item['image']) }}" class="img_zoom">
                                    </div>
                                    <div class="text">
                                        <p class="title a_link">
                                            {{ $item['name'] ?? '' }}
                                        </p>
                                        <p class="summary">{{ $item['content'] ?? '' }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
        
                    <div class="col-md-1 hidden-sm hidden-xs"></div>
                </div>
            </div>
        </section>
        <h1 style="display:none;" >{{ $intro['company_name'] ?? 'Công ty Cổ phần Dịch vụ Bản quyền Việt Nam (VIPS)' }}</h1>
                    @php
                $intro = $sections['intro']->data ?? [];
            @endphp
            
            <section id="intro"  >
                <div class="container">
                    <h2 class="title triminh-title">
                        <span></span>{{ $intro['title'] ?? __('messages.about_us') }}
                    </h2>
                    <div class="row intro-row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12 intro-img-left" data-aos="fade-right" >
                            <img src="{{ asset($intro['image'] ?? 'assets/images/banner_about.png') }}" 
                                alt="{{ $intro['alt'] ?? 'Công ty Cổ phần Dịch vụ Bản quyền Việt Nam (VIPS)' }}">
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-12" data-aos="fade-left" >
                            <div class="intro-board animate__animated animate__zoomIn animate__delay-1s">
                                <h3 class="company-name">{{ $intro['company_name'] ?? 'Công ty Cổ phần Dịch vụ Bản quyền Việt Nam (VIPS)' }}</h3>
                                <div class="content-text">
                                    {!! $intro['content'] ?? '' !!}
                                </div>
                                @if(!empty($intro['link']))
                                    <a class="white-btn" href="{{ url($intro['link']) }}">
                                        {{ $intro['link_text'] ?? __('messages.read_more') }} 
                                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <section id="search-engine" data-aos="fade-up" >
            <div class="container">
                <div class="row">
                    <div class="col-md-10 offset-md-1 text-center content">
                        <p class="title_form" >{{ __('messages.lookup_title') }}</p>
                        
                        <form action="{{ url('/danh-sach-bai-hat') }}" method="get" class="form_media" >
                            <div class="form-row">
                                <div class="form-group col-md-6 col-sm-6 offset-md-1">
                                    <input type="text" id="songTitle" class="form-control" placeholder="{{ __('messages.song_title') }}" data-field="title" name="title">
                                    <div id="suggestionsBoxTitle" class="list-group position-absolute w-100" style="display: none;"></div>
                                </div>
                                <div class="form-group col-md-6 col-sm-6 ">
                                    <input type="text" id="writer" class="form-control" placeholder="{{ __('messages.author') }}" data-field="writer" name="writer">
                                    <div id="suggestionsBoxWriter" class="list-group position-absolute w-100" style="display: none;"></div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col offset-md-1">
                                    <button type="submit" class="rgb-btn animated-button1" style="height: 40px;"  id="searchBtn">{{ __('messages.search') }} <span></span><span></span><span></span><span></span><i class="fa fa-search" style="margin-left: 1px;" ></i></button>
                                </div>
                              
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
         @php $services = $sections['services']->data['items'] ?? []; @endphp
        <section id="services" class="services" >
            <div class="container">
                <div class="title_module_index">
                    <h2 class="h2">{{ __('messages.our_services') }}</h2>
                </div>
        
                <div class="row gy-5">
                    @foreach($services as $service)
                        <div class="col-xl-4 col-md-4 col-sm-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index) * 300 }}" data-aos-duration="{{ 800 - ($loop->index) * 100 }}"> 
                            <div class="service-item animate-on-scroll fade-in delay-1">
                                <div class="img">
                                    <img src="{{ $service['image'] ?? asset('assets/img/default.png') }}" class="img-fluid" alt="{{ $service['title'] ?? 'Service' }}">
                                </div>
                                <div class="details position-relative">
                                    <div class="icon">
                                        {!! $service['icon'] ?? '' !!}
                                    </div>
                                    <a href="{{ $service['link'] ?? '#' }}" class="stretched-link">
                                        <h3>{{ $service['name'] ?? '' }}</h3>
                                    </a>
                                    <p>{{ $service['content'] ?? '' }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <section class="box_partner">
            <div class="container">
                <div class="title_module_index">
                    <h2 class="h2">{{ __('messages.featured_clients') }}</h2>
                </div>
                <div class="owl-carousel owl-theme" id="owl-partner">
                	@php $partners = $sections['partners']->data['items'] ?? []; @endphp
                    @foreach ($partners as $item)
                        <div class="item align-items-center justify-content-center">
                            <div class="bg-image">
                                <img src="{{ asset($item['image']) }}" class="img-fluid img_zoom" alt="{{ $item['name'] ?? '' }}" >
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @php
            $selectedPosts = $sections['posts']->data['post_ids'] ?? [];
            @endphp
        <section class="section_blogs">
            <div class="bg-left">
                <img src="{{ asset('assets/img/shape4.png') }}" alt="images">
            </div>
            <div class="bg-right">
                <img src="{{ asset('assets/img/shape5.png') }}" alt="images">
            </div>
            <div class="container">
                <div class="title-text">
                    <div class="title_module_index">
                        <h2 class="h2">{{ __('messages.featured_posts') }}</h2>
                    </div>
                </div>
                <div class="list-blogs-link">
                    <div class="row">
                        @php
                            $posts = \App\Models\Post::whereIn('id', $selectedPosts)->orderByRaw("FIELD(id, " . implode(',', $selectedPosts) . ")")->get();
                        @endphp
        
                        @foreach ($posts as $post)
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 col-12"  data-aos="fade-up" data-aos-delay="{{ ($loop->index) * 300 }}" data-aos-duration="{{ 800 - ($loop->index) * 100 }}" >
                                <div class="item_wrap_blog">
                                    <div class="item-blg blog-large">
                                        <div class="blog-inner">
                                            <a class="banner" href="{{ url($post->slug) }}" title="{{ $post->title }}">
                                                 @if (strpos($post->image, 'vietnamcopyright.vn') !== false)
                                                    <img src="{{ $post->image }}" alt="{{ $post->title }}">
                                                @else
                                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                                                @endif
                                                <span class="time_post f">
                                                    <i class="fa fa-calendar"></i> {{ $post->created_at->format('d/m/Y') }}
                                                </span>
                                            </a>
                                            <div class="content__">
                                                <h3>
                                                    <a class="text2line" title="{{ $post->title }}" href="{{ url($post->slug) }}">{{ $post->title }}</a>
                                                </h3>
                                                <div class="blog_excerpt">{{ html_entity_decode(strip_tags($post->excerpt ?: $post->content)) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="box_link_blog">
                        <a href="{{ url('/bai-viet') }}" class="rgb-btn ">{{ __('messages.read_more') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </section>
    </main>
<script>
 $(document).ready(function() {
     var owl = $('#owl-partner');
     owl.owlCarousel({
		margin:0,
	    loop:true,
	    autoWidth:false,
	    dots: false,
	    nav: false,
	    responsiveClass:true,
	    navText : ["<i class='fa fa-chevron-left'></i>","<i class='fa fa-chevron-right'></i>"],
	    autoplay: true,
        autoplayTimeout: 3000,
        autoplaySpeed: 2000,
        autoplayHoverPause:false,
	    responsive:{
	        0:{
	            items:2,
	            nav:false
	        },
	        480:{
	            items:2,
	            nav:false
	        },
	        680:{
	            items:4,
	            nav:false
	        },
	        900:{
	            items:5,
	            nav:false,
	        },
	        1200:{
	            items:6,
	            nav:false,
	        }
	    }
     })
   })
</script>
<script>
$(document).ready(function() {
    // Hàm xử lý autocomplete cho các ô nhập liệu
    function setupAutocomplete(inputId, boxId, routeParam) {
        $(inputId).on('keyup', function() {
            let keyword = $(this).val().trim();

            // Nếu từ khóa có ít hơn 2 ký tự thì ẩn gợi ý
            if (keyword.length < 2) {
                $(boxId).hide();
                return;
            }

            // Gửi yêu cầu Ajax đến server để lấy dữ liệu gợi ý
            $.ajax({
                url: "{{ route('media.suggestCombined') }}", // Đảm bảo URL đúng
                type: 'GET',
                data: { term: keyword, field: routeParam }, // Truyền từ khóa và trường cần tìm
                success: function(data) {
                    let suggestions = '';

                    // Nếu có kết quả trả về
                    if (data.length > 0) {
                        data.forEach(function(item) {
                             suggestions += `<a href="#" class="list-group-item list-group-item-action suggestion-item">${item}</a>`;
                        });
                    } else {
                        suggestions = `<div class="list-group-item disabled">Không có kết quả</div>`;
                    }

                    // Hiển thị danh sách gợi ý dưới input
                    $(boxId).html(suggestions).show();
                }
            });
        });

        // Khi nhấn Enter sẽ ẩn gợi ý
        $(inputId).on('keydown', function(e) {
            if (e.key === 'Enter') {
                $(boxId).hide();
            }
        });

        // Khi người dùng click vào một gợi ý, chọn giá trị và ẩn danh sách gợi ý
        $(document).on('click', boxId + ' .suggestion-item', function(e) {
            e.preventDefault();
            $(inputId).val($(this).text()); // Điền giá trị gợi ý vào input
            $(boxId).hide(); // Ẩn danh sách gợi ý
            $('#searchForm').submit(); // Submit form
        });

        // Khi người dùng click ra ngoài, ẩn danh sách gợi ý
        $(document).click(function(e) {
            if (!$(e.target).closest(inputId + ', ' + boxId).length) {
                $(boxId).hide();
            }
        });
    }

    // Gọi hàm setupAutocomplete cho các trường "Tên bài hát" và "Tác giả"
    setupAutocomplete('#songTitle', '#suggestionsBoxTitle', 'title');
    setupAutocomplete('#writer', '#suggestionsBoxWriter', 'writer');
});
</script>
  <script>
    // Intersection Observer cho tất cả hiệu ứng
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
          observer.unobserve(entry.target); // chỉ chạy 1 lần
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
  </script>
@endsection