@extends('layouts.admin')
@section('title', 'Популярность хештегов')
@section('content')
    <header>
        <h1>Популярность хештегов</h1>
        <div class="search-wrap">
            <input id="search" placeholder="Поиск по хештегу...">
            <select id="filter-period">
                <option value="all">За всё время</option>
                <option value="day">За 24 часа</option>
                <option value="week">За неделю</option>
                <option value="month">За месяц</option>
            </select>
            <select id="filter-limit">
                <option value="10">Топ-10</option>
                <option value="20">Топ-20</option>
                <option value="50">Топ-50</option>
            </select>
        </div>
    </header>

    <main>
        <div>
            <div class="chart-header">
                <span>Хештег</span>
                <span>Количество видео</span>
            </div>

            <div class="chart-body">
                <div class="chart-row">
                    <div class="tag-name"><strong>#хештег</strong></div>
                    <div class="bar-wrap">
                        <div class="bar" style="--percent: 100%;"></div>
                    </div>
                    <div class="tag-count">14 250</div>
                </div>

                <div class="chart-row">
                    <div class="tag-name"><strong>#хештег</strong></div>
                    <div class="bar-wrap">
                        <div class="bar" style="--percent: 69%;"></div>
                    </div>
                    <div class="tag-count">14 250</div>
                </div>

                <div class="chart-row">
                    <div class="tag-name"><strong>#хештег</strong></div>
                    <div class="bar-wrap">
                        <div class="bar" style="--percent: 52%;"></div>
                    </div>
                    <div class="tag-count">14 250</div>
                </div>

                <div class="chart-row">
                    <div class="tag-name"><strong>#хештег</strong></div>
                    <div class="bar-wrap">
                        <div class="bar" style="--percent: 34%;"></div>
                    </div>
                    <div class="tag-count">14 250</div>
                </div>

                <div class="chart-row">
                    <div class="tag-name"><strong>#хештег</strong></div>
                    <div class="bar-wrap">
                        <div class="bar" style="--percent: 18%;"></div>
                    </div>
                    <div class="tag-count">14 250</div>
                </div>
            </div>
        </div>
    </main>
@endsection
