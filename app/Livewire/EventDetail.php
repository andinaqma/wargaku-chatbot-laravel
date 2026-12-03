<?php

namespace App\Livewire;

use Livewire\Component;

class EventDetail extends Component
{
    public $eventTitle;
    public $eventStart;

    protected $listeners = ['showEventDetail'];

    public function showEventDetail($event)
    {
        $this->eventTitle = $event['title'];
        $this->eventStart = $event['start'];
    }
    public function render()
    {
        return view('livewire.event-detail');
    }
}
