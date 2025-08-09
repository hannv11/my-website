<?php

namespace App\Observers;

use App\Models\Blog;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class BlogObserver
{
    /**
     * Handle the Blog "created" event.
     */
    public function created(Blog $blog): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => Blog::class,
            'model_id' => $blog->id,
            'description' => 'Đăng bài viết <b>' . $blog->title . '</b>',
        ]);
    }

    /**
     * Handle the Blog "updated" event.
     */
    public function updated(Blog $blog): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => Blog::class,
            'model_id' => $blog->id,
            'description' => 'Cập nhật bài viết <b>' . $blog->title . '</b>',
        ]);
    }

    /**
     * Handle the Blog "deleted" event.
     */
    public function deleted(Blog $blog): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => Blog::class,
            'model_id' => $blog->id,
            'description' => 'Xóa bài viết <b>' . $blog->title . '</b>',
        ]);
    }

    /**
     * Handle the Blog "restored" event.
     */
    public function restored(Blog $blog): void
    {
        //
    }

    /**
     * Handle the Blog "force deleted" event.
     */
    public function forceDeleted(Blog $blog): void
    {
        //
    }
}
