@extends('layouts.user_forms')
@section('title', 'Регистрация')
@section('form_content')
    <form class="form-box">
        <label class="avatar-upload" title="Загрузить фото">
            <input type="file" name="avatar" accept="image/*" onchange="previewAvatar(this)">
            <img id="avatar-preview" alt="">
            <span class="plus-icon">+</span>
        </label>

        <label>Имя</label>
        <input type="text" name="name" required>

        <label>Почта</label>
        <input type="email" name="email" required>

        <label>Номер телефона</label>
        <input type="tel" name="phone">

        <label>Пароль</label>
        <input type="password" name="password" required>

        <label>Повторите пароль</label>
        <input type="password" name="password_confirm" required>

        <button type="submit">Зарегистрироваться</button>
        <p class="auth-link">Есть аккаунт? <a href="#">Войти</a></p>
    </form>
@endsection
