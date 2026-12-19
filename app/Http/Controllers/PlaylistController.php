<?php

namespace App\Http\Controllers;

use App\Models\FeaturedVideo;
use App\Models\Playlist;
use App\Models\Video;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function addVideo(Request $request, Video $video)
    {
        $validated = $request->validate([
            'playlist_id' => [
                'nullable',
                'exists:playlists,id'
            ],
            'playlist_name' => [
                'nullable',
                'string',
                'max:255'
            ],
        ]);

        if (!empty($validated['playlist_id'])) {
            $playlist = Playlist::where('id', $validated['playlist_id'])
                ->where('user_id', auth()->id())
                ->firstOrFail();
        } elseif (!empty($validated['playlist_name'])) {
            $playlist = Playlist::create([
                'user_id' => auth()->id(),
                'playlist_name' => $validated['playlist_name'],
            ]);
        } else {
            return response()->json(['message' => 'Выберите плейлист или введите название нового'], 422);
        }

        FeaturedVideo::firstOrCreate([
            'playlist_id' => $playlist->id,
            'video_id' => $video->id,
        ]);

        return response()->json([
            'message' => 'Видео добавлено в плейлист «' . $playlist->playlist_name . '»',
            'playlist' => [
                'id' => $playlist->id,
                'playlist_name' => $playlist->playlist_name,
            ],
            'is_new' => empty($validated['playlist_id']),
        ]);
    }

    public function show($name, Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }

        $videos = $playlist->videos()
            ->where('videos.status_id', 1)
            ->orderByPivot('created_at', 'desc')
            ->get();

        return view('user.playlist', compact('playlist', 'videos'));
    }

    public function update(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'playlist_name' => [
                'required',
                'string',
                'max:255'
            ],
        ],
        [
            'playlist_name.required' => 'Введите название плейлиста.',
        ]);

        $playlist->update([
            'playlist_name' => $request->playlist_name,
        ]);

        return redirect()->route('profile');
    }

    public function destroy(Playlist $playlist)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }

        $playlist->videos()->detach();
        $playlist->delete();

        return redirect()->route('profile');
    }

    public function removeVideo(Playlist $playlist, Video $video)
    {
        if ($playlist->user_id !== auth()->id()) {
            abort(403);
        }
        $playlist->videos()->detach($video->id);

        return redirect()->route('playlist.show', [
            \Illuminate\Support\Str::slug($playlist->playlist_name) ?: 'playlist',
            $playlist->id
        ]);
    }
}
