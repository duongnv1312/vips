                <div class="artist-home-content">
                    <h2>Nhạc Pop, Ballad</h2>
                    <div class="like-lists" id="ballad_list">
                        @foreach ($musican_ballads as $musican_ballad)
                            <ul>
                                <li>
                                    <div class="scales115">
                                        <a href="{{ urlMusican($musican_ballad->slug) }}"><img src="{{ avatarMusican($musican_ballad->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_ballad->slug) }}" href="">{{ $musican_ballad->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                </div>
                
                <div class="artist-home-content">
                    <h2>Nhạc Trẻ</h2>
                    <div class="like-lists" id="nhactre_list">
                        @foreach ($musican_nhactres as $musican_nhactre)
                            <ul>
                                <li>
                                    <div class="scales115">
                                        <a href="{{ urlMusican($musican_nhactre->slug) }}"><img src="{{avatarMusican($musican_nhactre->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_nhactre->slug) }}">{{ $musican_nhactre->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                </div>

                <div class="artist-home-content">
                    <h2>Nhạc Trữ Tình Bolero</h2>
                    <div class="like-lists" id="bolero_list">
                        @foreach ($musican_boleros as $musican_bolero)
                            <ul>
                                <li>
                                    <div class="scales115">
                                        <a href="{{ urlMusican($musican_bolero->slug) }}"><img src="{{ avatarMusican($musican_bolero->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_bolero->slug) }}" href="">{{ $musican_bolero->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                </div>


                <div class="artist-home-content">
                    <h2>Nhạc Dân Ca Cải Lương</h2>
                    <div class="like-lists" id="cailuong_list">
                        @foreach ($musican_cailuongs as $musican_cailuong)
                            <ul>
                                <li >
                                    <div class="scales115">
                                         <a href="{{ urlMusican($musican_cailuong->slug) }}"><img  src="{{ avatarMusican($musican_cailuong->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_cailuong->slug) }}">{{ $musican_cailuong->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                </div>


                <div class="artist-home-content">
                    <h2>Nhạc Thiếu Nhi</h2>
                    <div class="like-lists" id="ballad_list">
                        @foreach ($musican_thieunhis as $musican_thieunhi)
                            <ul>
                                <li>
                                    <div class="scales115">
                                        <a href="{{ urlMusican($musican_thieunhi->slug) }}"><img src="{{ avatarMusican($musican_thieunhi->avatar) }}"></a>
                                    </div>
                                </li>
                                <li class="artist-link"><a class="musican-name" href="{{ urlMusican($musican_thieunhi->slug) }}" href="">{{ $musican_thieunhi->name }}</a></li>
                            </ul>
                        @endforeach
                    </div>
                </div>