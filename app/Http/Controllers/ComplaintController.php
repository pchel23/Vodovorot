<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Video;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function report(Request $request, Video $video)
    {
        $validated = $request->validate([
            'violation_id' => [
                'required',
                'exists:violations,id'
            ],
        ]);

        Complaint::create([
            'user_id' => auth()->id(),
            'video_id' => $video->id,
            'violation_id' => $validated['violation_id'],
        ]);

        return response()->json([
            'message' => 'Жалоба успешно отправлена'
        ]);
    }
}
