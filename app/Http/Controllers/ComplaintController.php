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

    public function deleteVideo(Video $video)
    {
        $video->update(['status_id' => 4]);

        return back();
    }

    public function blockVideo(Video $video)
    {
        $video->update(['status_id' => 2]);

        return back();
    }

    public function ignoreComplaints(Video $video)
    {
        $video->complaints()->delete();

        return back();
    }

    public function consideration()
    {
        $videos = Video::where('status_id', 3)
            ->with('complaints.violation')
            ->orderByDesc('updated_at')
            ->get();

        return view('admin.for_consideration', compact('videos'));
    }

    public function approveVideo(Video $video)
    {
        $video->update(['status_id' => 1]);
        $video->complaints()->delete();

        return back();
    }
}
