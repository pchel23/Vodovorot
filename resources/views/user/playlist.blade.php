<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $playlist->playlist_name }}</title>
    <link rel="stylesheet" href="{{ asset('css/playlist.css') }}">
</head>

<body>
    <header>
        <h2>ВОДОВОРОТ</h2>
        <div class="playlist_inf">
            <h1>{{ $playlist->playlist_name }}</h1>
            <input id="search" placeholder="Поиск...">
        </div>
        <a href="{{route('profile')}}" class="btn-back">НАЗАД</a>
    </header>

    <main>
        @foreach ($videos as $video)
            <div class="video_block">
                <a href="{{ route('video', [\Illuminate\Support\Str::slug($video->video_name) ?: 'video', $video->id]) }}">
                    <img src="{{ asset('storage/' . $video->cover) }}" class="video" alt="">
                </a>
                <div class="video_inf">
                    <a href="{{ route('video', [\Illuminate\Support\Str::slug($video->video_name) ?: 'video', $video->id]) }}"
                        style="text-decoration: none; color: inherit;">
                        <strong>{{ $video->video_name }}</strong>
                    </a>
                    <div class="ctrl-btn">
                        <form method="POST" action="{{ route('playlists.videos.destroy', [$playlist->id, $video->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn delit">Удал</button>
                        </form>
                        <p>{{ date('d.m.Y', strtotime($video->created_at)) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </main>
</body>

</html>
