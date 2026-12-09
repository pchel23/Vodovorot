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
                <tr>
                    <td data-label="Видео"><strong>НАЗВАНИЕ ВИДЕО НАЗВАНИЕ ВИДЕО</strong></td>
                    <td data-label="Описание жалобы">Описание жалобы Описание жалобы Описание жалобы Описание жалобы
                        Описание жалобы Описание жалобы Описание жалобы Описание жалобы Описание жалобы Описание жалобы
                        Описание жалобы Описание жалобы Описание жалобы Описание жалобы Описание жалобы Описание жалобы
                        Описание жалобы Описание жалобы Описание жалобы Описание жалобы Описание жалобы</td>
                    <td data-label="Дата" class="date">дата</td>
                    <td data-label="Действия">
                        <a href="#" class="btn">Посмотреть</a>
                    </td>
                </tr>
                <tr>
                    <td data-label="Видео"><strong>НАЗВАНИЕ ВИДЕО НАЗВАНИЕ ВИДЕО</strong></td>
                    <td data-label="Описание жалобы">Описание жалобы</td>
                    <td data-label="Дата" class="date">дата</td>
                    <td data-label="Действия">
                        <a href="#" class="btn">Посмотреть</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </main>
@endsection
