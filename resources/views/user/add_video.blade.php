@extends('layouts.video_forms')
@section('title', 'Добавление видео')
@section('form_content')
    <form class="form-box" action="{{ route('video_add') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-column">
            <div class="field-group">
                <label for="cover">Обложка</label>
                <img id="cover-preview" class="file-box" alt="Предпросмотр обложки" style="display: none;">

                <input type="file" name="cover" accept="image/*" onchange="showPreview(this, 'cover-preview')"
                    class="file-input @error('cover') error-input @enderror">
                @error('cover')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="video">Видео</label>
                <video id="video-preview" class="file-box" controls playsinline style="display: none;"></video>

                <input type="file" id="video" name="video" accept="video/*"
                    onchange="showPreview(this, 'video-preview')" class="file-input @error('video') error-input @enderror">
                @error('video')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-column">
            <div class="field-group">
                <label for="name_video">Название видео</label>
                <textarea name="name_video" class="title-input @error('name_video') error-input @enderror">{{ old('name_video') }}</textarea>
                @error('name_video')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="field-group grow">
                <label for="description">Описание</label>
                <textarea name="description" class="desc-input @error('description') error-input @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-submit">Добавить</button>
        </div>
    </form>
@endsection
