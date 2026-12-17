<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/video_forms.css') }}">
    <script async defer src="{{asset('js/preview.js')}}"></script>
</head>

<body>
    <header>
        <h1>ВОДОВОРОТ</h1>
        <a href="{{route('profile')}}" class="btn-back">НАЗАД</a>
    </header>
    <main>
        @yield('form_content')
    </main>
</body>

</html>
