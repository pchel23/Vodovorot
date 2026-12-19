<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Видео</title>
    <link rel="stylesheet" href="{{ asset('css/item_video.css') }}">
    <script src="{{ asset('js/item_video.js') }}" defer></script>
    <script src="{{ asset('js/menu.js') }}" defer></script>
</head>

<body>
    <header>
        <h1>ВОДОВОРОТ</h1>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('index') }}"
            class="btn-back">НАЗАД</a>
    </header>
    <main>
        <div class="video_block">
            <video class="video" controls>
                <source src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
            </video>
            <button type="button" class="video-star-btn" id="star-menu-btn" title="Действия с видео">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                </svg>
            </button>

            <div class="video-star-menu" id="star-menu">
                <button type="button" id="add-to-playlist-btn">Добавить в плейлист</button>
                <button type="button" id="report-video-btn">Пожаловаться</button>
            </div>

            <div class="video_inf">
                <p>{{ $video->video_name }}</p>
                <div class="grade" data-url="{{ route('videos.react', $video->id) }}" data-token="{{ csrf_token() }}">
                    <div class="like">
                        <button type="button" id="like-btn" class="{{ $isLiked ? 'active' : '' }}">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.59 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-2z" />
                            </svg>
                        </button>
                        <strong id="likes-count">{{ $video->likes_count }}</strong>
                    </div>
                    <div class="dislike">
                        <button type="button" id="dislike-btn" class="{{ $isDisliked ? 'active' : '' }}">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M15 3H6c-.83 0-1.54.5-1.84 1.22l-3.02 7.05c-.09.23-.14.47-.14.73v2c0 1.1.9 2 2 2h6.31l-.95 4.57-.03.32c0 .41.17.79.44 1.06L9.83 23l6.59-6.59c.36-.36.58-.86.58-1.41V5c0-1.1-.9-2-2-2zm4 0v12h4V3h-4z" />
                            </svg>
                        </button>
                        <strong id="dislikes-count">{{ $video->dislikes_count }}</strong>
                    </div>
                </div>
                <div class="autor"><img class="avatar_autor"
                        src="{{ asset('storage/' . $video->user->avatar) }}">{{ $video->user->name }}</div>
                <button type="button" id="show-description-btn">Описание</button>
            </div>
            <div class="description" id="video-description">{{ $video->video_description }}</div>
            <div class="comments_inf">
                <h3>Комментарии (<span id="comments-count">{{ $video->comments->count() }}</span>)</h3>
                @auth
                    <button type="button" id="add-comment-btn">Оставить комментарий</button>
                @endauth
            </div>
            <div class="comments" id="comments-list">
                @foreach ($video->comments as $comment)
                    @if ($comment->comment_id == null)
                        <div>
                            <div class="user_inf">
                                <img class="avatar" src="{{ asset('storage/' . $comment->user->avatar) }}">
                                <strong>{{ $comment->user->name }}</strong>
                            </div>
                            <div class="comment">
                                {{ $comment->comment_description }}
                                <span>{{ $comment->edited ? '(Отредактирован)' : '' }}</span>
                                <span>{{ $comment->created_at->format('d.m.Y') }}</span>
                                @auth
                                    <button type="button" class="reply-btn" data-comment-id="{{ $comment->id }}"
                                        data-user-name="{{ $comment->user->name }}">Ответить</button>
                                @endauth
                            </div>
                            <div class="replies" id="replies-{{ $comment->id }}" style="margin-left: 30px;">
                                @foreach ($comment->replies as $reply)
                                    <div class="reply-item">
                                        <div class="user_inf">
                                            <img class="avatar" src="{{ asset('storage/' . $reply->user->avatar) }}">
                                            <strong>{{ $reply->user->name }}</strong>
                                        </div>
                                        <div class="comment">
                                            {{ $reply->comment_description }}
                                            <span>{{ $reply->edited ? '(Отредактирован)' : '' }}</span>
                                            <span>{{ $reply->created_at->format('d.m.Y') }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </main>

    <div class="dark-overlay" id="dark-overlay">
        <button id="close-overlay-btn" class="close-btn">&times;</button>
        <div class="comments_add" id="comment-form-container">
            <h3 id="modal-title">Оставить комментарий</h3>
            <form id="comment-form" action="{{ route('comments.store', $video->id) }}" method="POST">
                @csrf
                <input type="hidden" name="comment_id" id="parent-comment-id" value="">
                <textarea name="comment_description" id="comment-text" placeholder="Введите комментарий..." required></textarea>
                <button type="submit" id="submit-comment-btn">Отправить</button>
            </form>
        </div>
    </div>

    <template id="comment-template">
        <div>
            <div class="user_inf">
                <img class="avatar" src="">
                <strong></strong>
            </div>
            <div class="comment">
                <span class="comment-date"></span>
                <button type="button" class="reply-btn" data-comment-id="" data-user-name="">Ответить</button>
            </div>
            <div class="replies" style="margin-left: 30px;"></div>
        </div>
    </template>

    <div class="dark-overlay" id="dark-overlay-violation">
        <button type="button" id="close-violation-btn" class="close-btn">&times;</button>

        <div class="violation-modal">
            <h3>Жалоба на видео</h3>
            <form id="violation-form" action="{{ route('videos.report', $video->id) }}" method="POST">
                @csrf
                <div class="violation-list">
                    <div class="violation-list">
                        @foreach ($violations as $violation)
                            <label class="violation-item">
                                <input type="radio" name="violation_id" value="{{ $violation->id }}" required>
                                <span class="custom-check"></span>
                                <span>{{ $violation->violation_name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit">Отправить жалобу</button>
            </form>
        </div>
    </div>

    <div class="dark-overlay" id="dark-overlay-playlist">
        <button type="button" id="close-playlist-btn" class="close-btn">&times;</button>
        <div class="playlist-modal">
            <h3>Добавить в плейлист</h3>
            <div class="playlist-list" id="playlist-list" data-url="{{ route('videos.playlist', $video->id) }}"
                data-token="{{ csrf_token() }}">
                @forelse($playlists as $playlist)
                    <button type="button" class="playlist-item-btn" data-playlist-id="{{ $playlist->id }}">
                        {{ $playlist->playlist_name }}
                    </button>
                @empty
                    <p id="no-playlists-msg">У вас пока нет плейлистов</p>
                @endforelse
            </div>
            <hr>
            <form id="create-playlist-form" action="{{ route('videos.playlist', $video->id) }}" method="POST">
                @csrf
                <input type="text" name="playlist_name" placeholder="Название нового плейлиста..." required>
                <button type="submit">Сохранить</button>
            </form>
        </div>
    </div>
</body>

</html>
