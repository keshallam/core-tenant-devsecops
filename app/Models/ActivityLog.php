<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'tenant_name',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper singkat untuk mencatat aktivitas dari controller manapun:
     *   ActivityLog::log('tenant_created', $tenant->tenant_name);
     */
    public static function log(string $type, ?string $tenantName = null, ?string $description = null)
    {
        return static::create([
            'user_id'     => auth()->id(),
            'type'        => $type,
            'tenant_name' => $tenantName,
            'description' => $description,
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
            default           => 'bi-circle-fill',
        };
    }
}