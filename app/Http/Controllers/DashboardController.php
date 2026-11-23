<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\ActivityLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $isAdmin = auth()->user()->role === 'admin';

        // Card Statistik
        $totalTenant = Tenant::count();

        $sudahPKS = Tenant::where('pks_status', 'Sudah')->count();

        $belumPKS = Tenant::where('pks_status', 'Belum')->count();

        $akanBerakhir = Tenant::whereNotNull('contract_end')
            ->whereBetween('contract_end', [
                $today,
                $today->copy()->addDays(30)
            ])->count();

        /* ======================================================
        | LOCATION ANALYTICS
        ====================================================== */

        $totalLocation = Tenant::whereNotNull('room_name')
            ->where('room_name', '!=', '')
            ->count();

        $locationPercentage = $totalTenant > 0
            ? round(($totalLocation / $totalTenant) * 100, 1)
            : 0;


        /* ======================================================
        | BAR CHART LOCATION
        ====================================================== */

        $locationChart = collect([

            'Kalimantan',
            'Jawa',
            'Bali',
            'Sulawesi',
            'Papua',
            'Maluku',
            'Nusantara'

        ])->mapWithKeys(function($location){

            return [

                $location => Tenant::where('room_name',$location)->count()

            ];

        });


        /* ======================================================
        | TOP 10 TENANT
        ====================================================== */

        $topTenants = Tenant::whereNotNull('nilai_abonemen')
            ->orderByDesc('nilai_abonemen')
            ->take(10)
            ->get();


        /* ======================================================
        | DETAIL LOCATION
        ====================================================== */

        $locationDetail = Tenant::select(

            'id',
            'tenant_name',
            'room_name',
            'rack_number',
            'nilai_abonemen'

        )
            ->whereNotNull('room_name')
            ->orderBy('tenant_name')
            ->get()
            ->groupBy('room_name');

        // Reminder Kontrak
        $reminder = Tenant::whereNotNull('contract_end')
            ->orderBy('contract_end')
            ->take(5)
            ->get();

        // Data Tenant Terbaru
        // UPDATED — admin tetap 5 data per halaman, role user 10 data per halaman
        $latestTenant = Tenant::orderBy('tenant_name')
            ->paginate($isAdmin ? 5 : 10);

        /* ======================================================
        | UPDATED — ACTIVITY LOG (menggantikan $recentActivity lama
        | yang cuma menampilkan tenant terbaru; sekarang mencatat
        | SEMUA jenis aktivitas: tambah/edit/hapus/restore tenant,
        | dan login pengguna)
        ====================================================== */

        $activities = ActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        /* ======================================================
        | UPDATED — TENANT LOCATION MAP
        | Hanya tenant yang sudah punya koordinat hasil Auto Geocoding
        | (latitude & longitude tidak null) yang dikirim ke peta.
        ====================================================== */

        $tenantMapMarkers = Tenant::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select(
                'id',
                'tenant_name',
                'institution',
                'pks_status',
                'alamat',
                'latitude',
                'longitude'
            )
            ->get();

        return view('dashboard.index', compact(

            'totalTenant',
            'sudahPKS',
            'belumPKS',
            'akanBerakhir',

            'totalLocation',
            'locationPercentage',
            'locationChart',
            'locationDetail',

            'topTenants',

            'reminder',
            'latestTenant',

            'activities',
            'tenantMapMarkers'

        ));
    }
}