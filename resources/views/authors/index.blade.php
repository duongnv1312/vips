@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/authors.css?v=1234') }}" >

    <!-- Genre Categories -->
    <section class="genre-section">
        <div class="container">
            <div class="section-header animated fadeInDown">
                <h1>Nghệ sĩ</h1>
                <h2>Khám Phá Theo Thể Loại</h2>
            </div>

            <div class="row">
               

                <!-- Bolero -->
                <div class="col-md-4">
                    <div class="genre-card red animated fadeInUp" data-wow-delay="0.2s">
                        <div class="genre-img" style="background-image: url('https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=800&h=600&fit=crop')"></div>
                        <div class="genre-overlay"></div>
                        <div class="genre-content">
                            <div class="genre-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                </svg>
                            </div>
                            <h3>Bolero</h3>
                            <p>80+ Tác giả</p>
                            <div class="genre-divider" style="background: #f87171;"></div>
                        </div>
                    </div>
                </div>

                <!-- Trữ Tình -->
                <div class="col-md-4">
                    <div class="genre-card purple animated fadeInUp" data-wow-delay="0.3s">
                        <div class="genre-img" style="background-image: url('https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800&h=600&fit=crop')"></div>
                        <div class="genre-overlay"></div>
                        <div class="genre-content">
                            <div class="genre-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <h3>Trữ Tình</h3>
                            <p>150+ Tác giả</p>
                            <div class="genre-divider" style="background: #a78bfa;"></div>
                        </div>
                    </div>
                </div>
                 <!-- Nhạc Trẻ -->
                <div class="col-md-4">
                    <div class="genre-card blue animated fadeInUp" data-wow-delay="0.1s">
                        <div class="genre-img" style="background-image: url('https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=800&h=600&fit=crop')"></div>
                        <div class="genre-overlay"></div>
                        <div class="genre-content">
                            <div class="genre-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                            <h3>Nhạc Trẻ</h3>
                            <p>120+ Tác giả</p>
                            <div class="genre-divider" style="background: #eb5f19;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Authors Section -->
    
    <section class="authors-section">
        <div class="container">
    
            <div class="section-header">
                <h2>Danh sách nghệ sĩ</h2>
            </div>
    
            {{-- Bộ lọc theo chữ cái --}}
            <div class="row mb-3">
                <div class="col-md-12">
                    <div id="alphabetFilter">
                        <button class="btn btn-sm btn-outline-primary active" data-letter="">All</button>
    
                        @foreach(range('A','Z') as $c)
                            <button class="btn btn-sm btn-outline-primary" data-letter="{{ $c }}">{{ $c }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
    
            {{-- Bộ lọc tìm kiếm + dropdown --}}
            <div class="row mb-3">
    
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Tìm tên nghệ sĩ..." value="{{ old('search', request()->search ?? '') }}" >
                </div>
    
                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">-- Thể loại nhạc --</option>
                        @foreach($musicCategories as $cate)
                            <option value="{{ $cate->id }}"
                                {{ request('category_id') == $cate->id ? 'selected' : '' }}>
                                {{ $cate->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
    
                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        <option value="">-- Sắp xếp --</option>
                        <option value="name" {{ request('sort')=='name'?'selected':'' }}>Tên A → Z</option>
                        <option value="view" {{ request('sort')=='view'?'selected':'' }}>Lượt xem ↓</option>
                    </select>
                </div>
    
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" type="submit" id="btnFilter">{{ __('messages.search') }}</button>
                </div>
            </div>
    
            <div class="row" id="authorsGrid">
                @include('authors.grid', ['authors' => $authors])
            </div>
    
            <div class="text-center mt-3" id="loadMoreWrapper">
                @if($hasMore)
                    <button class="btn btn-secondary" id="btnLoadMore">Xem thêm</button>
                @endif
            </div>
    
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <div class="section-header animated fadeInDown">
                <h2>Dịch Vụ Của Chúng Tôi</h2>
                <p style="color: #9ca3af; font-size: 18px; margin-top: 10px;">Giải pháp toàn diện cho bản quyền âm nhạc</p>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="service-card animated fadeInUp" data-wow-delay="0.1s">
                        <div class="service-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3>Bảo Vệ Bản Quyền</h3>
                        <p>Ủy quyền, chuyển nhượng quản lý và bảo vệ quyền tác giả trên môi trường số</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card animated fadeInUp" data-wow-delay="0.2s">
                        <div class="service-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                            </svg>
                        </div>
                        <h3>Cấp Phép Sử Dụng</h3>
                        <p>Đăng ký cấp phép sử dụng tác phẩm âm nhạc hợp pháp và minh bạch</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card animated fadeInUp" data-wow-delay="0.3s">
                        <div class="service-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3>Tư Vấn Chuyên Nghiệp</h3>
                        <p>Hỗ trợ pháp lý toàn diện về sở hữu trí tuệ và quyền tác giả</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script>
    // Animate on scroll
    $(window).on('scroll', function() {
        $('.animated').each(function() {
            const elementTop = $(this).offset().top;
            const viewportBottom = $(window).scrollTop() + $(window).height();
            if (elementTop < viewportBottom - 50) {
                $(this).addClass('fadeInUp');
            }
        });
    });

    // Initial animation trigger
    $(window).trigger('scroll');
</script>

<script>
    $(document).ready(function(){

        let page = 1;

        function loadAuthors(reset = false) {

            if (reset) {
                page = 1;
                $("#authorsGrid").html('');
            }

            let data = {
                page: page,
                search: $('input[name="search"]').val(),
                category_id: $('select[name="category_id"]').val(),
                sort: $('select[name="sort"]').val(),
                letter: $('#alphabetFilter .active').data('letter') ?? ''
            };

            $.ajax({
                url: "{{ route('authors.ajax') }}",
                type: "GET",
                data: data,
                success: function(res){
                    $("#authorsGrid").append(res.html);

                    if (res.hasMore) {
                        $("#loadMoreWrapper").html('<button class="btn btn-secondary" id="btnLoadMore">Xem thêm</button>');
                    } else {
                        $("#loadMoreWrapper").html('<p></p>');
                    }
                }
            });
        }

        // ---------------------------
        //  A-Z 
        // ---------------------------
        $(document).on("click", "#alphabetFilter button", function(){
            $("#alphabetFilter button").removeClass("active");
            $(this).addClass("active");
            loadAuthors(true);
        });

        // ---------------------------
        //  Dropdown change
        // ---------------------------
        $('select[name="category_id"], select[name="sort"]').on("change", function(){
            loadAuthors(true);
        });

        // ---------------------------
        //  Search ENTER
        // ---------------------------
        $('input[name="search"]').on("keypress", function(e){
            if (e.which === 13) {      // ENTER
                e.preventDefault();    // Không submit form thật
                loadAuthors(true);
            }
        });

        // ---------------------------
        //  Nút Lọc
        // ---------------------------
        $("#btnFilter").on("click", function(){
            loadAuthors(true);
        });

        // ---------------------------
        //  Load More
        // ---------------------------
        $(document).on("click", "#btnLoadMore", function(){
            page++;
            loadAuthors(false);
        });

    });
</script>
@endsection