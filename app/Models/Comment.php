<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;
    protected $fillable = [
        "video_id",
        "user_id",
        "comment_description",
        "comment_id",
        "edited",
    ];
}
