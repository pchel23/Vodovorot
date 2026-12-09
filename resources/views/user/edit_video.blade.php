@extends('layouts.video_forms')
@section('title', 'Редактирование видео')
@section('form_content')
    <form class="form-box">
        <div class="form-column">
            <div class="field-group">
                <label for="cover">Обложка</label>
                <input type="file" id="cover" name="cover" accept="image/*" class="file-box">
            </div>
            <div class="field-group">
                <label for="video">Видео</label>
                <input type="file" id="video" name="video" accept="video/*" class="file-box">
            </div>
        </div>

        <div class="form-column">
            <div class="field-group">
                <label for="name_video">Название видео</label>
                <textarea id="name_video" name="name_video" class="title-input"></textarea>
            </div>
            <div class="field-group grow">
                <label for="description">Описание</label>
                <textarea id="description" name="description" class="desc-input"></textarea>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-submit">Редактировать</button>
        </div>
    </form>
@endsection
