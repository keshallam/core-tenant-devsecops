<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\TenantDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| TenantDocumentController (F3 - DevSecOps)
|--------------------------------------------------------------------------
| Dokumen tenant (PKS, akta, KTP direktur, NPWP, NIB, dll.) sebelumnya
| disimpan di disk "public" dan bisa dibuka siapa pun lewat /storage/...
| tanpa login (Broken Access Control - OWASP A01).
|
| Sekarang dokumen disimpan di disk privat "local" (storage/app) yang TIDAK
| bisa diakses langsung dari web. Satu-satunya jalan adalah route ini, yang
| berada di dalam middleware auth + role:admin (lihat routes/web.php).
*/
class TenantDocumentController extends Controller
{
    public function show(Request $request, TenantDocument $document)
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($document->file_path), 404);

        $headers = [
            'Cache-Control'          => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ];

        // F8: akses dokumen sensitif (KTP, NPWP, dll.) dicatat untuk audit
        ActivityLog::log(
            'document_accessed',
            optional($document->tenant)->tenant_name,
            'membuka dokumen ' . $document->document_type
        );

        // ?download=1 -> unduh sebagai lampiran; tanpa parameter -> pratinjau di browser
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return $disk->response($document->file_path, $document->file_name, $headers, $disposition);
    }
}
