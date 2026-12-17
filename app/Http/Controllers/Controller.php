<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index(){
        return view('index');
    }

    public function profile(){
        $videos = Video::join('statuses', 'videos.status_id', '=', 'statuses.id')
            ->where('videos.user_id', Auth::id())
            ->select('videos.*', 'statuses.status_name as status_name')
            ->latest('videos.created_at')
            ->get();
        return view('user.profile',  compact('videos'));
    }
}
