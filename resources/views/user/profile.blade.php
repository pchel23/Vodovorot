<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link rel="stylesheet" href="{{asset('css/profile.css')}}">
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
                <a class="link_add" href="#">
                    <div class="add_video">
                        <p>+</p>
                    </div>
                </a>
                <div class="video_block">
                    <div class="video"></div>
                    <div class="video_inf">
                        <strong>Название название Название название Название название Название название Название
                            название Название название Название название</strong>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                            <p>статус дата</p>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="video"></div>
                    <div class="video_inf">
                        <strong>Название название Название название Название название Название название Название
                            название Название название Название название</strong>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                            <p>статус дата</p>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="video"></div>
                    <div class="video_inf">
                        <strong>Название название Название название Название название Название название Название
                            название Название название Название название</strong>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                            <p>статус дата</p>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="video"></div>
                    <div class="video_inf">
                        <strong>Название название Название название Название название Название название Название
                            название Название название Название название</strong>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                            <p>статус дата</p>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="video"></div>
                    <div class="video_inf">
                        <strong>Название название Название название Название название Название название Название
                            название Название название Название название</strong>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                            <p>статус дата</p>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="video"></div>
                    <div class="video_inf">
                        <strong>Название название Название название Название название Название название Название
                            название Название название Название название</strong>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                            <p>статус дата</p>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-more">Ещё</button>
        </div>
        <h3>Плейлисты</h3>
        <div class="playlists">
            <button type="button" class="slider-btn prev"
                onclick="this.nextElementSibling.scrollBy({left: -300, behavior: 'smooth'})">&#10094;</button>
            <div class="playlist_track">
                <div class="video_block">
                    <div class="playlist_inf">
                        <strong>Название плейлиста</strong>
                        <p>12 видео</p>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="playlist_inf">
                        <strong>Название плейлиста</strong>
                        <p>12 видео</p>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="playlist_inf">
                        <strong>Название плейлиста</strong>
                        <p>12 видео</p>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="playlist_inf">
                        <strong>Название плейлиста</strong>
                        <p>12 видео</p>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                        </div>
                    </div>
                </div>
                <div class="video_block">
                    <div class="playlist_inf">
                        <strong>Название плейлиста</strong>
                        <p>12 видео</p>
                        <div class="ctrl-btn">
                            <a class="btn edit" href="#">Ред</a>
                            <a class="btn delit" href="#">Удал</a>
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="slider-btn next"
                onclick="this.previousElementSibling.scrollBy({left: 300, behavior: 'smooth'})">&#10095;</button>
        </div>
        <form action="{{route('logout')}}" method="POST" class="logout-wrapper">
            @csrf
            <button type="submit" class="logout">Выйти</button>
        </form>
    </main>
</body>

</html>
