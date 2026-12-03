<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index()
    {
        $today = Visitor::whereDate('visited_at', Carbon::today())->distinct('ip_address')->count();
        $thisWeek = Visitor::whereBetween('visited_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->distinct('ip_address')->count();
        $thisMonth = Visitor::whereMonth('visited_at', Carbon::now()->month)->distinct('ip_address')->count();
        $totalVisitors = Visitor::distinct('ip_address')->count();

        return view('pages.dashboard.admin.visitors', compact('today', 'thisWeek', 'thisMonth', 'totalVisitors'));
    }
}
