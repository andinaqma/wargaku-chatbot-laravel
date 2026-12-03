<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Event;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;

class CalendarEvent extends Component
{
    public $currentDate;
    public $events = [];

    public function mount()
    {
        $this->currentDate = Carbon::now();
        $this->loadEvents();
    }

    public function loadEvents()
    {
        // Mengambil event untuk bulan yang ditampilkan dan event yang overlap dengan bulan ini
        $monthStart = Carbon::create($this->currentDate->year, $this->currentDate->month, 1)->startOfDay();
        $monthEnd = $monthStart->copy()->endOfMonth();

        $this->events = Event::where(function($query) use ($monthStart, $monthEnd) {
            $query->whereBetween('start_date', [$monthStart, $monthEnd])
                  ->orWhereBetween('end_date', [$monthStart, $monthEnd]);
        })->get()
        ->map(function($event) {
            return [
                'id' => $event->id,
                'name' => $event->name,
                'start_date' => Carbon::parse($event->start_date),
                'end_date' => Carbon::parse($event->end_date),
            ];
        });
    }
    public function getMultiDayEvents()
    {
        $monthStart = Carbon::create($this->currentDate->year, $this->currentDate->month, 1);
        $firstDayOfMonth = $this->getFirstDayOfMonth();
        $processedEvents = [];

        foreach ($this->events as $event) {
            // Menghitung posisi kolom awal (1-7) dan durasi dalam hari
            $startDate = $event['start_date']->max($monthStart);
            $endDate = $event['end_date']->min($monthStart->copy()->endOfMonth());

            $startColumn = ($startDate->day + $firstDayOfMonth - 1) % 7 + 1;
            $duration = $startDate->diffInDays($endDate) + 1;

            // Memastikan event tidak melebihi batas minggu
            $remainingDaysInWeek = 8 - $startColumn;
            if ($duration > $remainingDaysInWeek) {
                // Membagi event menjadi beberapa bagian per minggu
                $period = CarbonPeriod::create($startDate, $endDate);
                $weekStart = $startDate;

                foreach ($period as $date) {
                    if ($date->dayOfWeek === 0 || $date->eq($startDate)) {
                        $weekDuration = min(
                            7 - $date->dayOfWeek,
                            $date->diffInDays($endDate) + 1
                        );

                        $processedEvents[] = [
                            'id' => $event['id'],
                            'name' => $event['name'],
                            'start_date' => $date,
                            'end_date' => $endDate,
                            'startColumn' => $date->dayOfWeek + 1,
                            'duration' => $weekDuration,
                            'topOffset' => $this->calculateTopOffset($date),
                            'zIndex' => 10
                        ];
                    }
                }
            } else {
                $processedEvents[] = [
                    'id' => $event['id'],
                    'name' => $event['name'],
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'startColumn' => $startColumn,
                    'duration' => $duration,
                    'topOffset' => $this->calculateTopOffset($startDate),
                    'zIndex' => 10
                ];
            }
        }

        // Sort events and handle overlapping
        usort($processedEvents, function($a, $b) {
            return $a['duration'] <=> $b['duration'];
        });
        // dd($processedEvents);
        return $processedEvents;
    }

    private function calculateTopOffset($date)
    {
        // Menghitung minggu ke berapa dalam bulan (0-based)
        $weekNumber = floor(($date->day + $this->getFirstDayOfMonth() - 1) / 7);
        // Setiap minggu tingginya 128px (h-32 = 8rem = 128px)
        return ($weekNumber * 128) + 50; // 50px adalah offset untuk header hari
    }

    public function previousMonth()
    {
        $this->currentDate->subMonth();
        $this->loadEvents();
    }

    public function nextMonth()
    {
        $this->currentDate->addMonth();
        $this->loadEvents();
    }

    private function getDaysInMonth()
    {
        return $this->currentDate->daysInMonth;
    }

    private function getFirstDayOfMonth()
    {
        return Carbon::create($this->currentDate->year, $this->currentDate->month, 1)->dayOfWeek;
    }

    private function getEventsForDay($day)
    {
        return collect($this->events)->filter(function($event) use ($day) {
            return $event['start_date']->day === $day;
        });
    }

    public function render()
    {
        $daysInMonth = $this->getDaysInMonth();
        $firstDayOfMonth = $this->getFirstDayOfMonth();

        return view('livewire.calendar-event', [
            'daysInMonth' => $daysInMonth,
            'firstDayOfMonth' => $firstDayOfMonth,
        ]);
    }
    // public function render()
    // {
    //     return view('livewire.calendar-event');
    // }
}
