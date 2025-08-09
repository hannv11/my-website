<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Activity;

class LatestChanges extends Component
{
    /**
     * Create a new component instance.
     */
    public $activities;

    public function __construct()
    {
        $this->activities = Activity::getLatestChanges(10);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.latest-changes');
    }
}
