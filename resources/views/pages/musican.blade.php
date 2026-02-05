@extends('layouts.app')

@section('meta_title',  $musican->name )

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css') }}/slick.css" />
<script type="text/javascript" src="{{ asset('assets/js') }}/slick.min.js"></script>
<section class="section_page_artist">
    <div class="container artist-page">
        <div class="row">
            {{-- <div class="search-artist">
                <form>
                    <button></button>
                    <input type="text" class="form-control" placeholder="Tìm kiếm nghệ sĩ" >
                </form>
            </div> --}}
            <div class="artist-hero">
                <div class="left">
                    <figure class="image avatar is-48x48"><img src="{{ avatarMusican($musican->avatar) }}" alt=""></figure>
                    <div class="information">
                        <div class="top">
                            <h1 class="artist-name title">{{ $musican->name }}</h1>
                        </div>
                        <ul class="bottom">
                            @if ($musican->birthday != Null)
                                <li><b>Năm sinh:</b> {{ reformatDateTime($musican->birthday) }}</li>
                            @endif
                            <li><b>Nơi sinh:</b> {{ $musican->birthplace }}</li>
                            <li><b>Nghề nghiệp:</b> {{ $musican->occupation }}</li>
                            <li><b>Thể loại:</b> {{ $musican->genre }}</li>
                            {{-- <li> 
                                <a href="{{ $musican->facebook }}"><i class="fa fa-facebook"></i></a>
                                <a href="{{ $musican->youtube }}"><i class="fa fa-youtube"></i></a>
                            </li> --}}
                        </ul>
                    </div>
                </div>
            </div>
            {{-- <div class="artist-home-content">
                <h2>Bài hát nổi bật</h2>
                <div class="album-lists" id="song_list">
                    @foreach ($musican->musican_song_loadmore as $song)
                        <ul class="album-items">
                            <li class="zm-card-image"><a href="{{ $song->link }}" target="_blank"><figure class="image is-48x48"><img src="{{ thumbnailSong($song->thumbnail) }}" alt=""></figure></a></li>
                            <li class="fontweightbold"><a href="{{ $song->link }}" target="_blank">{{ $song->title }}</a></li>
                            <li>{{ reformatDateTime($song->created_at) }}</li>
                        </ul>
                    @endforeach
                </div>
                <div class="textcenter" id="loadmore_song"><a>Xem thêm</a></div>
            </div> --}}
            <div class="artist-home-content">
                <div class="content-album-lists">
                    <h2>Tiểu sử Nghệ sĩ</h2>
                    <div id="content">
                        {!! $musican->content !!}
                    </div>
                    <div class="textcenter" id="loadmore_info"><a>Xem thêm</a></div>
                </div>

                <div class="content-album-lists">
                    {{-- <h2>Tin tức Nghệ sĩ</h2> --}}
                    <div class="news-card-lists slider">
                        {{-- <div class="news-card">
                            <div class="news-image">
                                <p>📰 Tin tức mới nhất</p>
                            </div>
                            <div class="news-content">
                                <p class="fontweightbold">Lê Bảo Bình ra mắt MV "Nơi Vực Nơi Trời" cùng Team Châu Phi</p>
                                <p><strong>Ngày:</strong> Tháng 11/2024</p>
                                <p>MV ca nhạc hài mới nhất của Lê Bảo Bình hợp tác cùng Team Châu Phi đã chính thức ra mắt và nhận được sự yêu thích của khán giả.</p>
                            </div>
                        </div> --}}
                    </div>
                </div>
                <div class="content-album-lists">
                    {{-- <h2>Giải thưởng & Thành tích</h2> --}}
                    <div class="award-card-lists slider">
                        {{-- <div class="award-card">
                            <h3>🏆 Hiện Tượng Mạng Xã Hội</h3>
                            <p>Các bài hát đạt hàng triệu lượt xem trên YouTube và Facebook</p>
                        </div> --}}
                    </div>

                </div>
                {{-- <div class="content-album-lists">
                    <h2>Bạn Có Thể Thích</h2>
                    <div class="like-lists">
                        <ul>
                            <li><img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/2/1/c/521cd27b62a1cea8eefb75e24498b910.jpg" alt=""></li>
                            <li class="artist-link"><a >Đình Dũng</a></li>
                        </ul>
                    </div>
                </div> --}}

                <div class="col-lg-6 col-md-6 col-sm-6 col-12 pl--50">
                    <h2>Liên hệ xin bản quyền</h2>
                    <form  method="POST">
                        <input type="hidden" name="_token" value="hqhxCUGcn0iV2zixJTtHfcxF9UfdXrzSkf2UdFLa" autocomplete="off">                            
                        <input type="text" name="name" value="" placeholder="full_name" class="form-control" required="">
                        <input type="email" name="email" value="" placeholder="email" required="" class="form-control">
                        <div class="form-group">
                             <label for="song">Bài Hát Cần Xin Bản Quyền *</label>
                            <select id="song" name="song" required="" class="form-control">
                                <option value="">-- Chọn bài hát --</option>
                                @foreach ($musican->musican_song as $song)
                                    <option value="{{ $song->title }}">{{ $song->title }}</option>
                                @endforeach
                                
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="purpose">Mục Đích Sử Dụng *</label>
                            <select id="purpose" name="purpose" required="" class="form-control">
                                <option value="">-- Chọn mục đích --</option>
                                <option value="Cover">Cover/Hát lại</option>
                                <option value="Quảng cáo">Sử dụng trong quảng cáo</option>
                                <option value="Phim/Video">Sử dụng trong phim/video</option>
                                <option value="Sự kiện">Biểu diễn tại sự kiện</option>
                                <option value="Khác">Mục đích khác</option>
                            </select>
                        </div>
                        <input type="text" name="phone" value="" class="form-control" placeholder="phone" required="">
                        <textarea name="content" placeholder="content" class="form-control" required=""></textarea>
                        <button type="submit" class="rgb-btn">submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    $(document).ready(function(){
        $('#loadmore_info').click(function(){
            $('#content').css("display","block");
            $(this).hide();
        });

        $('#loadmore_song').click(function(){
            $.ajax({
                url:"{{ route('loadmore-song') }}",
                type:"GET",
                data:{
                    musican: {{ $musican->id }},
                    _token:'{{csrf_token()}}'
                },
                datatype:"html",
                success:function(data){
                    $('#song_list').empty();
                    $('#song_list').append(data);
                    $('#loadmore_song').hide();
                }
            });
        });

        $('.slider').slick({
            dots: false,
            infinite: false,
            autoplay: true,
            autoplaySpeed: 2000,
            slidesToShow: 4,
            slidesToScroll: 4,
            responsive: [
                {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 3,
                    infinite: true,
                    dots: true
                }
                },
                {
                breakpoint: 600,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2
                }
                },
                {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
                }
            ]
        });
    });
</script>

@endsection