<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantDocument extends Model
{
    protected $fillable = [

        'tenant_id',
        'document_type',
        'file_name',
        'file_path'

    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}