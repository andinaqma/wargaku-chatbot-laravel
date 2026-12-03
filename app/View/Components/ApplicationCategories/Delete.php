<?php

namespace App\View\Components\ApplicationCategories;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Delete extends Component
{
    public $modalId, $title, $kategori_aplikasi;

    /**
     * Create a new component instance.
     */
    public function __construct($modalId, $title, $rowId)
    {
        $this->modalId = $modalId;
        $this->title = $title;

        $this->kategori_aplikasi = \App\Models\ApplicationCategory::find($rowId);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.application-categories.delete');
    }
}
