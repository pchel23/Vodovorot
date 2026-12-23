<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link rel="stylesheet" href="{{asset('css/profile.css')}}">
    <script src="{{ asset('js/modal.js') }}" defer></script>
</head>

<body>
    <header>
        <h1>ВОДОВОРОТ</h1>
        <a href="{{route('index')}}" class="btn-back">НАЗАД</a>
    </header>
    <main>
        <div class="block_user">
            <video autoplay muted loop playsinline poster="{{asset('img/poster.jpg')}}">
                <source src="{{asset('video/fish.mp4')}}" type="video/mp4">
            </video>
            <img src="{{asset('storage/' . auth()->user()->avatar)}}" class="avatar">
            <div class="user">
                <div class="user_inf">
                    <strong>{{auth()->user()->name}}</strong>
                    <p>{{auth()->user()->email}}</p>
                </div>
                <a href="{{route('edit')}}">Редактировать</a>
            </div>
        </div>
        <h3>Мои видео</h3>
        <div class="my_video">
            <div class="filters">
                <input id="search" placeholder="Поиск">
                <select>
                    <option>Все видео</option>
                </select>
            </div>
            <div class="list_video">
                <a class="link_add" href="{{route('form_video_add')}}">
                    <div class="add_video">
                        <p>+</p>
                    </div>
                </a>
                @foreach ($videos as $video)
                    <div class="video_block @if($video->status_id != 1) blocked @endif">
                        @if ($video->status_id == 1)
                            <a href="{{ route('video', [\Illuminate\Support\Str::slug($video->video_name) ?: 'video', $video->id]) }}">
                                <img src="{{ asset('storage/' . $video->cover) }}" class="video" alt="">
                            </a>
                        @else
                            <img src="{{ asset('storage/' . $video->cover) }}" class="video" alt="">
                        @endif

                        <div class="video_inf">
                            <strong>{{ $video->video_name }}</strong>
                            <div class="ctrl-btn">
                                @if($video->status_id != 4)
                                <a class="btn edit" href="{{ route('form_video_edit', $video->id) }}">Ред</a>
                                @endif
                                <form action="{{ route('video_delete', $video) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn delit">Удал</button>
                                </form>
                                <p>{{ $video->status_name }} {{ date('d.m.Y', strtotime($video->created_at)) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn-more">Ещё</button>
        </div>
        <h3>Плейлисты</h3>
        <div class="playlists">
            <button type="button" class="slider-btn prev"
                onclick="this.nextElementSibling.scrollBy({left: -300, behavior: 'smooth'})">&#10094;</button>
            <div class="playlist_track">
                @foreach($playlists as $playlist)
                    <div class="video_block">
                        <div class="playlist_inf">
                            <a href="{{ route('playlist.show', [\Illuminate\Support\Str::slug($playlist->playlist_name) ?: 'playlist', $playlist->id]) }}" style="text-decoration: none; color: inherit;">
                                <strong>{{ $playlist->playlist_name }}</strong>
                                <p>{{ $playlist->videos_count }} видео</p>
                            </a>

                            <div class="ctrl-btn">
                                <button type="button" class="btn edit" data-id="{{ $playlist->id }}"
                                data-name="{{ $playlist->playlist_name }}"
                                onclick="openEditModal(this)">Ред</button>

                                <form action="{{ route('playlists.destroy', $playlist->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Удалить плейлист «{{ $playlist->playlist_name }}»?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn delit">Удал</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="slider-btn next"
                onclick="this.previousElementSibling.scrollBy({left: 300, behavior: 'smooth'})">&#10095;</button>
        </div>
        <form action="{{route('logout')}}" method="POST" class="logout-wrapper">
            @csrf
            <button type="submit" class="logout">Выйти</button>
        </form>
    </main>

    <div id="editPlaylistModal" class="modal-overlay" style="display: none;">
        <div class="modal-box">
            <h3>Редактировать плейлист</h3>
            <form id="editPlaylistForm" method="POST">
                @csrf
                @method('PUT')

                <input type="text" name="playlist_name" id="editPlaylistInput" required>
                <div>
                    <button type="button" class="btn-delit" onclick="closeEditModal()">Отмена</button>
                    <button type="submit" class="btn save">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
