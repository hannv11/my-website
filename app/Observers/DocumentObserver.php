<?php

namespace App\Observers;

use App\Models\Document;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class DocumentObserver
{
    /**
     * Handle the Document "created" event.
     */
    public function created(Document $document): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => Document::class,
            'model_id' => $document->id,
            'description' => 'Thêm tài liệu <b>' . $document->title . '</b>',
        ]);
    }

    /**
     * Handle the Document "updated" event.
     */
    public function updated(Document $document): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => Document::class,
            'model_id' => $document->id,
            'description' => 'Cập nhật tài liệu <b>' . $document->title . '</b>',
        ]);
    }

    /**
     * Handle the Document "deleted" event.
     */
    public function deleted(Document $document): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => Document::class,
            'model_id' => $document->id,
            'description' => 'Xóa tài liệu <b>' . $document->title . '</b>',
        ]);
    }

    /**
     * Handle the Document "restored" event.
     */
    public function restored(Document $document): void
    {
        //
    }

    /**
     * Handle the Document "force deleted" event.
     */
    public function forceDeleted(Document $document): void
    {
        //
    }
}
