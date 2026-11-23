<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'all');   // all | week | month
        $type   = $request->get('type', '');
        $search = trim($request->get('search', ''));

        $query = ActivityLog::with('user')->latest();

        if ($period === 'week') {
            $query->where('created_at', '>=', now()->startOfWeek());
        } elseif ($period === 'month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        }

        if ($type !== '') {
            $query->where('type', $type);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('tenant_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $activities = $query->paginate(15)->withQueryString();

        $stats = [
            'total_today' => ActivityLog::whereDate('created_at', today())->count(),
            'total_week'  => ActivityLog::where('created_at', '>=', now()->startOfWeek())->count(),
            'total_month' => ActivityLog::where('created_at', '>=', now()->startOfMonth())->count(),
            'total_all'   => ActivityLog::count(),
        ];

        return view('activity-log.index', compact('activities', 'stats', 'period', 'type', 'search'));
    }
}