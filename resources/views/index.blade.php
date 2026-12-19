<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная</title>
    <link rel="stylesheet" href="{{asset('css/video_feed.css')}}">
</head>

<body>
    @auth
    <a href="{{route("profile")}}" class="profile">
    @endauth
    @guest
    <a href="{{route("authorization")}}" class="profile">
    @endguest
        <div>
            @if(auth()->check() && auth()->user()->avatar)
                <img src="{{asset('storage/' . auth()->user()->avatar)}}" alt="Аватар">
            @else
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="7" r="4"></circle>
                <path d="M4 20c0-4.4 3.6-8 8-8s8 3.6 8 8H4z"></path>
            </svg>
            @endif
        </div>
    </a>
    <header>
        <h1>ВОДОВОРОТ</h1>
        <input id="search" placeholder="Поиск...">
    </header>

    <main>
        @foreach($videos as $video)
            <a href="{{ route('video', [\Illuminate\Support\Str::slug($video->video_name) ?: 'video', $video->id]) }}" class="video_block">
                <div class="video">
                    <img class="video" src="{{ asset('storage/' . $video->cover) }}" alt="Обложка видео">
                </div>
                <div class="video_inf">
                    <strong>{{ $video->video_name }}</strong>
                    <p>{{ date('d.m.Y', strtotime($video->created_at)) }}</p>
                </div>
            </a>
        @endforeach
    </main>
</body>

</html>
