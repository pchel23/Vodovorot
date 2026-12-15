@extends('layouts.user_forms')
@section('title', 'Редактирование профиля')
@section('form_content')
    <form class="form-box" action="{{ route('edit_user') }}", method="POST" и enctype="multipart/form-data">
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
        <input type="text" name="name" value="{{old('name')?old('name'):auth()->user()->name}}" @error('name') class="error-input" @enderror required>
        @error('name')
            <span class="error-message">{{$message}}</span>
        @enderror

        <label>Номер телефона</label>
        <input type="tel" name="phone" @error('phone') class="error-input" @enderror value="{{old('phone')?old('phone'):auth()->user()->phone}}">
        @error('phone')
            <span class="error-message">{{$message}}</span>
        @enderror

        <label>Пароль</label>
        <input type="password" name="password" @error('password') class="error-input" @enderror>
        @error('password')
            <span class="error-message">{{$message}}</span>
        @enderror

        <label>Повторите пароль</label>
        <input type="password" name="password_confirmation">

        <button type="submit">Редактировать</button>
    </form>
@endsection
