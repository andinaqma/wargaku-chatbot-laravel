<?php

namespace App\View\Components\Roles;

use App\Models\CustomPermission;
use App\Models\CustomRole;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Permission extends Component
{
    public $permissions, $modalId, $role;
    /**
     * Create a new component instance.
     */
    public function __construct($modalId, $rowId)
    {
        $this->modalId = $modalId;
        $this->permissions = CustomPermission::all();
        $this->role = CustomRole::find($rowId);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.roles.permission');
    }
}
