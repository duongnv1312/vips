@foreach ($musican->musican_song as $song)
    <ul class="album-items">
        <li class="zm-card-image"><a href="{{ $song->link }}" target="_blank"><figure class="image is-48x48"><img src="{{ thumbnailSong($song->thumbnail) }}" alt=""></figure></a></li>
        <li class="fontweightbold"><a href="{{ $song->link }}" target="_blank">{{ $song->title }}</a></li>
        <li>{{ reformatDateTime($song->created_at) }}</li>
    </ul>
@endforeach