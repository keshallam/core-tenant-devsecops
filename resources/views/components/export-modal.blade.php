{{--
    resources/views/components/export-modal.blade.php

    Modal "Export Data Tenant".
    Include sekali di halaman yang punya tombol .btn-export
    (dashboard/index.blade.php dan tenant/index.blade.php).
--}}

<div class="export-overlay" id="exportOverlay">

    <div class="export-backdrop" id="exportBackdrop"></div>

    <div class="export-modal" role="dialog" aria-modal="true" aria-labelledby="exportModalTitle">

        {{-- HEADER --}}
        <div class="export-header">

            <div>
                <h3 id="exportModalTitle">Export Data Tenant</h3>
                <p>Data akan diexport sesuai filter yang dipilih di bawah ini.</p>
            </div>

            <button type="button" class="export-close" id="exportClose" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>

        </div>

        <div class="export-body">

            {{-- ========================= --}}
            {{-- TANGGAL ACUAN --}}
            {{-- ========================= --}}
            <div class="export-section">

                <label class="export-section-title">Tanggal Acuan</label>

                <div class="export-radio-list">

                    <label class="export-radio-item">
                        <input type="radio" name="export_date_type" value="contract_start" checked>
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">Tanggal Mulai Kontrak</span>
                    </label>

                    <label class="export-radio-item">
                        <input type="radio" name="export_date_type" value="contract_end">
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">Tanggal Berakhir Kontrak</span>
                    </label>

                    <label class="export-radio-item">
                        <input type="radio" name="export_date_type" value="created_at">
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">Tanggal PKS</span>
                    </label>

                </div>

            </div>

            {{-- ========================= --}}
            {{-- PERIODE DATA --}}
            {{-- ========================= --}}
            <div class="export-section">

                <label class="export-section-title">Periode Data</label>

                <div class="export-radio-list" id="exportPeriodList">

                    <label class="export-radio-item">
                        <input type="radio" name="export_period" value="all" checked>
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">Semua Data</span>
                    </label>

                    <label class="export-radio-item">
                        <input type="radio" name="export_period" value="this_month">
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">Bulan Ini</span>
                    </label>

                    <label class="export-radio-item">
                        <input type="radio" name="export_period" value="last_3_months">
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">3 Bulan Terakhir</span>
                    </label>

                    <label class="export-radio-item">
                        <input type="radio" name="export_period" value="last_6_months">
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">6 Bulan Terakhir</span>
                    </label>

                    <label class="export-radio-item">
                        <input type="radio" name="export_period" value="this_year">
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">Tahun Ini</span>
                    </label>

                    <label class="export-radio-item">
                        <input type="radio" name="export_period" value="custom" id="exportPeriodCustom">
                        <span class="export-radio-dot"></span>
                        <span class="export-radio-text">Custom Range</span>
                    </label>

                </div>

                {{-- date picker, hanya tampil jika "Custom Range" dipilih --}}
                <div class="export-daterange" id="exportCustomRange" style="display:none;">

                    <div class="export-field">
                        <label>Tanggal Awal</label>
                        <input type="date" class="export-input" id="exportStartDate" name="export_start_date">
                    </div>

                    <div class="export-field">
                        <label>Tanggal Akhir</label>
                        <input type="date" class="export-input" id="exportEndDate" name="export_end_date">
                    </div>

                </div>

            </div>

            {{-- ========================= --}}
            {{-- FILTER TAMBAHAN --}}
            {{-- ========================= --}}
            <div class="export-section">

                <label class="export-section-title">Filter Tambahan</label>

                <div class="export-grid-2">

                    <div class="export-field">

                        <label>Status PKS</label>

                        <select class="export-input" id="exportStatusFilter" name="export_status">
                            <option value="">Semua Status</option>
                            <option value="Sudah">Sudah PKS</option>
                            <option value="Belum">Belum PKS</option>
                        </select>

                    </div>

                    <div class="export-field">

                        <label>Instansi</label>

                        <select class="export-input" id="exportInstitutionFilter" name="export_institution">
                            <option value="">Semua Instansi</option>
                            <option value="BUMN">BUMN</option>
                            <option value="BUMD">BUMD</option>
                            <option value="Pemerintahan">Pemerintahan</option>
                            <option value="Swasta">Swasta</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>

                    </div>

                </div>

            </div>

            {{-- ========================= --}}
            {{-- PILIH KOLOM --}}
            {{-- ========================= --}}
            <div class="export-section export-section-tight">

                <button type="button" class="export-columns-toggle" id="exportColumnsToggle">

                    <span class="export-section-title" style="margin:0;">Pilih Kolom</span>

                    <span class="export-columns-right">

                        <span class="export-columns-chip" id="exportColumnsChip">Kolom (11)</span>

                        <i class="bi bi-chevron-down" id="exportColumnsChevron"></i>

                    </span>

                </button>

                <div class="export-columns-panel" id="exportColumnsPanel">

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="tenant_name" checked>
                        Nama Tenant
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="pic_name" checked>
                        PIC
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="pic_phone" checked>
                        Nomor HP PIC
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="institution" checked>
                        Instansi
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="pks_number" checked>
                        Nomor PKS
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="room_name" checked>
                        Lokasi Penempatan
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="rack_number" checked>
                        Nomor Rack
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="service_type" checked>
                        Jenis Layanan
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="nilai_abonemen" checked>
                        Nilai Abonemen
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="contract_start" checked>
                        Tanggal Mulai Kontrak
                    </label>

                    <label class="export-check-item">
                        <input type="checkbox" class="export-column-check" value="contract_end" checked>
                        Tanggal Berakhir Kontrak
                    </label>

                </div>

            </div>

        </div>
        {{-- /.export-body --}}

        {{-- FOOTER --}}
        <div class="export-footer">

            <div class="export-btn-group">

                <button type="button" class="export-btn-outline" id="exportPdfBtn">
                    <i class="bi bi-file-earmark-pdf"></i>
                    Export PDF
                </button>

                <button type="button" class="export-btn-primary" id="exportExcelBtn">
                    <i class="bi bi-file-earmark-excel"></i>
                    Export Excel
                </button>

            </div>

        </div>

    </div>
    {{-- /.export-modal --}}

