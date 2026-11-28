<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'tenant_name',
        'description',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper singkat untuk mencatat aktivitas dari controller manapun:
     *   ActivityLog::log('tenant_created', $tenant->tenant_name);
     */
    public static function log(string $type, ?string $tenantName = null, ?string $description = null, bool $writeAppLog = true)
    {
        $ip = request()->ip();

        // F8: setiap aktivitas juga ditulis ke log aplikasi (terstruktur) agar
        // terkumpul di Loki/Grafana. $writeAppLog=false bila pemanggil sudah
        // menulis log sendiri (mis. login gagal) supaya tidak tercatat ganda.
        if ($writeAppLog) {
            Log::info('activity.' . $type, [
                'event'   => $type,
                'user_id' => auth()->id(),
                'target'  => $tenantName,
                'ip'      => $ip,
            ]);
        }

        return static::create([
            'user_id'     => auth()->id(),
            'type'        => $type,
            'tenant_name' => $tenantName,
            'description' => $description,
            'ip_address'  => $ip,
        ]);
    }

    /**
     * Teks kata kerja untuk ditampilkan di Activity Log feed.
     * Contoh: "Andi <verb> PT Telkom Indonesia"
     */
    public function getVerbAttribute(): string
    {
        return match ($this->type) {
            'tenant_created'  => 'menambahkan tenant',
            'tenant_updated'  => 'memperbarui data tenant',
            'tenant_deleted'  => 'menghapus tenant',
            'tenant_restored' => 'memulihkan tenant dari Recycle Bin',
            'user_login'      => 'login ke sistem',
            'user_created'        => 'menambahkan akun user',
            'user_updated'        => 'memperbarui akun user',
            'user_password_reset' => 'mereset password user',
            'user_deleted'        => 'menghapus akun user',
            'user_logout'         => 'logout dari sistem',
            'login_failed'        => 'gagal login sebagai',
            'login_lockout'       => 'memicu penguncian login untuk',
            'tenant_exported'     => 'mengekspor data tenant',
            'tenant_force_deleted'=> 'menghapus permanen tenant',
            'document_accessed'   => 'membuka dokumen tenant',
            default           => $this->description ?? 'melakukan aktivitas',
        };
    }

    /**
     * Icon Bootstrap Icons berbeda untuk tiap jenis aktivitas.
     */
    public function getIconAttribute(): string
    {
        return match ($this->type) {
            'tenant_created'  => 'bi-plus-circle-fill',
            'tenant_updated'  => 'bi-pencil-fill',
            'tenant_deleted'  => 'bi-trash-fill',
            'tenant_restored' => 'bi-arrow-counterclockwise',
            'user_login'      => 'bi-box-arrow-in-right',
            'user_created'        => 'bi-person-plus-fill',
            'user_updated'        => 'bi-person-gear',
            'user_password_reset' => 'bi-key-fill',
            'user_deleted'        => 'bi-person-x-fill',
            'user_logout'         => 'bi-box-arrow-right',
            'login_failed'        => 'bi-shield-exclamation',
            'login_lockout'       => 'bi-shield-lock-fill',
            'tenant_exported'     => 'bi-download',
            'tenant_force_deleted'=> 'bi-trash3-fill',
            'document_accessed'   => 'bi-file-earmark-lock-fill',
            default           => 'bi-circle-fill',
        };
    }
}