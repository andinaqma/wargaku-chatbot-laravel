<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationCategory;
use App\Models\CategoryEvent;
use App\Models\Event;
use App\Models\T_bookmark;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            if (auth()->user()->hasAnyRole(['OPD', 'Asisten', 'sdo', 'Admin'])) {
                return redirect()->route('dashboard.index');
            }
        }
        $count_visitor = $this->visitorCount();
        $checkLoggedUser = auth()->user();
        $query = \App\Models\ApplicationCategory::with(['applications' => function ($query) use ($checkLoggedUser) {
            if (!$checkLoggedUser) {
                $query->where('visibility', 'public');
            }
        }]);

        $applicationCategories = $query->get();
        $banner = \App\Models\Banner::where('is_active', true)->whereNull('deleted_at')->get();
        $user = Auth::user();
        // dd($user->email_verified_at);
        if(isset($user) && $user->email_verified_at == null){
            return redirect()->route('verification.notice');
        }
        return view('pages.dashboard.index-public', compact('applicationCategories', 'count_visitor', 'banner'));
    }

    public function appList(Request $request)
    {

        $categories = str_replace(['.', '*'], '', $request['categories']);
        $search = strtolower($request['search'] ?? '');
        $checkLoggedUser = auth()->user();
        $isLoggedIn = auth()->check();

        $query = \App\Models\ApplicationCategory::with(['applications' => function ($query) use ($checkLoggedUser) {
            if ($checkLoggedUser) {
                $query->with(['t_bookmark' => function ($query) use ($checkLoggedUser) {
                    $query->where('id_user', $checkLoggedUser->id);
                }]);
            } else {
                $query->where('visibility', 'public');
            }
        }]);


        if ($categories) {
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$categories}%"]);
        }


        if ($search !== '') {
            $query->whereHas('applications', function ($query) use ($search) {
                $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"]);
            });
        }


        $applicationCategories = $query->get();
        $filteredCategories = $applicationCategories->map(function ($category) use ($search, $isLoggedIn) {
            $filteredApplications = $category['applications']->map(function ($application) use ($search, $isLoggedIn) {
                if (stripos($application['name'], $search) !== false) {
                    $application['auth_url'] = $application['iframe'] ? route('landing.one-page', $application['slug']) : $application['auth_url'];
                    $application['auth_url'] = '<a href="' . ($application['auth_url'] !== null ? $application['auth_url'] : '#') . '"' . ($application['iframe'] ? '' : ' target="_blank"') . '>';

                    if ($application['name'] == 'Cek Gamis') {
                        $application['auth_url'] = '<a id="cekGamis" data-bs-target="#modalGamis" data-bs-toggle="modal" href="javascript:void(0)">';
                    }

                    // Check if the application is bookmarked
                    if ($isLoggedIn) {
                        $application['is_bookmark'] = !empty($application['t_bookmark']) && isset($application['t_bookmark'][0]) && $application['t_bookmark'][0]['favorite'];
                    }else{
                        $application['is_bookmark'] = null;
                    }

                    return $application;
                }
            })->filter();



            if ($filteredApplications->isNotEmpty()) {
                return [
                    "is_logged_in" => $isLoggedIn,
                    "id" => $category['id'],
                    "name" => $category['name'],
                    "icon" => $category['icon'],
                    "bg_color" => $category['bg_color'],
                    "applications" => $filteredApplications->values()->toArray()
                ];
            }
        })->filter()->values();

        return response()->json($filteredCategories);
    }

    function one_page($slug)
    {
        $app = \App\Models\Application::where('slug', $slug)->get()->first();
        // dd($app);
        $isLoggedIn = auth()->check();
        // dd($app->auth_url != $app->home_url);
        if (!$isLoggedIn && ($app->auth_url != $app->home_url)) {
            # code...
            request()->session()->put('client', ['client_id' => $app->oauth_clients_id]);
            return redirect()->route('login');
        } else {
            if ($app->iframe) {
                # code...
                return view('pages.dashboard.one-page', compact('app'));
            } else {
                return redirect()->away($app->auth_url);
            }
        }
    }
    public function kebijakanPrivasi()
    {
        return view('pages.dashboard.kebijakan-privasi');
    }

    public function faq()
    {
        return view('pages.dashboard.faq');
    }

    private function visitorCount()
    {
        $today = \Carbon\Carbon::today();
        $uniqueVisitorsCount = \App\Models\Visitor::whereDate('created_at', $today)
            ->distinct('ip_address')
            ->count('ip_address');

        return $uniqueVisitorsCount;
    }


    public function event()
    {
        $logimport = DB::table('log_cron')
            ->where('name', 'event:cron')
            ->where('status', 'success')
            ->orderBy('created_at', 'desc')
            ->first();
        $kategori = \App\Models\CategoryEvent::all();
        $tahun = Event::select(DB::raw('DISTINCT EXTRACT(YEAR FROM start_date) AS tahun'))
            ->whereNotNull('start_date')
            ->orderBy('tahun', 'desc')
            ->get();
        return view('pages.dashboard.event', compact('kategori', 'tahun', 'logimport'));
    }

    public function loadEvents(Request $request)
    {
        $search = $request->input('search');
        $requestCategory = $request->input('kategori');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $urutan = $request->input('urutan');

        // Query semua kategori
        $categories = CategoryEvent::all()->keyBy('id_category_event');

        // Query events
        $eventsQuery = Event::query();
        // Filter berdasarkan tahun
        if (!empty($tahun)) {
            $eventsQuery->whereYear('start_date', '=', $tahun);
        } else {
            $eventsQuery->whereYear('start_date', '=', Carbon::now()->year);
        }

        // Filter berdasarkan bulan
        if (!empty($bulan)) {
            $eventsQuery->whereMonth('start_date', '=', $bulan);
        }

        // Filter berdasarkan kategori jika diberikan
        if (!empty($requestCategory)) {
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

        // Urutkan berdasarkan filter urutan yang dipilih
        if (!empty($urutan)) {
            switch ($urutan) {
                case 'terbaru':
                    $eventsQuery->orderBy('start_date', 'desc');
                    break;
                case 'terlama':
                    $eventsQuery->orderBy('start_date', 'asc');
                    break;
                case 'a-z':
                    $eventsQuery->orderBy('name_indonesia', 'asc');
                    break;
                case 'z-a':
                    $eventsQuery->orderBy('name_indonesia', 'desc');
                    break;
                default:
                    $eventsQuery->orderBy('start_date', 'asc');
                    break;
            }
        } else {
            $eventsQuery->orderBy('start_date', 'desc'); // Default order
        }

        // Select unique events to avoid duplication
        $eventsQuery->selectRaw(
            'DISTINCT organizer,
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

        // Get the results
        $events = $eventsQuery->get();
        // Jika tidak ada event yang ditemukan
        if ($events->isEmpty()) {
            return response()->json(['data' => []]);
        }

        // Format data event
        $data = $events->map(function ($event) use ($categories) {
            $eventCategoryIds = json_decode($event->id_kategori_event, true);
            $eventCategoryIds = is_array($eventCategoryIds) ? $eventCategoryIds : [];

            $eventCategories = collect($eventCategoryIds)
                ->map(function ($categoryId) use ($categories) {
                    return $categories->get($categoryId);
                })
                ->filter()
                ->values();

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

        // Generate HTML
        $event_html = '';
        foreach ($data as $value) {
            $event_url = route('landing.one-page-event', Crypt::encryptString($value['id'])) ?? 'javascript:void(0)';
            $start_date = $value['start_date'] ? \Carbon\Carbon::parse($value['start_date'])->format('d/m/Y') : '';
            $end_date = $value['end_date'] ? \Carbon\Carbon::parse($value['end_date'])->format('d/m/Y') : '';
            $date_display = $start_date;
            if ($end_date) {
                $date_display .= ' - ' . $end_date;
            }
            $event_html .= '<div class="col-12 col-md-6 col-lg-4 d-flex align-items-stretch">
                        <a class="event-member w-100" href="' . $event_url . '">
                            <div class="member-img">
                                <img src="' . $value['event_thumbnail'] . '" class="img-fluid object-fit" alt="">
                            </div>
                            <div class="member-info text-start bg-white h-100">
                                <span class="text-dark mb-3">
                                    <i class="fas fa-calendar-week me-2"></i>
                                    ' . $date_display . '
                                </span>
                                <h6 class="text-dark text-justify text-truncate-2">' . $value['name'] . '</h6>
                            </div>
                        </a>
                    </div>';
        }

        return response()->json($event_html);
    }

    public function loadEventsPage(Request $request)
    {
        $search = $request->input('search');
        $requestCategory = $request->input('kategori');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');
        $urutan = $request->input('urutan');
        $page = $request->input('page', 1);

        // Query semua kategori
        $categories = CategoryEvent::all()->keyBy('id_category_event');

        // Query events
        $eventsQuery = Event::query();
        // Filter berdasarkan tahun
        if (!empty($tahun)) {
            $eventsQuery->whereYear('start_date', '=', $tahun);
        } else {
            $eventsQuery->whereYear('start_date', '=', Carbon::now()->year);
        }

        // Filter berdasarkan bulan
        if (!empty($bulan)) {
            $eventsQuery->whereMonth('start_date', '=', $bulan);
        }

        // Filter berdasarkan kategori jika diberikan
        if (!empty($requestCategory)) {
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

        // Urutkan berdasarkan filter urutan yang dipilih
        if (!empty($urutan)) {
            switch ($urutan) {
                case 'terbaru':
                    $eventsQuery->orderBy('start_date', 'desc');
                    break;
                case 'terlama':
                    $eventsQuery->orderBy('start_date', 'asc');
                    break;
                case 'a-z':
                    $eventsQuery->orderBy('name_indonesia', 'asc');
                    break;
                case 'z-a':
                    $eventsQuery->orderBy('name_indonesia', 'desc');
                    break;
                default:
                    $eventsQuery->orderBy('start_date', 'asc');
                    break;
            }
        } else {
            $eventsQuery->orderBy('start_date', 'desc'); // Default order
        }

        // Select unique events to avoid duplication
        $eventsQuery->selectRaw(
            'DISTINCT organizer,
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

        // Paginate the results
        $events = $eventsQuery->paginate(9, ['*'], 'page', $page);

        // Jika tidak ada event yang ditemukan
        if ($events->isEmpty()) {
            return response()->json(['html' => '', 'pagination' => '']);
        }

        // Format data event
        $data = $events->map(function ($event) use ($categories) {
            $eventCategoryIds = json_decode($event->id_kategori_event, true);
            $eventCategoryIds = is_array($eventCategoryIds) ? $eventCategoryIds : [];

            $eventCategories = collect($eventCategoryIds)
                ->map(function ($categoryId) use ($categories) {
                    return $categories->get($categoryId);
                })
                ->filter()
                ->values();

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

        // Generate HTML
        $event_html = '';
        foreach ($data as $value) {
            $event_url = route('landing.one-page-event', Crypt::encryptString($value['id'])) ?? 'javascript:void(0)';
            $start_date = $value['start_date'] ? \Carbon\Carbon::parse($value['start_date'])->format('d/m/Y') : '';
            $end_date = $value['end_date'] ? \Carbon\Carbon::parse($value['end_date'])->format('d/m/Y') : '';
            $date_display = $start_date;
            if ($end_date) {
                $date_display .= ' - ' . $end_date;
            }
            $event_html .= '<div class="col-12 col-md-6 col-lg-4 d-flex align-items-stretch">
                    <a class="event-member w-100" href="' . $event_url . '">
                        <div class="member-img">
                            <img src="' . $value['event_thumbnail'] . '" class="img-fluid object-fit" alt="">
                        </div>
                        <div class="member-info text-start bg-white h-100">
                            <span class="text-dark mb-3">
                                <i class="fas fa-calendar-week me-2"></i>
                                ' . $date_display . '
                            </span>
                            <h6 class="text-dark text-justify text-truncate-2">' . $value['name'] . '</h6>
                        </div>
                    </a>
                </div>';
        }

        // Generate pagination links
        $pagination = $events->links('pagination::bootstrap-5')->render();

        return response()->json(['html' => $event_html, 'pagination' => $pagination]);
    }

    public function one_page_event($id)
    {
        $id = Crypt::decryptString($id);
        $event = \App\Models\Event::find($id);

        if (!$event) {
            abort(404, 'Event not found');
        }

        $app = (object)[
            'auth_url' => $event->link_detail_event,
        ];

        return view('pages.dashboard.one-page', compact('app'));
    }



    public function detailEvent($id)
    {
        $id = Crypt::decryptString($id);
        $event = \App\Models\Event::find($id);
        return view('pages.dashboard.detail-event', compact('event'));
    }

    public function bookmark(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user_id = auth()->user()->id;
        $categories = str_replace(['.', '*'], '', $request['categories']);
        $search = strtolower($request['search'] ?? '');
        $isLoggedIn = auth()->check();

        // Ambil data aplikasi yang memiliki bookmark
        $applications = Application::whereHas('t_bookmark', function ($query) use ($user_id) {
            $query->where(['id_user' => $user_id, 'favorite' => true]);
        })
            ->with(['t_bookmark' => function ($query) use ($user_id) {
                $query->where(['id_user' => $user_id, 'favorite' => true]);
            }, 'applicationCategory'])
            ->where(function ($query) use ($search) {
                if ($search !== '') {
                    $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"]);
                }
            })
            ->orderBy('name', 'asc')
            ->get();

        // Filter aplikasi berdasarkan kategori
        $filteredApplications = $applications->filter(function ($application) use ($categories) {
            if ($application->applicationCategory && $categories) {
                return stripos($application->applicationCategory->name, $categories) !== false;
            }
            return true;
        });

        // Map data untuk tampilan
        $bookmarks = $filteredApplications->map(function ($application) use ($isLoggedIn) {
            $application->auth_url = $application->iframe ? route('landing.one-page', $application->slug) : $application->auth_url;
            $application->auth_url = '<a href="' . ($application->auth_url !== null ? $application->auth_url : '#') . '"' . ($application->iframe ? '' : ' target="_blank"') . '>';

            if ($application->name == 'Cek Gamis') {
                $application->auth_url = '<a id="cekGamis" data-bs-target="#modalGamis" data-bs-toggle="modal" href="javascript:void(0)">';
            }

            // Check if the application is bookmarked
            $application->is_bookmark = true;

            return [
                "is_logged_in" => $isLoggedIn,
                "id" => $application->applicationCategory->id,
                "name" => $application->applicationCategory->name,
                "icon" => $application->applicationCategory->icon,
                "bg_color" => $application->applicationCategory->bg_color,
                "application" => [$application]
            ];
        })->filter()->values();

        return view('pages.dashboard.bookmark', compact('bookmarks'));
    }

    public function setBookmark(Request $request)
    {
        $application_id = $request->application_id;
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Silahkan login terlebih dahulu.']);
        }
        $user_id = auth()->user()->id;

        // Find the current maximum order value for the user
        $maxOrder = T_bookmark::where('id_user', $user_id)->max('order');

        // Check if the bookmark already exists
        $bookmark = T_bookmark::where('id_user', $user_id)
            ->where('id_applications', $application_id)
            ->first();

        if ($bookmark) {
            // If favorite is true, update it to false
            $bookmark->favorite = !$bookmark->favorite;
            $bookmark->updated_at = now();
            $bookmark->save();
        } else {
            // Create a new bookmark
            $data = [
                'id_user' => $user_id,
                'id_applications' => $application_id,
                'favorite' => 1,
                'order' => $maxOrder + 1, // Increment the order value
                'created_at' => now(),
                'updated_at' => now(),
            ];
            T_bookmark::create($data);
        }

        return response()->json(['success' => true]);
    }

public function unsetBookmark(Request $request)
{
    if (!auth()->check()) {
        return response()->json(['success' => false, 'message' => 'Silahkan login terlebih dahulu.']);
    }

    $application_id = $request->application_id;
    $user_id = auth()->user()->id;

    $bookmark = T_bookmark::where('id_user', $user_id)
        ->where('id_applications', $application_id)
        ->first();

    if ($bookmark) {
        $bookmark->favorite = false;
        $bookmark->updated_at = now();
        $bookmark->save();
    }

    return response()->json(['success' => true]);
}

    public function informasi()
    {
        $tahun = Event::select(DB::raw('DISTINCT EXTRACT(YEAR FROM start_date) AS tahun'))
            ->whereNotNull('start_date')
            ->orderBy('tahun', 'desc')
            ->get();

        // $response = Http::withBasicAuth('wargaku', 'Yta62@p(K1')
        //     ->get('https://api.surabaya.go.id/integrasi/api/sayang-warga/jumlah-stunting');
        // $data = $response->json();
        // dd($data);
        return view('pages.dashboard.informasi', compact('tahun'));
    }

    public function dataStunting()
    {
        $response = Http::withBasicAuth('wargaku', 'Yta62@p(K1')
            ->get('https://api.surabaya.go.id/integrasi/api/sayang-warga/jumlah-stunting');

        $data = $response->json();

        $response_ps = Http::withBasicAuth('wargaku', 'Yta62@p(K1')
        ->get('https://api.surabaya.go.id/integrasi/api/sayang-warga/jumlah-pus');
        $ps = $response_ps->json();

        $data['pasangan_subur'] = $ps;

        $response_stunting = Http::withBasicAuth('wargaku', 'Yta62@p(K1')
        ->get('https://api.surabaya.go.id/integrasi/api/sayang-warga/jumlah-pra-stunting');
        $stunting = $response_stunting->json();

        $data['pra_stunting'] = $stunting;

        return response()->json($data);

    }

    public function peta()
    {
        return view('pages.dashboard.peta');
    }

    public function peta_coba()
    {
        return view('pages.dashboard.peta_coba');
    }

    public function cfd()
    {
        return redirect()->away('https://spb.surabaya.go.id/cfd');
    }


}
