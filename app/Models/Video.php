<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;
    protected $fillable = [
        "user_id",
        "status_id",
        "hashtag_id",
        "video_name",
        "video_description",
        "like",
        "dislike",
    ];
}
