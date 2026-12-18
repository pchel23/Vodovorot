<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Video $video)
    {
        $validated = $request->validate([
            'comment_description' =>[
                'required',
                'string',
                'max:500',
            ],
            'comment_id' => [
                'nullable',
                'exists:comments,id'
            ],
        ]);

        $comment = $video->comments()->create([
            'user_id' => auth()->id(),
            'video_id' => $video->id,
            'comment_description' => $validated['comment_description'],
            'comment_id' => $validated['comment_id']??null,
        ]);

        return response()->json([
            'id' => $comment->id,
            'comment_id' => $comment->comment_id,
            'comment_description' => $comment->comment_description,
            'created_at' => $comment->created_at->format('d.m.Y'),
            'user_name' => auth()->user()->name,
            'user_avatar' => asset('storage/' . auth()->user()->avatar),
        ]);
    }
}
