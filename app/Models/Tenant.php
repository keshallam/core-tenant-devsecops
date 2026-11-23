<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use SoftDeletes;

    protected $fillable = [

        // Foto Tenant
        'tenant_photo',

        // Informasi Data Tenant
        'tenant_name',
        'institution',
        'pic_name',
        'pic_phone',
        'alamat',

        // UPDATED — hasil Auto Geocoding (LocationIQ) dari komponen
        // address-picker di form Tambah/Edit Tenant
        'latitude',
        'longitude',

        // Informasi PKS
        'pks_status',
        'pks_number',
        'tanggal_pks',
        'contract_start',
        'contract_end',

        // Informasi Data Center
        'room_name',
        'rack_number',
        'service_type',
        'nilai_abonemen',

        // Catatan
        'notes',

    ];

    public function documents()
    {
        return $this->hasMany(TenantDocument::class);
    }
}