<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/*
| F3 (DevSecOps): pindahkan berkas dokumen tenant yang SUDAH ADA dari disk
| public (storage/app/public/tenant-documents) ke disk privat
| (storage/app/tenant-documents). Path di database tidak berubah karena
| relatif terhadap root disk masing-masing ("tenant-documents/xxx.pdf").
*/
return new class extends Migration
{
    public function up(): void
    {
        $local = Storage::disk('local');

        foreach (DB::table('tenant_documents')->pluck('file_path') as $path) {
            if ($local->exists('public/' . $path) && ! $local->exists($path)) {
                $local->move('public/' . $path, $path);
            }
        }
    }

    public function down(): void
    {
        $local = Storage::disk('local');

        foreach (DB::table('tenant_documents')->pluck('file_path') as $path) {
            if ($local->exists($path) && ! $local->exists('public/' . $path)) {
                $local->move($path, 'public/' . $path);
            }
        }
    }
};
