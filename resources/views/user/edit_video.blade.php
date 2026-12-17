@extends('layouts.video_forms')
@section('title', 'Редактирование видео')
@section('form_content')
    <form class="form-box" action="{{ route('video_edit', $video) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-column">
            <div class="field-group">
                <label for="cover">Обложка</label>
                <img id="cover-preview" class="file-box" src="{{asset('storage/' . $video->cover)}}">

                <input type="file" id="cover" name="cover" accept="image/*"
                    onchange="showPreview(this, 'cover-preview')" class="file-input @error('cover') error-input @enderror">
                @error('cover')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="field-group">
                <label for="video">Видео</label>
                <video id="video-preview" class="file-box" controls playsinline
                    src="{{asset('storage/' . $video->video)}}">
                </video>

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
                <textarea name="name_video" class="title-input @error('name_video') error-input @enderror">{{ old('name_video', $video->video_name) }}</textarea>
                @error('name_video')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            <div class="field-group grow">
                <label for="description">Описание</label>
                <textarea name="description" class="desc-input @error('description') error-input @enderror">{{ old('description', $video->video_description) }}</textarea>
                @error('description')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-submit">Редактировать</button>
        </div>
    </form>
@endsection
