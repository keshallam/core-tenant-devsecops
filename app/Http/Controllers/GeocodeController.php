<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GeocodeController extends Controller
{
    /**
     * Proxy autocomplete alamat ke LocationIQ.
     * Dipanggil oleh JS di komponen address-picker lewat:
     *   GET /geocode/autocomplete?q=jalan+sudirman
     *
     * API key TIDAK dikirim ke browser — request ke LocationIQ selalu
     * dilakukan dari server (Laravel), browser cuma tahu endpoint
     * internal ini.
     */
    public function autocomplete(Request $request)
    {
        $q = trim((string) $request->query('q'));

        if (strlen($q) < 3) {
            return response()->json([]);
        }

        $apiKey = config('services.locationiq.key');

        if (!$apiKey) {
            return response()->json([
                'error' => 'LOCATIONIQ_API_KEY belum diatur di .env',
            ], 500);
        }

        $response = Http::timeout(6)->get('https://api.locationiq.com/v1/autocomplete', [
            'key'          => $apiKey,
            'q'            => $q,
            'countrycodes' => 'id',
            'limit'        => 6,
            'format'       => 'json',
        ]);

        if ($response->failed()) {
            return response()->json([]);
        }

        // Ambil hanya field yang dipakai front-end, biar payload ringan.
        $results = collect($response->json())->map(function ($item) {
            return [
                'display_name' => $item['display_name'] ?? '',
                'lat'          => $item['lat'] ?? null,
                'lon'          => $item['lon'] ?? null,
            ];
        })->filter(fn ($item) => $item['lat'] && $item['lon'])->values();

        return response()->json($results);
    }
}