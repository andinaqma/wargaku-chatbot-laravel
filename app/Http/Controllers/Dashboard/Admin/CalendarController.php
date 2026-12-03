<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        return view('pages.dashboard.admin.calendar');
    }

    public function fetchEvent()
    {
        $events = Event::all();
        $data = [];
        foreach ($events as $item) {
            $start_date = Carbon::parse($item->start_date)->format('Y-m-d');
            $end_date = $item->end_date ? Carbon::parse($item->end_date)->format('Y-m-d') : $start_date;
            $data[] = [
                'id' => $item->id,
                'title' => $item->name_indonesia,
                'description' => $item->description_indonesia,
                'start' => $start_date,
                'end' => $end_date,
                'color' => $item->color,
                'link_detail' => $item->link_detail_event,
                'thumbnail' => $item->event_thumbnail
            ];
        }
        return response()->json($data);
    }
}
