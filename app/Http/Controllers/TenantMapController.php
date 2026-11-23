<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantMapController extends Controller
{
    /**
     * Halaman full-screen "Peta Lokasi Tenant".
     * Menampilkan semua tenant yang sudah punya latitude/longitude
     * (hasil auto-geocoding lewat komponen address-picker).
     */
    public function index(Request $request)
    {
        $tenants = Tenant::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select([
                'id',
                'tenant_name',
                'institution',
                'pic_name',
                'pic_phone',
                'alamat',
                'latitude',
                'longitude',
                'pks_status',
                'room_name',
                'rack_number',
                'service_type',
                'contract_end',
            ])
            ->orderBy('tenant_name')
            ->get();

        return view('tenant.map', [
            'tenants'       => $tenants,
            'totalTenant'   => Tenant::count(),
            'totalMapped'   => $tenants->count(),
            'totalSudahPKS' => $tenants->where('pks_status', 'Sudah')->count(),
            'totalBelumPKS' => $tenants->where('pks_status', '!=', 'Sudah')->count(),
        ]);
    }
}