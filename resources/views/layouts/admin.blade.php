<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{asset('css/admin.css')}}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.17.5/dist/cdn.min.js"></script>
    <script defer src="{{asset('js/modal_admin.js')}}"></script>
</head>

<body x-data="{ open: false }">
    <h2 class="logo">ВОДОВОРОТ</h2>
    <button type="button" class="menu" @click.prevent="open = true">
        <div>
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#140358" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </div>
    </button>

    <div class="sidebar-overlay" x-bind:class="{ 'active': open }" x-on:click="open = false"></div>

    <aside class="sidebar" :class="{ 'active': open }">
        <button type="button" class="close-btn" x-on:click="open = false">&times;</button>
        <a href="{{route('admin.for_consideration')}}" class="sidebar-link">На рассмотрении</a>
        <a href="{{route('blocked.video')}}" class="sidebar-link">Заблокированные видео</a>
        <a href="#" class="sidebar-link">Популярность хештегов</a>
        <form action="{{route('logout')}}" method="POST" class="sidebar-link">@csrf<button type="submit">Выйти</button></form>
    </aside>

    @yield('content')

</body>
</html>
