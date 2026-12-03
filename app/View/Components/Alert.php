<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
    public $type, $messages, $bgColor, $title;

    /**
     * Create a new component instance.
     */
    public function __construct($type, $messages, $bgColor, $title)
    {
        $this->type = $type;
        $this->messages = $messages;
        $this->bgColor = $bgColor;
        $this->title = $title;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}
