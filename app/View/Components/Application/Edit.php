<?php

namespace App\View\Components\Application;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;

class Edit extends Component
{
    public $modalId, $title, $application, $applicationCategories, $oauthClients;
    /**
     * Create a new component instance.
     */
    public function __construct($modalId, $title, $rowId)
    {
        $this->modalId = $modalId;
        $this->title = $title;

        $this->application = \App\Models\Application::find($rowId);
        $this->applicationCategories = \App\Models\ApplicationCategory::select('id', 'name')->get();
        $this->oauthClients = DB::table('oauth_clients')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.application.edit');
    }
}
