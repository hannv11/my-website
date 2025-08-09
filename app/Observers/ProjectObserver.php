<?php

namespace App\Observers;

use App\Models\Project;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ProjectObserver
{
    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => Project::class,
            'model_id' => $project->id,
            'description' => 'Thêm dự án <b>' . $project->name . '</b>',
        ]);
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => Project::class,
            'model_id' => $project->id,
            'description' => 'Cập nhật dự án <b>' . $project->name . '</b>',
        ]);
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => Project::class,
            'model_id' => $project->id,
            'description' => 'Xóa dự án <b>' . $project->name . '</b>',
        ]);
    }

    /**
     * Handle the Project "restored" event.
     */
    public function restored(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "force deleted" event.
     */
    public function forceDeleted(Project $project): void
    {
        //
    }
}
