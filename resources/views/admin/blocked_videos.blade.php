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
                    <th>Дата блокировки</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($videos as $video)
                <tr>
                    <td data-label="Видео"><strong>{{$video->video_name}}</strong></td>
                    @foreach($video->complaints as $complaint)
                    <td data-label="Описание жалобы">{{$complaint->violation->violation_name}}</td>
                    <td data-label="Дата" class="date">{{date('d.m.Y', strtotime($complaint->created_at))}}</td>
                    @endforeach
                    <td data-label="Действия">
                        <a href="#" class="btn">Посмотреть</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </main>
@endsection
