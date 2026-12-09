@extends('layouts.user_forms')
@section('title', 'Авторизация')
@section('form_content')
    <form class="form-box">
        <label>Почта</label>
        <input type="email" name="email" required>

        <label>Пароль</label>
        <input type="password" name="password" required>

        <button type="submit">Авторизоваться</button>
        <p class="auth-link">Нет аккаунта? <a href="#">Зарегистрироваться</a></p>
    </form>
@endsection
