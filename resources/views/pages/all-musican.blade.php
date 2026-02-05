@extends('layouts.app')

@section('meta_title', 'Nhạc sĩ hợp tác')

@section('content')
<style>
    .like-lists img {
        border-radius: 10px !important;
    }
    .like-lists ul {
        height: 226px;
    }
    .musican-name{
        font-size: 14px;
        font-weight: bold;
        line-height: 1.36;
        color: #337ab7
    }
</style>

<div class="banner_artist">
    <img src="{{ asset("assets/images/banner_artist.png") }}">
</div>
<section class="section_page_artist">
    <div class="container all-musican-page">
        <div class="row">
            <div class="search-artist">
                <form enctype="multipart/form-data" method="GET">
                    <input type="text" id="search" name="search" class="form-control search" placeholder="Tìm kiếm nghệ sĩ" value="{{ request('search') }}">
                    <button class="btn_search"><i class="fa fa-search"></i></button>
                </form>
            </div>
            <div class="col-md-12 box_nghesi">
                <div id="alphabetFilter" class="mb-2">
                    <strong>Nhạc sĩ: </strong>
                    @foreach (range('A', 'Z') as $char)
                        <button class="btn btn-sm btn-outline-primary" data-key="{{ $char }}">{{ $char }}</button>
                    @endforeach
                </div>
            </div>
            <div class="top">
                <h1 class="artist-name title">CÁC NHẠC SĨ THUỘC BẢN QUYỀN CỦA VIPS </h1>
            </div>
            <div id="allMusicans">
                <div class="artist-home-content">
                    <h2>Nhạc Pop, Ballad</h2>
                    <div class="like-lists" id="ballad_list">
                        @foreach ($musican_ballads as $musican_ballad)
                            <ul>
                                <li class="visibilityhidden">
                                    <div class="scales115">
                                         <a href="{{ urlMusican($musican_ballad->slug) }}"><img class="imago" src="{{ avatarMusican($musican_ballad->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_ballad->slug) }}">{{ $musican_ballad->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                    <div class="textcenter" id="load_more_ballad"><a>Xem thêm</a></div>
                </div>
                <div class="artist-home-content">
                    <h2>Nhạc Trẻ</h2>
                    <div class="like-lists" id="nhactre_list">
                        @foreach ($musican_nhactres as $musican_nhactre)
                            <ul>
                                <li class="visibilityhidden">
                                    <div class="scales115">
                                         <a href="{{ urlMusican($musican_nhactre->slug) }}"><img class="imago" src="{{ avatarMusican($musican_nhactre->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_nhactre->slug) }}">{{ $musican_nhactre->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                    <div class="textcenter" id="load_more_nhactre"><a>Xem thêm</a></div>
                </div>
                <div class="artist-home-content">
                    <h2>Nhạc Trữ Tình Bolero</h2>
                    <div class="like-lists" id="bolero_list">
                        @foreach ($musican_boleros as $musican_bolero)
                            <ul>
                                <li class="visibilityhidden">
                                    <div class="scales115">
                                         <a href="{{ urlMusican($musican_bolero->slug) }}"><img class="imago" src="{{ avatarMusican($musican_bolero->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_bolero->slug) }}">{{ $musican_bolero->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                    <div class="textcenter" id="load_more_bolero"><a>Xem thêm</a></div>
                </div>

                <div class="artist-home-content">
                    <h2>Nhạc Dân Ca Cải Lương</h2>
                    <div class="like-lists" id="cailuong_list">
                        @foreach ($musican_cailuongs as $musican_cailuong)
                            <ul>
                                <li class="visibilityhidden">
                                    <div class="scales115">
                                         <a href="{{ urlMusican($musican_cailuong->slug) }}"><img class="imago" src="{{ avatarMusican($musican_cailuong->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_cailuong->slug) }}">{{ $musican_cailuong->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                    <div class="textcenter" id="load_more_cailuong"><a>Xem thêm</a></div>
                </div>


                <div class="artist-home-content">
                    <h2>Nhạc Thiếu Nhi</h2>
                    <div class="like-lists" id="thieunhi_list">
                        @foreach ($musican_thieunhis as $musican_thieunhi)
                            <ul>
                                <li class="visibilityhidden">
                                    <div class="scales115">
                                         <a href="{{ urlMusican($musican_thieunhi->slug) }}"><img class="imago" src="{{ avatarMusican($musican_thieunhi->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_thieunhi->slug) }}">{{ $musican_thieunhi->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                    <div class="textcenter" id="load_more_thieunhi"><a>Xem thêm</a></div>
                </div>
            </div>
        </div>
    </div>
    <div class="top-musican">
        <h3 class="top-musican-h">Nhạc sĩ nổi bật</h3>
        <div class="lists">
            @foreach ($musicans as $musican)
                <div class="item">
                    <div class="scales115 top-musican-image">
                        <a href="{{ urlMusican($musican->slug) }}"><img class="imago animated" src="{{ avatarMusican($musican->avatar) }}"></a>
                    </div>
                    <ul>
                        <li class="musican-name"><a href="{{ urlMusican($musican->slug) }}">{{ $musican->name }}</a></li>
                        <li class="view-musican">Lượt xem:</li>
                        <li class="number-view">{{ number_format($musican->view,0,'',',') }}</li>
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>
<script>
    $(window).scroll(function () {
        var bodyScroll = $(window).scrollTop();
        if (bodyScroll > 200) {
            $(".visibilityhidden").find('.imago').addClass("animated");
            $(".visibilityhidden").find('.imago').css("visibility","visible");
        }
    });
    $(document).ready(function(){
        $('#alphabetFilter').on('click', 'button', function () {
            key = $(this).data('key'); // lấy chữ cái
            $('#alphabetFilter button').removeClass('active'); // bỏ class active cũ
            $(this).addClass('active'); // đánh dấu nút đang chọn
            $.ajax({
                url:"{{ route('loadmusican-bykey') }}",
                type:"GET",
                data:{
                    key:key,
                    _token:'{{csrf_token()}}'
                },
                datatype:"html",
                success:function(data){
                    $('#allMusicans').empty();
                    $('#allMusicans').append(data);
                }
            });
        });

        $("#search").keyup(function(){
            key = $(this).val(); 
            $.ajax({
                url:"{{ route('loadmusican-bykey') }}",
                type:"GET",
                data:{
                    key:key,
                    _token:'{{csrf_token()}}'
                },
                datatype:"html",
                success:function(data){
                    $('#allMusicans').empty();
                    $('#allMusicans').append(data);
                }
            });
        });

        $('#load_more_nhactre').click(function(){
            $.ajax({
                url:"{{ route('loadmore-nhactre') }}",
                type:"GET",
                data:{
                    _token:'{{csrf_token()}}'
                },
                datatype:"html",
                success:function(data){
                    $('#nhactre_list').empty();
                    $('#nhactre_list').append(data);
                    $('#load_more_nhactre').hide();
                }
            });
        });

        $('#load_more_ballad').click(function(){
            $.ajax({
                url:"{{ route('loadmore-ballad') }}",
                type:"GET",
                data:{
                    _token:'{{csrf_token()}}'
                },
                datatype:"html",
                success:function(data){
                    $('#ballad_list').empty();
                    $('#ballad_list').append(data);
                    $('#load_more_ballad').hide();
                }
            });
        });


        $('#load_more_bolero').click(function(){
            $.ajax({
                url:"{{ route('loadmore-bolero') }}",
                type:"GET",
                data:{
                    _token:'{{csrf_token()}}'
                },
                datatype:"html",
                success:function(data){
                    $('#bolero_list').empty();
                    $('#bolero_list').append(data);
                    $('#load_more_bolero').hide();
                }
            });
        });

        $('#load_more_thieunhi').click(function(){
            $.ajax({
                url:"{{ route('loadmore-thieunhi') }}",
                type:"GET",
                data:{
                    _token:'{{csrf_token()}}'
                },
                datatype:"html",
                success:function(data){
                    $('#thieunhi_list').empty();
                    $('#thieunhi_list').append(data);
                    $('#load_more_thieunhi').hide();
                }
            });
        });

        $('#load_more_cailuong').click(function(){
            $.ajax({
                url:"{{ route('loadmore-cailuong') }}",
                type:"GET",
                data:{
                    _token:'{{csrf_token()}}'
                },
                datatype:"html",
                success:function(data){
                    $('#cailuong_list').empty();
                    $('#cailuong_list').append(data);
                    $('#load_more_cailuong').hide();
                }
            });
        });
    });
</script>

@endsection