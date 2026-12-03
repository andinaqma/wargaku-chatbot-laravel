<?php

namespace App\View\Components\Application;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Delete extends Component
{
    public $modalId, $title, $application;

    /**
     * Create a new component instance.
     */
    public function __construct($modalId, $title, $rowId)
    {
        //
        $this->modalId = $modalId;
        $this->title = $title;

        $this->application = \App\Models\Application::find($rowId);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.application.delete');
    }
}
