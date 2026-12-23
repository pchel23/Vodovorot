<?php

namespace App\Http\Controllers;

use App\Models\Hashtag;
use App\Models\HashtagVideo;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function form_video_add()
    {
        return view('user.add_video');
    }

    public function video_add(Request $request)
    {
        $request->validate(
            [
                "cover" => [
                    "required",
                    "image",
                    "mimes:jpeg,png,jpg,webp",
                    "max:2048"
                ],
                "video" => [
                    "required",
                    "file",
                    "mimes:mp4,mov,avi,wmv,webm,mkv",
                    "max:204800"
                ],
                "name_video" => [
                    "required",
                    "string",
                    "max:200",
                    "min:2"
                ],
                "description" => [
                    "nullable",
                    "string",
                    "max:500"
                ]
            ],
            [
                'cover.required' => 'Добавьте обложку для видео',
                'video.required' => 'Добавьте видео',
                'cover.image' => 'Файл должен быть изображением.',
                'cover.mimes' => 'Допустимые форматы картинки: jpeg, png, jpg, webp.',
                'cover.max' => 'Размер картинки не должен превышать 2 МБ.',
                'video.file' => 'Видео должно быть в виде файла.',
                'video.mimes' => 'Допустимые форматы видео: jpeg, png, jpg, webp.',
                'video.max' => 'Размер видео не должен превышать 200 МБ.',
                'name_video.required' => 'Введите название для видео.',
                'name_video.min' => 'Название видео должно содержать минимум 2 символа.',
                'name_video.max' => 'Название видео не должно превышать 200 символов.',
                'description.max' => 'Описание к видео не должно превышать 500 символов.',
            ]
        );

        $VideoPath = $request->file('video')->store("videos", 'public');
        $CoverPath = $request->file('cover')->store("covers", 'public');

        $text = $request->name_video . ' ' . $request->description;
        preg_match_all('/#\K[^\s#]+/u', $text, $matches);
        $lowerTags = array_map('mb_strtolower', $matches[0]);
        $hashtags = array_values(array_unique($lowerTags));

        $video = Video::create([
            'user_id' => auth()->user()->id,
            'status_id' => 1,
            'cover' => $CoverPath,
            'video' => $VideoPath,
            'video_name' => $request->name_video,
            'video_description' => $request->description
        ]);

        foreach ($hashtags as $tag) {
            $hashtag = Hashtag::firstOrCreate(['hashtag_name' => $tag]);
            HashtagVideo::create([
                'hashtag_id' => $hashtag->id,
                'video_id' => $video->id,
            ]);
        };

        return redirect()->route('profile');
    }

    public function form_video_edit(Video $video)
    {
        if ($video->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.edit_video', compact('video'));
    }

    public function video_edit(Request $request, Video $video)
    {

        if ($video->user_id !== auth()->id()) {
            abort(403);
        }
        $request->validate(
            [
                "cover" => [
                    "nullable",
                    "image",
                    "mimes:jpeg,png,jpg,webp",
                    "max:2048"
                ],
                "video" => [
                    "nullable",
                    "file",
                    "mimes:mp4,mov,avi,wmv,webm,mkv",
                    "max:204800"
                ],
                "name_video" => [
                    "required",
                    "string",
                    "max:200",
                    "min:2"
                ],
                "description" => [
                    "nullable",
                    "string",
                    "max:500"
                ]
            ],
            [
                'cover.image' => 'Файл должен быть изображением.',
                'cover.mimes' => 'Допустимые форматы картинки: jpeg, png, jpg, webp.',
                'cover.max' => 'Размер картинки не должен превышать 2 МБ.',
                'video.file' => 'Видео должно быть в виде файла.',
                'video.mimes' => 'Допустимые форматы видео: jpeg, png, jpg, webp.',
                'video.max' => 'Размер видео не должен превышать 200 МБ.',
                'name_video.required' => 'Введите название для видео.',
                'name_video.min' => 'Название видео должно содержать минимум 2 символа.',
                'name_video.max' => 'Название видео не должно превышать 200 символов.',
                'description.max' => 'Описание к видео не должно превышать 500 символов.',
            ]
        );

        $data = [
            'video_name' => $request->name_video,
            'video_description' => $request->description,
        ];

        if ($request->hasFile('cover')) {
            if ($video->cover) {
                Storage::disk('public')->delete($video->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->hasFile('video')) {
            if ($video->video) {
                Storage::disk('public')->delete($video->video);
            }
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        if ($video->status_id == 2) {
            $data['status_id'] = 3;
        }

        $video->update($data);

        $text = $request->name_video . ' ' . $request->description;
        preg_match_all('/#\K[^\s#]+/u', $text, $matches);
        $lowerTags = array_map('mb_strtolower', $matches[0]);
        $hashtags = array_values(array_unique($lowerTags));

        foreach ($hashtags as $tag) {
            $hashtag = Hashtag::firstOrCreate(['hashtag_name' => $tag]);
            HashtagVideo::firstOrCreate([
                'hashtag_id' => $hashtag->id,
                'video_id' => $video->id,
            ]);
        };

        return redirect()->route('profile');
    }

    public function destroy(Video $video)
    {
        if ($video->user_id !== auth()->id()) {
            abort(403);
        }
        $video->delete();

        return redirect()->route('profile');
    }
}
