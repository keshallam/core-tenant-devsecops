<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use App\Models\TenantDocument;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = Tenant::query();

        // =====================
        // SEARCH
        // =====================
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

            $q->where('tenant_name', 'like', "%{$search}%")
            ->orWhere('pic_name', 'like', "%{$search}%")
            ->orWhere('pic_phone', 'like', "%{$search}%")
            ->orWhere('pks_number', 'like', "%{$search}%");

            });

        }

        // =====================
        // FILTER STATUS
        // =====================
        if ($request->filled('status')) {

            $query->where('pks_status', $request->status);

        }

        // =====================
        // FILTER INSTANSI
        // =====================
        if ($request->filled('institution')) {

            $query->where('institution', $request->institution);

        }

        // =====================
        // FILTER LOKASI
        // =====================
        if ($request->filled('room_name')) {

            $query->where('room_name', $request->room_name);

        }

        // =====================
        // FILTER JENIS LAYANAN
        // =====================
        if ($request->filled('service_type')) {

            $query->where('service_type', $request->service_type);

        }

        // =====================
        // SORTING
        // =====================
        switch ($request->sort) {

            case 'name_asc':
                $query->orderBy('tenant_name', 'asc');
                break;

            case 'name_desc':
                $query->orderBy('tenant_name', 'desc');
                break;

            case 'oldest':
                $query->oldest();
                break;

            default:
                $query->latest();
                break;
        }

        // F6: batasi per_page ke pilihan yang ada di UI (cegah ?per_page=1000000 -> beban DB/memori)
        $perPage = in_array((int) $request->input('per_page', 20), [20, 50, 100], true)
            ? (int) $request->input('per_page')
            : 20;
        $tenants = $query
                    ->paginate($perPage)
                    ->withQueryString();

                return view('tenant.index', compact('tenants'));
            }

    public function create()
    {
        return view('tenant.create');
    }

    /**
     * F2 (DevSecOps): aturan validasi berkas unggahan, dipakai di store() DAN
     * update(). Sebelumnya foto tidak divalidasi sama sekali dan dokumen di
     * update() juga tidak divalidasi, sehingga berkas apa pun (termasuk .php)
     * bisa tersimpan di disk public. Laravel memberi ekstensi berdasarkan
     * isi berkas, jadi berkas PHP tersimpan sebagai *.php.
     */
    private function uploadRules(): array
    {
        $pdf = 'nullable|file|mimes:pdf|max:10240';

        return [
            'tenant_photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pks_document'     => $pdf,
            'akta_document'    => $pdf,
            'sk_document'      => $pdf,
            'npwp_document'    => $pdf,
            'nib_document'     => $pdf,
            'ktp_document'     => $pdf,
            'izin_document'    => $pdf,
            'profile_document' => $pdf,
        ];
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_name' => 'required',
            'institution' => 'required',
            'rack_number' => 'nullable',
            'pic_name' => 'required',
            'pic_phone' => 'required',
            'alamat'           => 'nullable',
            // UPDATED — hasil Auto Geocoding (LocationIQ), dikirim
            // sebagai hidden input oleh komponen address-picker
            'latitude'         => 'nullable|numeric|between:-90,90',
            'longitude'        => 'nullable|numeric|between:-180,180',
            'tanggal_pks'      => 'nullable|date',
            'nilai_abonemen'   => 'nullable',
            'pks_status' => 'required',
        ] + $this->uploadRules());

        $photo = null;

        if ($request->hasFile('tenant_photo')) {

            $photo = $request->file('tenant_photo')->store('tenant', 'public');

        }

        DB::beginTransaction();

        try {
            if ($request->pks_status == 'Belum') {

                $request->merge([
                    'pks_number'       => null,
                    'tanggal_pks'      => null,
                    'contract_start'   => null,
                    'contract_end'     => null,
                    'room_name'        => null,
                    'rack_number'      => null,
                    'service_type'     => null,
                    'nilai_abonemen'   => null,
                ]);

            }

            $tenant = Tenant::create([

                'tenant_photo'   => $photo,
                'tenant_name'    => $request->tenant_name,
                'institution'    => $request->institution,
                'pic_name'       => $request->pic_name,
                'pic_phone'      => $request->pic_phone,
                'alamat'         => $request->alamat,

                // UPDATED — koordinat hasil Auto Geocoding
                'latitude'       => $request->latitude,
                'longitude'      => $request->longitude,

                'pks_status'     => $request->pks_status,

                'pks_number'     => $request->pks_number,
                'tanggal_pks'    => $request->tanggal_pks,

                'contract_start' => $request->contract_start,
                'contract_end'   => $request->contract_end,

                'room_name'      => $request->room_name,
                'rack_number'    => $request->rack_number,
                'service_type'   => $request->service_type,

                'nilai_abonemen' => $request->filled('nilai_abonemen')
                ? str_replace('.', '', $request->nilai_abonemen)
                : null,

                'notes'          => $request->notes,

            ]);

            $documents = [

                'pks_document'     => 'PKS / MoU',
                'akta_document'    => 'Akta Perusahaan',
                'sk_document'      => 'SK Menteri Hukum',
                'npwp_document'    => 'NPWP',
                'nib_document'     => 'NIB',
                'ktp_document'     => 'KTP Direktur',
                'izin_document'    => 'Perizinan Lainnya',
                'profile_document' => 'Profile Perusahaan',

            ];

            foreach ($documents as $field => $type) {

            if ($request->hasFile($field)) {

                $file = $request->file($field);

                // F3: dokumen disimpan di disk PRIVAT (storage/app), bukan public
                $path = $file->store('tenant-documents', 'local');

                TenantDocument::create([

                    'tenant_id'     => $tenant->id,

                    'document_type' => $type,

                    'file_name'     => $file->getClientOriginalName(),

                    'file_path'     => $path,

                ]);

            }

        }

            // UPDATED — catat ke Activity Log
            ActivityLog::log('tenant_created', $tenant->tenant_name);

            DB::commit();

            return redirect()
                ->route('tenant.index')
                ->with('success', 'Tenant berhasil ditambahkan.');

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;

        }
    }

    public function show(Tenant $tenant)
    {
        $tenant->load('documents');

        return response()->json($tenant);
    }
    public function edit(Tenant $tenant)
    {
        $tenant->load('documents');
        return view('tenant.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'tenant_name'     => 'required',
            'institution'     => 'required',
            'pic_name'        => 'required',
            'pic_phone'       => 'required',
            'alamat'          => 'nullable',

            // UPDATED — hasil Auto Geocoding (LocationIQ)
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',

            'pks_status'      => 'required',
            'pks_number'      => 'nullable',
            'tanggal_pks'     => 'nullable|date',

            'room_name'       => 'nullable',
            'rack_number'     => 'nullable',
            'service_type'    => 'nullable',
            'nilai_abonemen'  => 'nullable',

            'contract_start'  => 'nullable',
            'contract_end'    => 'nullable',

            'notes'           => 'nullable',
        ] + $this->uploadRules());

        // Update foto
        if ($request->hasFile('tenant_photo')) {

            $photo = $request->file('tenant_photo')->store('tenant', 'public');

            $tenant->tenant_photo = $photo;
        }

        // Update data tenant
        $tenant->tenant_name    = $request->tenant_name;
        $tenant->institution    = $request->institution;
        $tenant->room_name      = $request->room_name;
        $tenant->rack_number    = $request->rack_number;
        $tenant->service_type   = $request->service_type;
        $tenant->nilai_abonemen = $request->filled('nilai_abonemen')
        ? str_replace('.', '', $request->nilai_abonemen)
        : null;
        $tenant->pic_name       = $request->pic_name;
        $tenant->pic_phone      = $request->pic_phone;
        $tenant->alamat         = $request->alamat;

        // UPDATED — koordinat hasil Auto Geocoding
        $tenant->latitude       = $request->latitude;
        $tenant->longitude      = $request->longitude;

        $tenant->pks_status     = $request->pks_status;
        $tenant->pks_number     = $request->pks_number;
        $tenant->tanggal_pks    = $request->tanggal_pks;
        $tenant->contract_start = $request->contract_start;
        $tenant->contract_end   = $request->contract_end;
        $tenant->notes          = $request->notes;
        
        if ($request->pks_status == 'Belum') {

            $tenant->pks_number       = null;
            $tenant->tanggal_pks      = null;
            $tenant->contract_start   = null;
            $tenant->contract_end     = null;

            $tenant->room_name        = null;
            $tenant->rack_number      = null;
            $tenant->service_type     = null;
            $tenant->nilai_abonemen   = null;

        }
        $tenant->save();

        // Update dokumen
        $documents = [
            'pks_document'     => 'PKS / MoU',
            'akta_document'    => 'Akta Perusahaan',
            'sk_document'      => 'SK Menteri Hukum',
            'npwp_document'    => 'NPWP',
            'nib_document'     => 'NIB',
            'ktp_document'     => 'KTP Direktur',
            'izin_document'    => 'Perizinan Lainnya',
            'profile_document' => 'Profile Perusahaan',
        ];

        foreach ($documents as $field => $type) {

            if ($request->hasFile($field)) {

                $file = $request->file($field);

                // F3: dokumen disimpan di disk PRIVAT (storage/app), bukan public
                $path = $file->store('tenant-documents', 'local');

                $document = TenantDocument::firstOrNew([
                    'tenant_id'     => $tenant->id,
                    'document_type' => $type,
                ]);

                // F9: hapus berkas lama yang diganti agar tidak menjadi sampah/yatim
                if ($document->exists && $document->file_path) {
                    \Storage::disk('local')->delete($document->file_path);
                }

                $document->file_name = $file->getClientOriginalName();
                $document->file_path = $path;
                $document->save();
            }
        }

        // UPDATED — catat ke Activity Log
        ActivityLog::log('tenant_updated', $tenant->tenant_name);

        return redirect()
            ->route('tenant.index')
            ->with('success', 'Data tenant berhasil diperbarui.');
    }
    public function destroy(Tenant $tenant)
    {
        $tenantName = $tenant->tenant_name;

        $tenant->delete();

        // UPDATED — catat ke Activity Log
        ActivityLog::log('tenant_deleted', $tenantName);

        return redirect()
                ->route('tenant.index')
                ->with('success','Tenant berhasil dipindahkan ke Recycle Bin.');
    }

    public function recycleBin()
    {
        $tenants = Tenant::onlyTrashed()
                    ->latest()
                    ->paginate(10);

        return view('tenant.recycle', compact('tenants'));
    }

    public function restore($id)
    {
        $tenant = Tenant::onlyTrashed()->findOrFail($id);

        $tenant->restore();

        // UPDATED — catat ke Activity Log
        ActivityLog::log('tenant_restored', $tenant->tenant_name);

        return redirect()
            ->route('tenant.recycle')
            ->with('success', 'Tenant berhasil direstore.');
    }

    public function forceDelete($id)
    {
        $tenant = Tenant::onlyTrashed()->findOrFail($id);

        if($tenant->tenant_photo){

            \Storage::disk('public')->delete($tenant->tenant_photo);

        }

        // F9: hapus juga berkas dokumen tenant (sebelumnya tertinggal di disk)
        foreach ($tenant->documents as $document) {
            \Storage::disk('local')->delete($document->file_path);
        }

        $tenantName = $tenant->tenant_name;
        $tenant->forceDelete();

        // F8: penghapusan permanen dicatat
        ActivityLog::log('tenant_force_deleted', $tenantName);

        return redirect()
            ->route('tenant.recycle')
            ->with('success','Tenant berhasil dihapus permanen.');
    }

    public function export(Request $request)
    {
        // ==========================
        // 1. LABEL KOLOM
        // ==========================
        $columnLabels = [
            'tenant_name'    => 'Nama Tenant',
            'pic_name'       => 'PIC',
            'pic_phone'      => 'Nomor HP PIC',
            'institution'    => 'Instansi',
            'pks_number'     => 'Nomor PKS',
            'room_name'      => 'Lokasi Penempatan',
            'rack_number'    => 'Nomor Rack',
            'service_type'   => 'Jenis Layanan',
            'nilai_abonemen' => 'Nilai Abonemen',
            'contract_start' => 'Tanggal Mulai Kontrak',
            'contract_end'   => 'Tanggal Berakhir Kontrak',
        ];
    
        // kolom yang dicentang user; fallback ke semua kolom kalau kosong
        $columns = array_values(array_intersect(
            $request->input('columns', array_keys($columnLabels)),
            array_keys($columnLabels)
        ));
    
        if (empty($columns)) {
            $columns = array_keys($columnLabels);
        }
    
        // ==========================
        // 2. FILTER TANGGAL (date_type + period)
        // ==========================
        $dateType = in_array($request->input('date_type'), ['contract_start', 'contract_end', 'created_at'])
            ? $request->input('date_type')
            : 'contract_start';
    
        $period = $request->input('period', 'all');
    
        $query = Tenant::query();
    
        if ($period !== 'all') {
    
            [$start, $end] = match ($period) {
                'this_month'    => [now()->startOfMonth(), now()->endOfMonth()],
                'last_3_months' => [now()->subMonths(3)->startOfDay(), now()->endOfDay()],
                'last_6_months' => [now()->subMonths(6)->startOfDay(), now()->endOfDay()],
                'this_year'     => [now()->startOfYear(), now()->endOfYear()],
                'custom'        => [
                    $request->input('start_date') ? \Carbon\Carbon::parse($request->input('start_date'))->startOfDay() : null,
                    $request->input('end_date') ? \Carbon\Carbon::parse($request->input('end_date'))->endOfDay() : null,
                ],
                default => [null, null],
            };
    
            if ($start && $end) {
                $query->whereBetween($dateType, [$start, $end]);
            }
        }
    
        // ==========================
        // 3. FILTER TAMBAHAN
        // ==========================
        if ($status = $request->input('status')) {
            $query->where('pks_status', $status);
        }
    
        if ($institution = $request->input('institution')) {
            $query->where('institution', $institution);
        }
    
        $tenants = $query->orderBy($dateType, 'desc')->get();
    
        // ==========================
        // 4. FORMAT NILAI PER KOLOM
        // ==========================
        $formatRow = function ($tenant) use ($columns) {
            return collect($columns)->map(function ($col) use ($tenant) {
                $value = $tenant->{$col};
    
                if (in_array($col, ['contract_start', 'contract_end']) && $value) {
                    return \Carbon\Carbon::parse($value)->format('d/m/Y');
                }
    
                if ($col === 'nilai_abonemen' && $value !== null) {
                    return 'Rp ' . number_format((float) $value, 0, ',', '.');
                }
    
                return $value ?? '-';
            })->toArray();
        };
    
        $filename = 'data-tenant-' . now()->format('Y-m-d-His');
    
        // ==========================
        // 5. EXPORT EXCEL (.xlsx)
        // ==========================
        if ($request->input('format') === 'xlsx') {
    
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Data Tenant');
    
            // header
            $headerLabels = array_map(fn ($c) => $columnLabels[$c], $columns);
            $sheet->fromArray($headerLabels, null, 'A1');
            $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->getFont()->setBold(true);
    
            // rows
            $rowIndex = 2;
            // F7: tulis setiap sel sebagai TEKS eksplisit. Sebelumnya fromArray()
            // membuat nilai yang diawali "=" menjadi rumus Excel (CSV/Formula
            // Injection), mis. nama tenant "=HYPERLINK(...)".
            foreach ($tenants as $tenant) {
                foreach (array_values($formatRow($tenant)) as $i => $value) {
                    $sheet->setCellValueExplicit([$i + 1, $rowIndex], (string) $value, DataType::TYPE_STRING);
                }
                $rowIndex++;
            }
    
            // auto width
            foreach (range('A', $sheet->getHighestColumn()) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
    
            $writer = new Xlsx($spreadsheet);

            // F8: ekspor data massal dicatat (deteksi eksfiltrasi data)
            ActivityLog::log('tenant_exported', null, 'mengekspor ' . $tenants->count() . ' data tenant (Excel)');
    
            return response()->streamDownload(function () use ($writer) {
                $writer->save('php://output');
            }, $filename . '.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }
    
        // ==========================
        // 6. EXPORT PDF
        // ==========================
        if ($request->input('format') === 'pdf') {
    
            $rows = $tenants->map($formatRow);
    
            $headerLabels = array_map(fn ($c) => $columnLabels[$c], $columns);
    
            $pdf = Pdf::loadView('tenant.export-pdf', [
                'headerLabels' => $headerLabels,
                'rows'         => $rows,
            ])->setPaper('a4', 'landscape');
    
            // F8: ekspor data massal dicatat (deteksi eksfiltrasi data)
            ActivityLog::log('tenant_exported', null, 'mengekspor ' . $tenants->count() . ' data tenant (PDF)');

            return $pdf->download($filename . '.pdf');
        }
    
        abort(400, 'Format export tidak valid.');
    }
}