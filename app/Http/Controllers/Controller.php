<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Video;
use App\Models\Violation;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index(){
        $videos = Video::where('status_id', 1)
            ->latest('videos.created_at')
            ->get();
        return view('index', compact('videos'));
    }

    public function blocked_video(){
        $videos = Video::where('status_id', 1)
            ->has('complaints')
            ->with('complaints.violation')
            ->get();

        return view('admin.blocked_videos', compact('videos'));
    }

    public function profile(){
        $playlists = Playlist::where('user_id', auth()->id())
            ->withCount('videos')
            ->latest()
            ->get();

        $videos = Video::join('statuses', 'videos.status_id', '=', 'statuses.id')
            ->where('videos.user_id', Auth::id())
            ->select('videos.*', 'statuses.status_name as status_name')
            ->latest('videos.created_at')
            ->get();
        return view('user.profile',  compact('videos', 'playlists'));
    }

    public function video($name, $id){

        $video = Video::with([
            'user:id,name,avatar',
            'comments' => function ($query) {
                $query->select('id', 'video_id', 'user_id', 'comment_description', 'edited', 'comment_id', 'created_at')
                      ->latest();
            },
            'comments.user:id,name,avatar',
            'comments.replies' => function ($query) {
                $query->select('id', 'video_id', 'user_id', 'comment_description', 'edited', 'comment_id', 'created_at')
                      ->oldest();
            },
            'comments.replies.user:id,name,avatar'
        ])
            ->withCount(['likes', 'dislikes'])
            ->where('id', $id)
            ->where('status_id', 1)
            ->firstOrFail();

        $isLiked = auth()->check() && $video->likes()->where('user_id', auth()->id())->exists();
        $isDisliked = auth()->check() && $video->dislikes()->where('user_id', auth()->id())->exists();

        $violations = Violation::all();

        $playlists = auth()->check()
            ? Playlist::where('user_id', auth()->id())->latest()->get()
            : collect();

        return view('item_video', compact('video', 'isLiked', 'isDisliked', 'violations', 'playlists'));
    }
}
