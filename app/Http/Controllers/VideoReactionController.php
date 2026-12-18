<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoDislike;
use App\Models\VideoLike;
use Illuminate\Http\Request;

class VideoReactionController extends Controller
{
    public function toggle(Request $request, Video $video)
    {
        $request->validate([
            'type' => [
                'required',
                'in:like,dislike'
            ],
        ]);

        $userId = auth()->id();
        $type = $request->type;

        if ($type === 'like') {
            VideoDislike::where('video_id', $video->id)->where('user_id', $userId)->delete();

            $existing = VideoLike::where('video_id', $video->id)->where('user_id', $userId)->first();
            if ($existing) {
                $existing->delete();
                $userReaction = null;
            } else {
                VideoLike::create([
                    'user_id' => $userId,
                    'video_id' => $video->id,
                    'reactions' => 1,
                ]);
                $userReaction = 'like';
            }
        } else {
            VideoLike::where('video_id', $video->id)->where('user_id', $userId)->delete();

            $existing = VideoDislike::where('video_id', $video->id)->where('user_id', $userId)->first();
            if ($existing) {
                $existing->delete();
                $userReaction = null;
            } else {
                VideoDislike::create([
                    'user_id' => $userId,
                    'video_id' => $video->id,
                    'reactions' => 1,
                ]);
                $userReaction = 'dislike';
            }
        }

        return response()->json([
            'likes_count' => $video->likes()->count(),
            'dislikes_count' => $video->dislikes()->count(),
            'user_reaction' => $userReaction,
        ]);
    }
}
