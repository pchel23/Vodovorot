@extends('layouts.user_forms')
@section('title', 'Регистрация')
@section('form_content')
    <form class="form-box" action="{{ route('reg') }}", method="POST" и enctype="multipart/form-data">
        @csrf
        <label class="avatar-upload" title="Загрузить фото">
            <input type="file" name="avatar" accept="image/*" onchange="previewAvatar(this)">
            <img id="avatar-preview" alt="">
            <span class="plus-icon">+</span>
        </label>
        @error('avatar')
            <span>{{ $message }}</span>
        @enderror

        <label>Имя</label>
        <input type="text" name="name" value="{{old('name')}}" @error('name') class="error-input" @enderror required>
        @error('name')
            <span class="error-message">{{$message}}</span>
        @enderror

        <label>Почта</label>
        <input type="email" name="email" value="{{old('email')}}" @error('email') class="error-input" @enderror required>
        @error('email')
            <span class="error-message">{{$message}}</span>
        @enderror

        <label>Номер телефона</label>
        <input type="tel" name="phone" @error('phone') class="error-input" @enderror value="{{old('phone')}}">
        @error('phone')
            <span class="error-message">{{$message}}</span>
        @enderror

        <label>Пароль</label>
        <input type="password" name="password" @error('password') class="error-input" @enderror required>
        @error('password')
            <span class="error-message">{{$message}}</span>
        @enderror

        <label>Повторите пароль</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Зарегистрироваться</button>
        <p class="auth-link">Есть аккаунт? <a href="{{route("authorization")}}">Войти</a></p>
    </form>
@endsection
