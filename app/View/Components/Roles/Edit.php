<?php

namespace App\View\Components\Roles;

use App\Models\CustomPermission;
use App\Models\CustomRole;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Edit extends Component
{
    public $modalId, $title, $role, $permissions;

    /**
     * Create a new component instance.
     */
    public function __construct($modalId, $title, $rowId)
    {
        $this->modalId = $modalId;
        $this->title = $title;
        $this->role = CustomRole::find($rowId);
        $this->permissions = CustomPermission::all();
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.roles.edit');
    }
}
