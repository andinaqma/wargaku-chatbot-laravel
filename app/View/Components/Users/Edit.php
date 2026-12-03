<?php

namespace App\View\Components\Users;

use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Edit extends Component
{
    public $modalId, $title, $user;

    /**
     * Create a new component instance.
     */
    public function __construct($modalId, $title, $rowId)
    {
        //
        $this->modalId = $modalId;
        $this->title = $title;
        // $this->user = \App\Models\User::find($rowId);
        $this->user = User::leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.name as Roles', 'roles.id as role_id')
            ->whereNull('users.deleted_at')
            ->where('users.id', $rowId)
            ->first();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.users.edit');
    }
}
