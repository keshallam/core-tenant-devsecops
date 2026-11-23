<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    /**
     * Halaman "Reminder Kontrak" — daftar SELURUH tenant yang punya
     * contract_end, dikelompokkan berdasarkan sisa hari:
     *   expired => sudah lewat tanggal berakhir
     *   urgent  => 0-30 hari lagi
     *   warning => 31-90 hari lagi
     *   safe    => lebih dari 90 hari lagi
     * Mendukung pencarian (tenant/PIC/instansi) dan filter status
     * lewat query string (?search=...&status=...).
     */
    public function index(Request $request)
    {
        $today = now()->startOfDay();

        $query = Tenant::whereNotNull('contract_end');

        if ($request->filled('search')) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->where('tenant_name', 'like', "%{$keyword}%")
                  ->orWhere('pic_name', 'like', "%{$keyword}%")
                  ->orWhere('institution', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'expired':
                    $query->where('contract_end', '<', $today);
                    break;

                case 'urgent':
                    $query->whereBetween('contract_end', [
                        $today,
                        $today->copy()->addDays(30),
                    ]);
                    break;

                case 'warning':
                    $query->whereBetween('contract_end', [
                        $today->copy()->addDays(31),
                        $today->copy()->addDays(90),
                    ]);
                    break;

                case 'safe':
                    $query->where('contract_end', '>', $today->copy()->addDays(90));
                    break;
            }
        }

        $tenants = $query->orderBy('contract_end', 'asc')
                          ->paginate(12)
                          ->withQueryString();

        // ---- Ringkasan angka (tidak terpengaruh filter, selalu total keseluruhan) ----
        $baseQuery = fn () => Tenant::whereNotNull('contract_end');

        $totalKontrak = $baseQuery()->count();

        $expiredCount = $baseQuery()->where('contract_end', '<', $today)->count();

        $urgentCount = $baseQuery()->whereBetween('contract_end', [
            $today,
            $today->copy()->addDays(30),
        ])->count();

        $warningCount = $baseQuery()->whereBetween('contract_end', [
            $today->copy()->addDays(31),
            $today->copy()->addDays(90),
        ])->count();

        return view('reminder.index', compact(
            'tenants',
            'totalKontrak',
            'expiredCount',
            'urgentCount',
            'warningCount'
        ));
    }
}