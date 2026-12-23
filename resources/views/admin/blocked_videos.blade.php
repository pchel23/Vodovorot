@extends('layouts.admin')
@section('title', 'Заблокированные видео')
@section('content')
    <header>
        <h1>Заблокированные видео</h1>
        <div class="search-wrap">
            <input id="search" placeholder="Поиск...">
            <select id="filter-reason">
                <option value="all">Все жалобы</option>
                <option value="spam">Спам</option>
                <option value="abuse">Нарушение правил</option>
                <option value="copyright">Авторские права</option>
            </select>
            <select id="filter-date">
                <option value="new">Сначала новые</option>
                <option value="old">Сначала старые</option>
            </select>
        </div>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>Название видео</th>
                    <th>Описание жалобы</th>
                    <th>Дата жалобы</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($videos as $video)
                <tr>
                    <td data-label="Видео"><strong>{{ $video->video_name }}</strong></td>
                    <td data-label="Описание жалобы">
                        @foreach($video->complaints as $complaint)
                            <div>{{ $complaint->violation->violation_name ?? 'Не указана' }}</div>
                        @endforeach
                    </td>
                    <td data-label="Дата" class="date">
                        @foreach($video->complaints as $complaint)
                            <div>{{ date('d.m.Y', strtotime($complaint->created_at)) }}</div>
                        @endforeach
                    </td>
                    <td data-label="Действия">
                        <button type="button"
                                class="btn view-video-btn"
                                data-video-url="{{ asset('storage/' . $video->video) }}"
                                data-name="{{ $video->video_name }}"
                                data-description="{{ $video->video_description }}"
                                data-delete-url="{{ route('admin.videos.delete', $video->id) }}"
                                data-block-url="{{ route('admin.videos.block', $video->id) }}"
                                data-ignore-url="{{ route('admin.videos.ignore', $video->id) }}">
                            Посмотреть
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </main>
    <div id="videoReviewModal" class="admin-modal-overlay" style="display: none;">
        <div class="admin-modal-box">
            <button type="button" id="closeReviewModal" class="admin-modal-close">&times;</button>

            <video id="modalVideoPlayer" controls>
                <source id="modalVideoSource" src="" type="video/mp4">
            </video>

            <h3 id="modalVideoTitle"></h3>
            <p id="modalVideoDesc"></p>

            <div class="modal-actions">
                <form id="formDeleteVideo" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">Удалить</button>
                </form>
                <form id="formBlockVideo" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-warning">Заблокировать</button>
                </form>
                <form id="formIgnoreVideo" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary">Проигнорировать</button>
                </form>
            </div>
        </div>
    </div>
@endsection
