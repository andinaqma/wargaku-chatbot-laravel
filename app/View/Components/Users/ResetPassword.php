<?php

namespace App\View\Components\Users;

use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ResetPassword extends Component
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
        $this->user = User::find($rowId);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.users.reset-password');
    }
}
