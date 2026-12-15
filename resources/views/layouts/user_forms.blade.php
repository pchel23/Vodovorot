<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/user_forms.css') }}">
</head>

<body>
    <header>
        <h1>ВОДОВОРОТ</h1>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('index') }}" class="btn-back">НАЗАД</a>
    </header>
    <main>
        @yield('form_content')
    </main>

    <script>
        function previewAvatar(input) {
            const preview = document.getElementById('avatar-preview');
            if (input.files && input.files[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
                preview.style.display = 'block';
            }
        }
    </script>
</body>

</html>
