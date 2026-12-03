<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseMobileHelper;
use App\Http\Controllers\Controller;
use App\Models\CategoryEvent;
use App\Models\Event;
use App\Models\PopUpEvent;
use Carbon\Carbon;
use Illuminate\Http\Request;

use function PHPSTORM_META\map;

class EventController extends Controller
{
    public function getEventSurabaya(Request $request)
    {
        $requestCategory = $request->input('category');
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10); // Jumlah item per halaman (default 10)
        $year = $request->input('year');

        try {
            // Query semua kategori
            $categories = CategoryEvent::all()->keyBy('id_category_event');

            // Query events
            $eventsQuery = Event::query();
            if ($year) {
                $eventsQuery->whereYear('start_date', '=', $year);
            }
            if (!empty($requestCategory)) {
                // $eventsQuery->whereRaw('CAST(id_kategori_event AS VARCHAR) LIKE ?', ['%' . $requestCategory . '%']);
                $eventsQuery->whereRaw('id_kategori_event::jsonb @> ?', [json_encode([(int)$requestCategory])]);
            }

            // Filter berdasarkan pencarian (search) jika diberikan
            if (!empty($search)) {
                $search = strtolower($search);
                $eventsQuery->where(function ($query) use ($search) {
                    $query->whereRaw('LOWER(name_indonesia) LIKE ?', ['%' . $search . '%'])
                        ->orWhereRaw('LOWER(description_indonesia) LIKE ?', ['%' . $search . '%']);
                });
            }
            // Proses Distinct untuk menghindari duplikasi data
            $eventsQuery->selectRaw(
                'DISTINCT  organizer,
                address,
                latitude,
                longitude,
                start_date,
                end_date,
                name_indonesia,
                name_inggris,
                description_indonesia,
                description_inggris,
                event_thumbnail,
                link_detail_event,
                created_at,
                updated_at,
                color,
                opd,
                id_event,
                id,
                CAST(id_kategori_event AS TEXT)'
            );

            // dd($eventsQuery->tosql());
            // Urutkan berdasarkan tanggal terbaru dan terapkan paginasi
            $events = $eventsQuery->orderBy('start_date', 'asc')->paginate($perPage);
            // Jika tidak ada event yang ditemukan
            if ($events->isEmpty()) {
                return ResponseMobileHelper::sanitize(false, 'Tidak ada event yang ditemukan.', [], 404);
            }
            // Format data event
            $data = $events->map(function ($event) use ($categories) {
                // Decode id_kategori_event menjadi array
                $eventCategoryIds = json_decode($event->id_kategori_event, true);
                $eventCategoryIds = is_array($eventCategoryIds) ? $eventCategoryIds : [];

                // Ambil kategori yang relevan
                $eventCategories = collect($eventCategoryIds)
                    ->map(function ($categoryId) use ($categories) {
                        return $categories->get($categoryId);
                    })
                    ->filter() // Hilangkan kategori null jika id tidak ditemukan
                    ->values(); // Reset indeks array

                return [
                    'id' => $event->id,
                    'name' => $event->name_indonesia,
                    'description' => $event->description_indonesia,
                    'organizer' => $event->organizer,
                    'address' => $event->address,
                    'latitude' => $event->latitude,
                    'longitude' => $event->longitude,
                    'start_date' => $event->start_date,
                    'end_date' => $event->end_date,
                    'event_thumbnail' => $event->event_thumbnail,
                    'link_detail_event' => $event->link_detail_event,
                    'color' => $event->color,
                    'categories' => $eventCategories,
                ];
            });

            // Return sukses dengan data event yang dipaginasi
            return ResponseMobileHelper::sanitize(
                true,
                'Data berhasil diambil.',
                $data->toArray(),
                200
            );
        } catch (\Exception $e) {
            // Tangani semua error
            return ResponseMobileHelper::sanitize(false, 'Gagal mengambil data: ' . $e->getMessage(), [], 500);
        }
    }





    public function kalenderAgenda(Request $request)
    {
        try {
            // Ambil input tahun dari request, jika tidak ada gunakan tahun sekarang
            $year = $request->input('year', now()->year);
            // Filter events berdasarkan tahun
            $events = Event::whereYear('start_date', $year)->get();

            if ($events->isEmpty()) {
                return ResponseMobileHelper::sanitize(false, 'Tidak ada data event.', [], 404);
            }

            // Ambil hanya field yang diperlukan
            $filteredEvents = $events->map(function ($event) {
                return [
                    'startTime' => Carbon::parse($event->start_date)->format('Y-m-d'),
                    'endTime' => Carbon::parse($event->end_date)->format('Y-m-d'),
                    'subject' => $event->name_indonesia,
                    'color' => $event->color,
                ];
            });

            return ResponseMobileHelper::sanitize(true, 'Data berhasil diambil.', $filteredEvents->toArray(), 200);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, 'Terjadi kesalahan saat mengambil data.', [], 500);
        }
    }


    public function categoryEvent()
    {
        try {
            $categories = CategoryEvent::all();
            return ResponseMobileHelper::sanitize(true, 'Data berhasil diambil.', $categories->toArray(), 200);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, 'Terjadi kesalahan saat mengambil data.', [], 500);
        }
    }
    public function popUpEvent()
    {
        $currentDateTime = now(); // Mendapatkan waktu saat ini

        $data = PopUpEvent::where('is_active', true)
            ->where('start_event', '<=', $currentDateTime) // Event yang sudah dimulai
            ->where('end_event', '>=', $currentDateTime)   // Event yang belum selesai
            ->first();

        if ($data) {
            return ResponseMobileHelper::sanitize(true, 'Data berhasil diambil.', $data, 200);
        } else {
            return ResponseMobileHelper::sanitize(false, 'Data tidak ditemukan.', null, 404);
        }
    }
}
