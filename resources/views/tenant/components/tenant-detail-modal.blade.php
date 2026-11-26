{{--
    ====================================================================
    tenant-detail-modal.blade.php — VERSI BARU (floating card)
    ====================================================================
    CARA PAKAI:
    1. Simpan file ini SATU KALI SAJA di:
         resources/views/tenant/components/tenant-detail-modal.blade.php
       (timpa file yang sudah ada di sana)

    2. Hapus / jangan dipakai lagi file lama:
         resources/views/components/tenant-detail-modal.blade.php
       (atau "detail-tenant-modal.blade.php" kalau itu namanya di
       project kamu). Dashboard.blade.php SEKARANG harus include yang
       ini juga (lihat instruksi di dashboard-index.blade.php),
       supaya dashboard & halaman Data Tenant pakai popup yang PERSIS
       SAMA — ini yang memperbaiki error "Cannot set properties of
       null" di dashboard, karena dashboard dulu include modal lama
       yang strukturnya beda dengan JS yang menunjuknya.

    3. Tombol pemicu popup di halaman manapun tinggal pakai:
         <button class="btn-detail" data-id="{{ $tenant->id }}">...</button>
       Script di bagian bawah file ini SUDAH otomatis menangkap klik
       tombol itu di seluruh halaman (event delegation) — kamu TIDAK
       perlu lagi menulis ulang fetch('/tenant/'+id) di setiap halaman.

    ====================================================================
    DESAIN (mengikuti mockup "Employee Summary" yang dikirim):
    - Panel MENGAMBANG di kanan layar, ada jarak/space di kanan, atas,
      & bawah — bukan offcanvas yang nempel penuh ke tepi.
    - Info tenant = daftar label:value polos, TANPA kotak ikon
      berwarna di tiap baris (biar tidak terkesan template AI).
    - Dokumen dipisah ke tab kedua ("Dokumen"), terpisah dari halaman
      info utama.

    ====================================================================
    UPDATED — refresh visual "premium, bukan template AI":
    - Semua aksen biru (#2563EB) diganti near-black (#0F172A), senada
      dengan .btn-add-tenant / .btn-save yang sudah didesain ulang.
    - Tab "Informasi Tenant / Dokumen" yang tadinya underline biru
      (pola paling umum dipakai AI) diganti segmented-pill switcher
      ala macOS/iOS — pil gelap yang "menempel" di tab aktif.
    - Avatar tenant dikasih ring tipis berlapis (bukan border solid),
      dan label di setiap baris info sekarang uppercase + letter-
      spacing kecil, meniru gaya "spec sheet" dashboard premium
      (Stripe/Linear-style), bukan label datar template.
    - Garis aksen gradient tipis di tepi atas panel sebagai signature
      kecil — tidak mengganggu, tapi bikin panel terasa "dirancang".
    HANYA bagian <style> yang berubah — markup & <script> PERSIS SAMA
    supaya tidak ada risiko merusak id/class yang dipakai JS.
==================================================================== --}}

<div class="tdp-overlay" id="tenantDetailOverlay">

    <div class="tdp-backdrop" id="tenantDetailBackdrop"></div>

    <div class="tdp-panel" id="tenantDetailPanel">

        <!-- ================= TOPBAR ================= -->
        <div class="tdp-topbar">

            <span class="tdp-breadcrumb">
                <i class="bi bi-buildings"></i>
                Detail Tenant
            </span>

            <button type="button" class="tdp-close" id="tenantDetailClose" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>

        </div>

        <!-- ================= PROFILE ================= -->
        <div class="tdp-profile">

            <img id="detail_photo" class="tdp-avatar" src="https://placehold.co/200x200?text=Tenant" alt="Tenant">

            <div class="tdp-profile-info">

                <div class="tdp-name-row">
                    <h3 id="detail_name">-</h3>
                    <span class="tdp-badge" id="detail_header_status">-</span>
                </div>

                <p class="tdp-subtitle" id="detail_subtitle">-</p>

            </div>

        </div>

        <!-- ================= TABS ================= -->
        <div class="tdp-tabs">

            <button type="button" class="tdp-tab active" data-tab="info">
                Informasi Tenant
            </button>

            <button type="button" class="tdp-tab" data-tab="dokumen">
                Dokumen <span class="tdp-count" id="documentCountBadge">0</span>
            </button>

        </div>

        <!-- ================= BODY ================= -->
        <div class="tdp-body">

            <!-- PANE: INFORMASI TENANT -->
            <div class="tdp-pane active" data-pane="info">

                <div class="tdp-list">

                    <div class="tdp-row"><span>Instansi</span><strong id="detail_instansi">-</strong></div>
                    <div class="tdp-row"><span>Lokasi Penempatan</span><strong id="detailRoom">-</strong></div>
                    <div class="tdp-row"><span>Nomor Rack</span><strong id="detailRack">-</strong></div>
                    <div class="tdp-row"><span>Jenis Layanan</span><strong id="detailService">-</strong></div>
                    <div class="tdp-row"><span>Nama PIC</span><strong id="detail_pic">-</strong></div>
                    <div class="tdp-row"><span>No HP PIC</span><strong id="detail_phone">-</strong></div>

                    <div class="tdp-divider"></div>

                    <div class="tdp-row"><span>Nomor PKS</span><strong id="detail_pks">-</strong></div>
                    <div class="tdp-row"><span>Tanggal PKS</span><strong id="detail_tanggal_pks">-</strong></div>
                    <div class="tdp-row"><span>Status PKS</span><strong id="detail_status">-</strong></div>
                    <div class="tdp-row"><span>Mulai Kontrak</span><strong id="detail_start">-</strong></div>
                    <div class="tdp-row"><span>Berakhir Kontrak</span><strong id="detail_end">-</strong></div>
                    <div class="tdp-row"><span>Sisa Kontrak</span><strong id="detail_days_badge">-</strong></div>
                    <div class="tdp-row"><span>Nilai Abonemen</span><strong id="detail_abonemen">-</strong></div>

                    <div class="tdp-divider"></div>

                    <div class="tdp-row tdp-row-block"><span>Alamat</span><strong id="detail_alamat">-</strong></div>
                    <div class="tdp-row tdp-row-block"><span>Catatan</span><strong id="detail_notes">-</strong></div>

                </div>

            </div>

            <!-- PANE: DOKUMEN -->
            <div class="tdp-pane" data-pane="dokumen">

                <div id="document-list" class="tdp-doc-list"></div>

            </div>

            {{-- dipakai JS (nama lengkap), tidak ditampilkan --}}
            <strong id="detail_name_info" class="tdp-hidden"></strong>

        </div>

    </div>

</div>

<style>

.tdp-hidden{ display:none; }

/* ================= OVERLAY & PANEL ================= */

.tdp-overlay{
    position:fixed;
    inset:0;
    z-index:1060;
    display:none;
    align-items:center;
    justify-content:flex-end;
    padding:24px;
}

.tdp-overlay.show{
    display:flex;
}

.tdp-backdrop{
    position:fixed;
    inset:0;
    background:rgba(15,23,42,.4);
}

.tdp-panel{
    position:relative;
    z-index:1;
    width:430px;
    max-width:92vw;
    max-height:calc(100vh - 48px);
    background:#FFFFFF;
    border-radius:20px;
    box-shadow:0 24px 60px rgba(15,23,42,.25);
    display:flex;
    flex-direction:column;
    overflow:hidden;
    animation:tdpSlideIn .3s cubic-bezier(.22,1,.36,1);
}

/* Garis aksen tipis di tepi atas panel — signature kecil, bukan
   dekorasi berlebihan. Mengikuti radius panel karena overflow:hidden
   di .tdp-panel otomatis memotong ujungnya jadi rounded juga. */
.tdp-panel::before{
    content:'';
    position:absolute;
    top:0;
    left:0;
    right:0;
    height:3px;
    background:linear-gradient(90deg, #0F172A 0%, #475569 50%, #0F172A 100%);
}

@keyframes tdpSlideIn{
    from{ opacity:0; transform:translateX(24px); }
    to{ opacity:1; transform:translateX(0); }
}

@media (max-width:640px){
    .tdp-overlay{ padding:0; justify-content:center; }
    .tdp-panel{ width:100%; max-width:100%; max-height:100vh; border-radius:0; }
    .tdp-panel::before{ display:none; }
}

/* ================= TOPBAR ================= */

.tdp-topbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:16px 20px;
    border-bottom:1px solid #EEF2F7;
    flex-shrink:0;
}

.tdp-breadcrumb{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:13px;
    font-weight:600;
    color:#64748B;
}

.tdp-breadcrumb i{
    font-size:13px;
    color:#94A3B8;
}

.tdp-close{
    width:28px;
    height:28px;
    border-radius:8px;
    border:1px solid #E5E7EB;
    background:#F8FAFC;
    color:#64748B;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
    cursor:pointer;
    transition:.2s;
}

.tdp-close:hover{
    background:#0F172A;
    border-color:#0F172A;
    color:#fff;
}

/* ================= PROFILE ================= */

.tdp-profile{
    display:flex;
    align-items:center;
    gap:14px;
    padding:20px;
    flex-shrink:0;
}

.tdp-avatar{
    width:54px;
    height:54px;
    border-radius:16px;
    object-fit:cover;
    background:#F8FAFC;
    border:none;
    flex-shrink:0;
    box-shadow:
        0 0 0 1px #FFFFFF,
        0 0 0 1px rgba(15,23,42,.08),
        0 6px 16px rgba(15,23,42,.08);
}

.tdp-profile-info{
    min-width:0;
}

.tdp-name-row{
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
}

.tdp-name-row h3{
    margin:0;
    font-size:16.5px;
    font-weight:700;
    letter-spacing:-.2px;
    color:#0F172A;
    max-width:230px;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.tdp-badge{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:2px 9px;
    border-radius:999px;
    font-size:10px;
    font-weight:700;
    background:#F1F5F9;
    color:#64748B;
}

.tdp-badge::before{
    content:'';
    width:5px;
    height:5px;
    border-radius:50%;
    background:currentColor;
}

.tdp-badge.tdp-active{ background:#ECFDF5; color:#16A34A; }
.tdp-badge.tdp-pending{ background:#FFFBEB; color:#B45309; }

.tdp-subtitle{
    margin:4px 0 0;
    font-size:12px;
    color:#94A3B8;
    letter-spacing:.1px;
}

/* ================= TABS — segmented pill switcher =================
   Diganti dari underline biru (pola paling umum) jadi pil gelap yang
   menempel ke tab aktif, ala macOS/iOS segmented control. */

.tdp-tabs{
    display:flex;
    gap:3px;
    margin:0 20px 2px;
    padding:3px;
    background:#F1F5F9;
    border-radius:12px;
    border-bottom:none;
    flex-shrink:0;
}

.tdp-tab{
    flex:1;
    background:none;
    border:none;
    padding:9px 4px;
    border-radius:9px;
    font-size:12.5px;
    font-weight:600;
    color:#64748B;
    border-bottom:none;
    cursor:pointer;
    transition:background .2s ease, color .2s ease, box-shadow .2s ease;
}

.tdp-tab:hover{
    color:#0F172A;
}

.tdp-tab.active{
    background:#0F172A;
    color:#fff;
    box-shadow:0 4px 10px rgba(15,23,42,.2);
}

.tdp-count{
    display:inline-flex;
    min-width:16px;
    height:16px;
    padding:0 5px;
    align-items:center;
    justify-content:center;
    background:rgba(100,116,139,.14);
    color:#64748B;
    border-radius:999px;
    font-size:10px;
    font-weight:700;
    margin-left:3px;
}

.tdp-tab.active .tdp-count{
    background:rgba(255,255,255,.22);
    color:#fff;
}

/* ================= BODY ================= */

.tdp-body{
    padding:18px 20px 24px;
    overflow-y:auto;
}

.tdp-pane{ display:none; }
.tdp-pane.active{ display:block; }

/* ================= INFO LIST — "spec sheet" style =================
   Label kecil, uppercase, letter-spacing halus — bukan label datar
   ukuran sama dengan value seperti kebanyakan template. */

.tdp-list{
    display:flex;
    flex-direction:column;
}

.tdp-row{
    display:grid;
    grid-template-columns:150px 1fr;
    gap:12px;
    padding:9px 0;
    font-size:13px;
}

.tdp-row span{
    color:#94A3B8;
    font-size:10.5px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.5px;
    padding-top:2px;
}

.tdp-row strong{
    color:#0F172A;
    font-weight:600;
}

.tdp-row strong.tdp-danger{ color:#DC2626; }
.tdp-row strong.tdp-warning{ color:#B45309; }
.tdp-row strong.tdp-success{ color:#16A34A; }

.tdp-row-block{
    align-items:flex-start;
}

.tdp-row-block strong{
    font-weight:500;
    line-height:1.6;
}

.tdp-divider{
    height:1px;
    background:#F1F5F9;
    margin:6px 0;
}

/* ================= DOCUMENTS ================= */

.tdp-doc-list{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.tdp-doc-item{
    display:flex;
    align-items:center;
    gap:12px;
    padding:11px 14px;
    border:1px solid #EEF2F7;
    border-radius:12px;
    transition:.2s;
}

.tdp-doc-item:hover{
    border-color:#E2E8F0;
    background:#FAFBFC;
}

.tdp-doc-icon{
    width:34px;
    height:34px;
    border-radius:9px;
    background:#F1F5F9;
    color:#475569;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
    flex-shrink:0;
}

.tdp-doc-info{
    flex:1;
    min-width:0;
}

.tdp-doc-info strong{
    display:block;
    font-size:12px;
    font-weight:600;
    color:#0F172A;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.tdp-doc-info small{
    display:block;
    margin-top:2px;
    font-size:11px;
    color:#94A3B8;
}

.tdp-doc-actions{
    display:flex;
    gap:6px;
    flex-shrink:0;
}

.tdp-doc-btn{
    width:28px;
    height:28px;
    border-radius:8px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
    text-decoration:none;
    transition:.2s;
}

.tdp-doc-btn.preview{ background:#F1F5F9; color:#0F172A; }
.tdp-doc-btn.preview:hover{ background:#0F172A; color:#fff; }

.tdp-doc-btn.download{ background:#F1F5F9; color:#475569; }
.tdp-doc-btn.download:hover{ background:#0F172A; color:#fff; }

.tdp-doc-empty{
    padding:26px 14px;
    text-align:center;
    color:#94A3B8;
    font-size:12px;
    background:#FAFBFC;
    border:1px dashed #E2E8F0;
    border-radius:12px;
}

</style>

<script>
(function(){

    const overlay = document.getElementById('tenantDetailOverlay');
    if(!overlay) return;

    // Pastikan overlay jadi anak langsung <body> — kalau tidak,
    // position:fixed bisa "terjebak" backdrop-filter/transform milik
    // card manapun yang membungkusnya (sama seperti kasus popup lokasi
    // di dashboard kamu).
    if(overlay.parentElement !== document.body){
        document.body.appendChild(overlay);
    }

    const backdrop = document.getElementById('tenantDetailBackdrop');
    const closeBtn = document.getElementById('tenantDetailClose');
    const panel    = document.getElementById('tenantDetailPanel');

    function openDetail(){
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeDetail(){
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    closeBtn && closeBtn.addEventListener('click', closeDetail);
    backdrop && backdrop.addEventListener('click', closeDetail);

    document.addEventListener('keydown', function(e){
        if(e.key === 'Escape') closeDetail();
    });

    // ================= TAB SWITCH =================

    panel.querySelectorAll('.tdp-tab').forEach(function(tab){

        tab.addEventListener('click', function(){

            panel.querySelectorAll('.tdp-tab').forEach(t => t.classList.remove('active'));
            panel.querySelectorAll('.tdp-pane').forEach(p => p.classList.remove('active'));

            this.classList.add('active');
            panel.querySelector('.tdp-pane[data-pane="'+this.dataset.tab+'"]').classList.add('active');

        });

    });

    function resetTabs(){

        panel.querySelectorAll('.tdp-tab').forEach(t => t.classList.remove('active'));
        panel.querySelectorAll('.tdp-pane').forEach(p => p.classList.remove('active'));

        panel.querySelector('.tdp-tab[data-tab="info"]').classList.add('active');
        panel.querySelector('.tdp-pane[data-pane="info"]').classList.add('active');

    }

    // ================= HELPERS =================

    function formatTanggal(value){
        if(!value) return '-';
        return new Date(value).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' });
    }

    function formatRupiah(value){
        if(value === null || value === undefined || value === '') return '-';
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function sisaKontrak(contractEnd){

        if(!contractEnd) return { text:'-', cls:'' };

        const end = new Date(contractEnd);
        const now = new Date();
        const diff = Math.ceil((end - now) / (1000 * 60 * 60 * 24));

        if(diff < 0) return { text:'Kontrak Berakhir', cls:'tdp-danger' };
        if(diff <= 30) return { text: diff+' Hari Lagi', cls:'tdp-danger' };
        if(diff <= 90) return { text: diff+' Hari Lagi', cls:'tdp-warning' };
        return { text: diff+' Hari Lagi', cls:'tdp-success' };

    }

    // F4 (DevSecOps): ubah karakter HTML khusus menjadi entitas agar data dari
    // pengguna (nama tenant, alamat, dll.) tampil sebagai TEKS, bukan dieksekusi
    // sebagai HTML/JavaScript (mencegah Stored XSS).
    function escapeHtml(value){
        return String(value ?? '').replace(/[&<>"']/g, function(c){
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
        });
    }

    function docIcon(fileName){
        const ext = (fileName || '').split('.').pop().toLowerCase();
        if(ext === 'pdf') return 'bi-file-earmark-pdf-fill';
        if(['jpg','jpeg','png','webp'].includes(ext)) return 'bi-file-earmark-image-fill';
        if(['doc','docx'].includes(ext)) return 'bi-file-earmark-word-fill';
        if(['xls','xlsx','csv'].includes(ext)) return 'bi-file-earmark-spreadsheet-fill';
        return 'bi-file-earmark-fill';
    }

    // ================= RENDER (dipanggil dari fetch) =================

    window.renderTenantDetail = function(data){

        document.getElementById('detail_photo').src =
            data.tenant_photo ? '/storage/'+data.tenant_photo : 'https://placehold.co/200x200?text=Tenant';

        document.getElementById('detail_name').textContent = data.tenant_name ?? '-';
        document.getElementById('detail_name_info').textContent = data.tenant_name ?? '-';

        const statusEl = document.getElementById('detail_header_status');

        if(data.pks_status === 'Sudah'){
            statusEl.innerHTML = 'Sudah PKS';
            statusEl.className = 'tdp-badge tdp-active';
        }else{
            statusEl.innerHTML = 'Belum PKS';
            statusEl.className = 'tdp-badge tdp-pending';
        }

        document.getElementById('detail_subtitle').textContent =
            [data.institution, data.room_name, data.service_type].filter(Boolean).join(' • ') || '-';

        document.getElementById('detail_instansi').textContent = data.institution ?? '-';
        document.getElementById('detailRoom').innerText = data.room_name ?? '-';
        document.getElementById('detailRack').innerText = data.rack_number ?? '-';
        document.getElementById('detailService').innerText = data.service_type ?? '-';
        document.getElementById('detail_pic').textContent = data.pic_name ?? '-';
        document.getElementById('detail_phone').textContent = data.pic_phone ?? '-';

        document.getElementById('detail_pks').textContent = data.pks_number ?? '-';
        document.getElementById('detail_tanggal_pks').textContent = formatTanggal(data.tanggal_pks);
        document.getElementById('detail_status').textContent = data.pks_status === 'Sudah' ? 'Sudah PKS' : 'Belum PKS';

        document.getElementById('detail_start').textContent = formatTanggal(data.contract_start);
        document.getElementById('detail_end').textContent = formatTanggal(data.contract_end);

        const sisa = sisaKontrak(data.contract_end);
        const daysEl = document.getElementById('detail_days_badge');
        daysEl.innerHTML = sisa.text;
        daysEl.className = sisa.cls;

        document.getElementById('detail_abonemen').textContent = formatRupiah(data.nilai_abonemen);
        document.getElementById('detail_alamat').textContent = data.alamat ?? '-';
        document.getElementById('detail_notes').textContent = data.notes ?? '-';

        // ================= DOKUMEN =================

        const list = document.getElementById('document-list');
        const countBadge = document.getElementById('documentCountBadge');

        list.innerHTML = '';

        if(data.documents && data.documents.length){

            countBadge.innerHTML = data.documents.length;

            data.documents.forEach(function(doc){

                list.innerHTML += `
                    <div class="tdp-doc-item">

                        <div class="tdp-doc-icon">
                            <i class="bi ${docIcon(doc.file_name)}"></i>
                        </div>

                        <div class="tdp-doc-info">
                            <strong>${escapeHtml(doc.document_type)}</strong>
                            <small>${escapeHtml(doc.file_name)}</small>
                        </div>

                        <div class="tdp-doc-actions">

                            <a href="{{ url('/tenant-document') }}/${encodeURIComponent(doc.id)}" target="_blank" class="tdp-doc-btn preview" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ url('/tenant-document') }}/${encodeURIComponent(doc.id)}?download=1" class="tdp-doc-btn download" title="Unduh">
                                <i class="bi bi-download"></i>
                            </a>

                        </div>

                    </div>
                `;

            });

        }else{

            countBadge.innerHTML = 0;
            list.innerHTML = '<div class="tdp-doc-empty">Belum ada dokumen yang diupload.</div>';

        }

        resetTabs();
        openDetail();

    };

    // ================= TOMBOL PEMICU (event delegation) =================
    // Berlaku untuk SEMUA halaman yang punya tombol .btn-detail[data-id],
    // baik di dashboard maupun di halaman Data Tenant — jadi tidak perlu
    // menulis ulang fetch() di setiap halaman.

    document.addEventListener('click', function(e){

        const btn = e.target.closest('.btn-detail');
        if(!btn) return;

        const id = btn.dataset.id;
        if(!id) return;

        fetch('/tenant/' + id)
            .then(res => res.json())
            .then(data => window.renderTenantDetail(data))
            .catch(err => console.error('Gagal memuat detail tenant:', err));

    });

})();
</script>