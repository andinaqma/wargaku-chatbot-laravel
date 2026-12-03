<?php

namespace App\View\Components\Application;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;

class Tambah extends Component
{
    public $modalId, $applicationCategories, $oauthClients;

    /**
     * Create a new component instance.
     */
    public function __construct($modalId)
    {
        $this->modalId = $modalId;
        $this->applicationCategories = \App\Models\ApplicationCategory::select('id', 'name')->get();
        $this->oauthClients = DB::table('oauth_clients')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.application.tambah');
    }
}
