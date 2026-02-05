
    @foreach ($musicans as $musican)
        <ul>
            <li>
                <div class="scales115">
                    <a href="{{ urlMusican($musican->slug) }}"><img src="{{ avatarMusican($musican->avatar) }}" alt=""></a>
                </div>
            </li>
            <li class="music-link"><a class="musican-name" href="{{ urlMusican($musican->slug) }}">{{ $musican->name }}</a></li>
        </ul>
    @endforeach