</div>
{{-- /.export-overlay --}}

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       BUKA / TUTUP MODAL
       — dipicu oleh semua tombol class .btn-export
         (dashboard & halaman Data Tenant sama-sama pakai class ini)
    ========================================= */

    const exportOverlay  = document.getElementById('exportOverlay');
    const exportBackdrop = document.getElementById('exportBackdrop');
    const exportClose    = document.getElementById('exportClose');
    const exportCancel   = document.getElementById('exportCancel');

    if (exportOverlay && exportOverlay.parentElement !== document.body) {
        document.body.appendChild(exportOverlay);
    }

    /* Mode export ditentukan oleh tombol yang diklik:
         .btn-export.excel -> modal hanya menampilkan tombol Export Excel
         .btn-export.pdf   -> modal hanya menampilkan tombol Export PDF
         .btn-export (tanpa excel/pdf, mis. di dashboard) -> kedua tombol tampil */
    const exportTitle    = document.getElementById('exportModalTitle');
    const exportExcelBtn = document.getElementById('exportExcelBtn');
    const exportPdfBtn   = document.getElementById('exportPdfBtn');

    function setExportMode(mode){
        const showExcel = mode !== 'pdf';
        const showPdf   = mode !== 'excel';

        if (exportExcelBtn) exportExcelBtn.style.display = showExcel ? '' : 'none';
        if (exportPdfBtn) {
            exportPdfBtn.style.display = showPdf ? '' : 'none';
            // Bila PDF satu-satunya pilihan, tampilkan sebagai tombol utama
            exportPdfBtn.classList.toggle('export-btn-primary', mode === 'pdf');
            exportPdfBtn.classList.toggle('export-btn-outline', mode !== 'pdf');
        }

        if (exportTitle) {
            exportTitle.textContent =
                mode === 'excel' ? 'Export Data Tenant ke Excel' :
                mode === 'pdf'   ? 'Export Data Tenant ke PDF'   :
                                   'Export Data Tenant';
        }
    }

    function openExportModal(mode){
        if(!exportOverlay) return;
        setExportMode(mode || 'both');
        exportOverlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeExportModal(){
        if(!exportOverlay) return;
        exportOverlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.btn-export').forEach(function(btn){
        btn.addEventListener('click', function(e){
            e.preventDefault();
            const mode = btn.classList.contains('excel') ? 'excel'
                       : btn.classList.contains('pdf')   ? 'pdf'
                       : 'both';
            openExportModal(mode);
        });
    });

    if (exportBackdrop) exportBackdrop.addEventListener('click', closeExportModal);
    if (exportClose)    exportClose.addEventListener('click', closeExportModal);
    if (exportCancel)   exportCancel.addEventListener('click', closeExportModal);

    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape') closeExportModal();
    });

    /* =========================================
       TOGGLE CUSTOM RANGE
    ========================================= */

    const periodRadios  = document.querySelectorAll('input[name="export_period"]');
    const customRangeEl = document.getElementById('exportCustomRange');

    function toggleCustomRange(){
        const checked = document.querySelector('input[name="export_period"]:checked');
        const isCustom = checked && checked.value === 'custom';
        customRangeEl.style.display = isCustom ? 'grid' : 'none';
    }

    periodRadios.forEach(r => r.addEventListener('change', toggleCustomRange));

    /* =========================================
       TOGGLE PANEL PILIH KOLOM
    ========================================= */

    const columnsToggle  = document.getElementById('exportColumnsToggle');
    const columnsPanel   = document.getElementById('exportColumnsPanel');
    const columnsChevron = document.getElementById('exportColumnsChevron');

    if (columnsToggle) {

        columnsToggle.addEventListener('click', function(){

            const isOpen = columnsPanel.classList.toggle('open');
            columnsChevron.classList.toggle('bi-chevron-down', !isOpen);
            columnsChevron.classList.toggle('bi-chevron-up', isOpen);

        });

    }

    /* =========================================
       HITUNG JUMLAH KOLOM TERPILIH
    ========================================= */

    const columnChecks = document.querySelectorAll('.export-column-check');
    const columnsChip  = document.getElementById('exportColumnsChip');

    function updateColumnsChip(){
        const total = document.querySelectorAll('.export-column-check:checked').length;
        columnsChip.textContent = `Kolom (${total})`;
    }

    columnChecks.forEach(c => c.addEventListener('change', updateColumnsChip));

    /* =========================================
       BUILD QUERY PARAMS + TRIGGER EXPORT
       Sesuaikan EXPORT_URL dengan route yang kamu buat
       di web.php, contoh: route('tenant.export')
    ========================================= */

    const EXPORT_URL = "{{ route('tenant.export') ?? '#' }}"; // sesuaikan nama route

    function buildExportParams(format){

        const params = new URLSearchParams();

        params.set('format', format);

        const dateType = document.querySelector('input[name="export_date_type"]:checked')?.value || 'contract_start';
        params.set('date_type', dateType);

        const period = document.querySelector('input[name="export_period"]:checked')?.value || 'all';
        params.set('period', period);

        if (period === 'custom') {

            const start = document.getElementById('exportStartDate').value;
            const end   = document.getElementById('exportEndDate').value;

            if (start) params.set('start_date', start);
            if (end)   params.set('end_date', end);

        }

        const status = document.getElementById('exportStatusFilter').value;
        if (status) params.set('status', status);

        const institution = document.getElementById('exportInstitutionFilter').value;
        if (institution) params.set('institution', institution);

        document.querySelectorAll('.export-column-check:checked').forEach(function(cb){
            params.append('columns[]', cb.value);
        });

        return params;

    }

    function triggerExport(format){

        const params = buildExportParams(format);

        // buka di tab/window baru supaya modal tetap terbuka & tidak mengganggu data di halaman utama
        window.open(EXPORT_URL + '?' + params.toString(), '_blank');

    }

    if (exportExcelBtn) exportExcelBtn.addEventListener('click', () => triggerExport('xlsx'));
    if (exportPdfBtn)   exportPdfBtn.addEventListener('click', () => triggerExport('pdf'));

});
</script>
@endpush