@extends('layouts.app')

@section('title', 'Nghệ sĩ')

@section('content')
<section class="section_page_artist">
    <div class="container artist-page">
        <div class="row">
            <div class="search-artist">
                <form>
                    <button></button>
                    <input type="text" class="form-control" placeholder="Tìm kiếm bài hát, nghệ sĩ, lời bài hát..." >
                </form>
            </div>
            <div class="artist-hero">
                <div class="left">
                    <figure class="image avatar is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/0/2/3/50235e81f0314d3bcf96633fe2f7665a.jpg" alt=""></figure>
                    <div class="information">
                        <div class="top">
                            <h3 class="artist-name title" style="width: fit-content; font-size: 60px;">Lê Bảo Bình </h3>
                        </div>
                        <ul class="bottom">
                            <li><a>Facebook</a></li>
                            <li><a>Youtube</a></li>
                        </ul>
                    </div>
                </div>
                <p class="right">Lê Bảo Bình sinh năm 1990, là một ca sĩ, nhạc sĩ được yêu thích hiện
                        nay. Các sản phẩm của anh đều được công chúng đón nhận tích cực,
                        gặt hái nhiều thành tích. Đó là thành quả của nhiều năm kiên trì hoạt
                        động và cống hiến cho âm nhạc.
                        Các ca khúc triệu views của anh có thể kể đến như: Người Phản Bội,
                        Tập Cô Đơn, Bước Qua Đời Nhau, Thích Thì Đến, Bỏ Lỡ Một Người...
                </p>
            </div>

            <div class="artist-home-content">
                <div class="content1 displayflex">
                    <div class="content1_1">
                        <h3 >Mới phát hành</h3>
                        <a class="displayflex" href="/album/Chang-Hop-Nhau-Dau-Single-Le-Bao-Binh/SCD89BD8.html">
                            <div class="zm-card-image">
                                <figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure>
                            </div>
                            <ul>
                                <li>Single</li>
                                <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                <li>Lê Bảo Bình</li>
                                <li>12/06/2025</li>
                            </ul>
                        </a>
                    </div>
                    <div class="content1_2">
                        <div class="content1_3">
                            <h3>Bài hát nổi bật</h3>
                            {{-- <a>Tất cả</a> --}}
                        </div>
                        <div class="lists">
                            <div class="items">
                                <div class="song-thumb">
                                    <figure class="image is-40x40"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure>
                                </div>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>Lê Bảo Bình</li>
                                </ul>
                                <span>03:27</span>
                            </div>
                            <div class="items">
                                <div class="song-thumb">
                                    <figure class="image is-40x40"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure>
                                </div>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>Lê Bảo Bình</li>
                                </ul>
                                <span>03:27</span>
                            </div>
                            <div class="items">
                                <div class="song-thumb">
                                    <figure class="image is-40x40"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure>
                                </div>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>Lê Bảo Bình</li>
                                </ul>
                                <span>03:27</span>
                            </div>
                            <div class="items">
                                <div class="song-thumb">
                                    <figure class="image is-40x40"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure>
                                </div>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>Lê Bảo Bình</li>
                                </ul>
                                <span>03:27</span>
                            </div>
                            <div class="items">
                                <div class="song-thumb">
                                    <figure class="image is-40x40"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure>
                                </div>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>Lê Bảo Bình</li>
                                </ul>
                                <span>03:27</span>
                            </div>
                            <div class="items">
                                <div class="song-thumb">
                                    <figure class="image is-40x40"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure>
                                </div>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>Lê Bảo Bình</li>
                                </ul>
                                <span>03:27</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="content-album-lists">
                    <h3>Single & EP</h3>
                    <div class="album-lists">
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                    </div>
                </div>
                <div class="content-album-lists">
                    <h3>Album</h3>
                    <div class="album-lists">
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                        <ul class="album-items">
                            <li class="zm-card-image"><figure class="image is-48x48"><img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt=""></figure></li>
                            <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                            <li>6/2025</li>
                        </ul>
                    </div>
                </div>
                <div class="content-album-lists">
                    <h3>MV</h3>
                    <div class="mv-lists">
                        <div class="mv-items">
                            <div class="mv1">
                                <img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt="">
                            </div>
                            <div class="mv2">
                                <figure class="image is-40x40">
                                    <img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/0/2/3/50235e81f0314d3bcf96633fe2f7665a.jpg" alt="">
                                </figure>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>6/2025</li>
                                </ul>
                            </div>
                        </div>
                        <div class="mv-items">
                            <div class="mv1">
                                <img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt="">
                            </div>
                            <div class="mv2">
                                <figure class="image is-40x40">
                                    <img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/0/2/3/50235e81f0314d3bcf96633fe2f7665a.jpg" alt="">
                                </figure>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>6/2025</li>
                                </ul>
                            </div>
                        </div>
                        <div class="mv-items">
                            <div class="mv1">
                                <img src="https://photo-resize-zmp3.zmdcdn.me/w320_r1x1_jpeg/cover/4/1/d/2/41d24694638b3d1f4c5bc529118b9441.jpg" alt="">
                            </div>
                            <div class="mv2">
                                <figure class="image is-40x40">
                                    <img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/0/2/3/50235e81f0314d3bcf96633fe2f7665a.jpg" alt="">
                                </figure>
                                <ul>
                                    <li><h4>Chẳng Hợp Nhau Đâu (Single)</h4></li>
                                    <li>6/2025</li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="content-album-lists">
                    <h3>Bạn Có Thể Thích</h3>
                    <div class="like-lists">
                        <ul>
                            <li><img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/2/1/c/521cd27b62a1cea8eefb75e24498b910.jpg" alt=""></li>
                            <li class="artist-link"><a >Đình Dũng</a></li>
                            <li class="number-care">383K  quan tâm</li>
                            <li class="artist-care"><a>+ Quan tâm</a></li>
                        </ul>

                        <ul>
                            <li><img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/2/1/c/521cd27b62a1cea8eefb75e24498b910.jpg" alt=""></li>
                            <li class="artist-link"><a >Đình Dũng</a></li>
                            <li class="number-care">383K  quan tâm</li>
                            <li class="artist-care"><a>+ Quan tâm</a></li>
                        </ul>

                        <ul>
                            <li><img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/2/1/c/521cd27b62a1cea8eefb75e24498b910.jpg" alt=""></li>
                            <li class="artist-link"><a >Đình Dũng</a></li>
                            <li class="number-care">383K  quan tâm</li>
                            <li class="artist-care"><a>+ Quan tâm</a></li>
                        </ul>

                        <ul>
                            <li><img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/2/1/c/521cd27b62a1cea8eefb75e24498b910.jpg" alt=""></li>
                            <li class="artist-link"><a >Đình Dũng</a></li>
                            <li class="number-care">383K  quan tâm</li>
                            <li class="artist-care"><a>+ Quan tâm</a></li>
                        </ul>

                        <ul>
                            <li><img src="https://photo-resize-zmp3.zmdcdn.me/w240_r1x1_jpeg/avatars/5/2/1/c/521cd27b62a1cea8eefb75e24498b910.jpg" alt=""></li>
                            <li class="artist-link"><a >Đình Dũng</a></li>
                            <li class="number-care">383K  quan tâm</li>
                            <li class="artist-care"><a>+ Quan tâm</a></li>
                        </ul>

                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-6 col-12 pl--50">
                    <h3>Liên hệ xin bản quyền</h3>
                    <form  method="POST">
                        <input type="hidden" name="_token" value="hqhxCUGcn0iV2zixJTtHfcxF9UfdXrzSkf2UdFLa" autocomplete="off">                            
                        <input type="text" name="name" value="" placeholder="full_name" class="form-control" required="">
                        <input type="email" name="email" value="" placeholder="email" required="" class="form-control">
                        <input type="text" name="phone" value="" class="form-control" placeholder="phone" required="">
                        <textarea name="content" placeholder="content" class="form-control" required=""></textarea>
                        <button type="submit" class="rgb-btn">submit</button>
                    </form>
                </div>


            </div>


            
        </div>
    </div>
</section>


@endsection