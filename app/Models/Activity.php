<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'user_id', 'action', 'model_type', 'model_id', 'description'
    ];

    // Helper: Thời gian tương đối
    public function getTimeAgoAttribute()
    {
        return \Carbon\Carbon::parse($this->created_at)->diffForHumans();
    }

    // Helper: Lấy các thay đổi mới nhất
    public static function getLatestChanges($limit = 10)
    {
        return self::latest()->limit($limit)->get();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
