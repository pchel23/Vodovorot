@extends('layouts.user_forms')
@section('title', 'Авторизация')
@section('form_content')
    <form class="form-box" action="{{route('login')}}" method="POST">
        @csrf
        <label>Почта</label>
        <input type="email" name="email" value="{{old('email')}}" @error('email') class="error-input" @enderror required>
        @error('email')
            <span class="error-message">{{$message}}</span>
        @enderror

        <label>Пароль</label>
        <input type="password" name="password" @error('password') class="error-input" @enderror required>
        @error('password')
            <span class="error-message">{{$message}}</span>
        @enderror

        <button type="submit">Авторизоваться</button>
        <p class="auth-link">Нет аккаунта? <a href="{{route("registration")}}">Зарегистрироваться</a></p>
    </form>
@endsection
