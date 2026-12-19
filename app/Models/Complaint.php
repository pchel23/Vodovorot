<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;
    protected $fillable = [
        "video_id",
        "user_id",
        "violation_id",
    ];

    public function violation()
    {
        return $this->belongsTo(Violation::class, 'violation_id');
    }
}
