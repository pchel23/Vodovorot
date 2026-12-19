<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    use HasFactory;
    protected $fillable = [
        "user_id",
        "status_id",
        "video_name",
        "video_description",
        "video",
        "cover",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(VideoLike::class);
    }

    public function dislikes()
    {
        return $this->hasMany(VideoDislike::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'video_id');
    }

    protected static function booted(): void
    {
        static::deleting(function (Video $video) {
            if ($video->cover) {
                Storage::disk('public')->delete($video->cover);
            }
            if ($video->video) {
                Storage::disk('public')->delete($video->video);
            }
        });
    }
}
