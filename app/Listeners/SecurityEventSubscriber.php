<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Logout;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| SecurityEventSubscriber (F8 - DevSecOps)
|--------------------------------------------------------------------------
| Mencatat kejadian autentikasi yang penting untuk deteksi serangan:
|  - login gagal   -> bahan deteksi brute force / credential stuffing
|  - lockout       -> rate limiter login terpicu (5x gagal)
|  - logout
|
| Setiap kejadian ditulis ke DUA tempat:
|  1. Log aplikasi (channel default; di Docker = stderr berformat JSON)
|     -> dikumpulkan Grafana Alloy ke Loki untuk alert real-time.
|  2. Tabel activity_logs (+ IP) -> jejak audit yang terlihat di menu
|     Activity Log.
| Password TIDAK PERNAH dicatat.
*/
class SecurityEventSubscriber
{
    public function handleFailed(Failed $event): void
    {
        $username = (string) ($event->credentials['username'] ?? $event->credentials['email'] ?? '-');

        Log::warning('security.login_failed', [
            'event'    => 'login_failed',
            'username' => $username,
            'ip'       => request()->ip(),
            'ua'       => substr((string) request()->userAgent(), 0, 200),
        ]);

        ActivityLog::log('login_failed', $username, 'percobaan login gagal', false);
    }

    public function handleLockout(Lockout $event): void
    {
        $username = (string) $event->request->input('username', '-');

        Log::alert('security.login_lockout', [
            'event'    => 'login_lockout',
            'username' => $username,
            'ip'       => $event->request->ip(),
        ]);

        ActivityLog::log('login_lockout', $username, 'akun dikunci sementara (terlalu banyak login gagal)', false);
    }

    public function handleLogout(Logout $event): void
    {
        if ($event->user) {
            ActivityLog::create([
                'user_id'     => $event->user->getAuthIdentifier(),
                'type'        => 'user_logout',
                'description' => 'logout dari sistem',
                'ip_address'  => request()->ip(),
            ]);
        }
    }

    public function subscribe(Dispatcher $events): array
    {
        return [
            Failed::class  => 'handleFailed',
            Lockout::class => 'handleLockout',
            Logout::class  => 'handleLogout',
        ];
    }
}
