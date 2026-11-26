@extends('layouts.app')

@section('title', 'Tambah Tenant')
@section('content')

<form action="{{ route('tenant.store') }}"
      method="POST"
      enctype="multipart/form-data">

@csrf

<div class="tenant-create-container">

    {{-- F2 (DevSecOps): tampilkan pesan validasi (mis. foto bukan JPG/PNG atau > 2 MB) --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Data belum tersimpan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="tenant-create-header">

        <div>

            <h2>Tambah Tenant</h2>

            <p>

                Dashboard

                <i class="bi bi-chevron-right"></i>

                Data Tenant

                <i class="bi bi-chevron-right"></i>

                Tambah Tenant

            </p>

        </div>

        <a href="{{ route('tenant.index') }}"
           class="btn-back">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    {{-- BODY --}}
    <div class="tenant-create-grid">

        {{-- ========================= --}}
        {{-- LEFT COLUMN --}}
        {{-- ========================= --}}
        <div class="left-column">

            {{-- FOTO TENANT --}}
            <div class="photo-card">

                <div class="card-title-modern">

                    <i class="bi bi-camera2"></i>

                    <div>

                        <h5>Foto Tenant</h5>

                        <p class="section-description">
                            Upload foto tenant sebagai identitas visual.
                        </p>

                    </div>

                </div>

                <div class="photo-preview" id="photoPreview">

                    <div class="photo-placeholder" id="photoPlaceholder">

                        <i class="bi bi-cloud-arrow-up"></i>

                        <h6>Click to Upload Photo</h6>

                        <small>
                            JPG / PNG • Maks. 2 MB
                        </small>

                    </div>

                    <img
                        id="previewImage"
                        class="preview-image"
                        style="display:none;">

                </div>
                <input
                    type="file"
                    id="tenant_photo"
                    name="tenant_photo"
                    hidden
                    accept=".jpg,.jpeg,.png">

            </div>

            {{-- INFORMASI DATA TENANT --}}
            <div class="form-card">

                <div class="form-section">

                    <div class="card-title-modern">

                        <i class="bi bi-person-badge"></i>

                        <div>

                            <h5>Informasi Data Tenant</h5>

                            <p class="section-description">
                                Informasi dasar mengenai tenant.
                            </p>

                        </div>

                    </div>

                    {{-- ========================= --}}
                    {{-- BARIS 1 --}}
                    {{-- ========================= --}}
                    <div class="form-grid">

                        <div class="form-group-modern">
                            <label>Nama Tenant <span class="text-danger">*</span></label>

                            <input
                                type="text"
                                name="tenant_name"
                                class="modern-input"
                                placeholder="Masukkan nama tenant">
                        </div>

                        <div class="form-group-modern">
                            <label>Instansi <span class="text-danger">*</span></label>

                            <select
                                name="institution"
                                class="modern-input">

                                <option value="">Pilih Instansi</option>
                                <option>Pemerintahan</option>
                                <option>BUMN</option>
                                <option>BUMD</option>
                                <option>Swasta</option>

                            </select>
                        </div>

                    </div>

                    {{-- ========================= --}}
                    {{-- BARIS 2 --}}
                    {{-- ========================= --}}
                    <div class="form-grid mt-3">

                        <div class="form-group-modern">

                            <label>Nama PIC <span class="text-danger">*</span></label>

                            <input
                                type="text"
                                name="pic_name"
                                class="modern-input"
                                placeholder="Masukkan nama PIC">

                        </div>

                        <div class="form-group-modern">

                            <label>No HP PIC <span class="text-danger">*</span></label>

                            <input
                                type="text"
                                name="pic_phone"
                                class="modern-input"
                                placeholder="08xxxxxxxxxx">

                        </div>

                    </div>

                    {{-- ========================= --}}
                    {{-- ALAMAT --}}
                    {{-- UPDATED: textarea biasa diganti komponen --}}
                    {{-- address-picker (autocomplete LocationIQ + mini map) --}}
                    {{-- ========================= --}}

                    @include('tenant.components.address-picker')

                    {{-- ========================= --}}
                    {{-- STATUS PKS --}}
                    {{-- ========================= --}}

                    <div class="form-group-modern mt-3">

                        <label class="status-title">
                            Status PKS <span class="text-danger">*</span>
                        </label>

                        <div class="status-card-group">

                            <label class="status-card status-belum active">

                                <input
                                    type="radio"
                                    name="pks_status"
                                    value="Belum"
                                    checked>

                                <span class="status-circle"></span>

                                <div class="status-content">

                                    <strong>Belum PKS</strong>

                                    <small>Tenant belum menandatangani PKS.</small>

                                </div>

                            </label>

                            <label class="status-card status-sudah">

                                <input
                                    type="radio"
                                    name="pks_status"
                                    value="Sudah">

                                <span class="status-circle"></span>

                                <div class="status-content">

                                    <strong>Sudah PKS</strong>

                                    <small>Tenant sudah menandatangani PKS.</small>

                                </div>

                            </label>

                        </div>

                    </div>
                </div>

            </div>

        </div>

        {{-- ========================= --}}
        {{-- RIGHT COLUMN --}}
        {{-- ========================= --}}
        <div class="right-column">

            {{-- INFORMASI PKS --}}
            <div class="form-card fixed-card">
                {{-- ========================= --}}
                {{-- INFORMASI PKS --}}
                {{-- ========================= --}}

                <div class="form-section section-disabled" id="pksSection">

                    <div class="card-title-modern">

                        <i class="bi bi-file-earmark-check"></i>

                        <div>

                            <h5>Informasi PKS</h5>

                            <p class="section-description">
                                Informasi terkait Perjanjian Kerja Sama.
                            </p>

                        </div>

                    </div>

                    <div class="section-alert" id="pksAlert">

                        <div class="alert-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>

                        <div class="alert-content">

                            <strong>Bagian ini akan aktif setelah Status PKS diubah menjadi "Sudah PKS".</strong>

                            <span>
                                Silakan lengkapi informasi PKS tenant setelah proses penandatanganan selesai.
                            </span>

                        </div>

                    </div>

                    <div class="form-grid disabled-content">

                        {{-- Nomor PKS --}}
                        <div class="form-group-modern">

                            <label>Nomor PKS</label>

                            <input
                                type="text"
                                name="pks_number"
                                class="modern-input">

                        </div>

                        {{-- Tanggal PKS --}}
                        <div class="form-group-modern">

                            <label>Tanggal PKS</label>

                            <input
                                type="date"
                                name="tanggal_pks"
                                class="modern-input">

                        </div>

                        {{-- Mulai Kontrak --}}
                        <div class="form-group-modern">

                            <label>Tanggal Mulai Kontrak</label>

                            <input
                                type="date"
                                name="contract_start"
                                class="modern-input">

                        </div>

                        {{-- Berakhir Kontrak --}}
                        <div class="form-group-modern">

                            <label>Tanggal Berakhir Kontrak</label>

                            <input
                                type="date"
                                name="contract_end"
                                class="modern-input">

                        </div>

                    </div> {{-- form-grid --}}

                </div> {{-- form-section --}}
            </div> {{-- form-card --}}

            {{-- ========================= --}}
            {{-- INFORMASI DATA CENTER --}}
            {{-- ========================= --}}

                <div class="form-card fixed-card">

                    <div class="form-section section-disabled" id="dataCenterSection">

                       <div class="card-title-modern">

                            <i class="bi bi-hdd-stack"></i>

                            <div>

                                <h5>Informasi Data Center</h5>

                                <p class="section-description">
                                    Informasi penempatan tenant.
                                </p>

                            </div>

                        </div>
                        <div class="section-alert" id="dcAlert">

                            <div class="alert-icon">

                                <i class="bi bi-info-circle-fill"></i>

                            </div>

                            <div class="alert-body">

                                <div class="alert-content">

                                    <strong>Bagian ini akan aktif setelah Status PKS diubah menjadi "Sudah PKS".</strong>

                                    <span>
                                        Silakan lengkapi informasi penempatan tenant.
                                    </span>

                                </div>
                            </div>
                        </div>

                        <div class="form-grid disabled-content">

                            {{-- Lokasi Penempatan --}}
                            <div class="form-group-modern">

                                <label>Lokasi Penempatan</label>

                                <select
                                    name="room_name"
                                    class="modern-input">

                                    <option value="">Pilih Lokasi Penempatan</option>

                                    <option>Kalimantan</option>
                                    <option>Jawa</option>
                                    <option>Sulawesi</option>
                                    <option>Maluku</option>
                                    <option>Papua</option>
                                    <option>Bali</option>
                                    <option>Nusantara</option>

                                </select>

                            </div>

                            {{-- Jenis Layanan --}}
                            <div class="form-group-modern">

                                <label>Jenis Layanan</label>

                                <select
                                    name="service_type"
                                    class="modern-input">

                                    <option value="">Pilih Jenis Layanan</option>

                                    <option>Colocation</option>
                                    <option>VPS</option>

                                </select>

                            </div>

                            {{-- Nomor Rack --}}
                            <div class="form-group-modern">

                                <label>Nomor Rack</label>

                                <input
                                    type="text"
                                    name="rack_number"
                                    class="modern-input"
                                    placeholder="Contoh: A01">

                            </div>

                            {{-- Nilai Abonemen --}}
                            <div class="form-group-modern">

                                <label>Nilai Abonemen</label>

                                <small class="text-muted mb-1">

                                    Contoh: Rp 200.000.000

                                </small>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        Rp

                                    </span>

                                    <input
                                        type="text"
                                        id="nilai_abonemen"
                                        name="nilai_abonemen"
                                        class="modern-input"
                                        placeholder="200.000.000">

                                </div>

                            </div>

                        </div> {{-- form-grid --}}

                    </div> {{-- form-section --}}
                    {{-- ========================= --}}
                    {{-- CATATAN --}}
                    {{-- ========================= --}}

                    <div class="card-title-modern">

                        <i class="bi bi-journal-text"></i>

                        <div>

                            <h5>Catatan</h5>

                            <p class="section-description">
                                Tambahkan informasi tambahan apabila diperlukan.
                            </p>

                        </div>

                    </div>

                    <textarea
                        name="notes"
                        class="modern-textarea"
                        rows="4"
                        placeholder="Contoh: Tenant akan melakukan instalasi perangkat pada minggu pertama bulan depan...">{{ old('notes') }}</textarea>
                    
                </div> {{-- form-card --}}

        </div> {{-- right-column --}}

    </div> {{-- tenant-create-grid --}}



    {{-- DOKUMEN --}}
    <div class="document-card">

        <div class="document-header">

            <h4>Dokumen Tenant</h4>

            <p>
                Format PDF maksimal 10 MB.
            </p>

        </div>

        {{-- ========================= --}}
        {{-- A. PKS --}}
        {{-- ========================= --}}

        <div class="document-group">
            <div class="document-group-title">

                <div class="group-icon">

                    <i class="bi bi-folder2-open"></i>

                </div>

                <div>

                    <span class="group-code">A. Perjanjian Kerjasama (PKS) / Memorandum of Understanding (MoU)</span>

                </div>

            </div>

            @include('tenant.components.upload-item',[
                'label'=>'Dokumen PKS / MoU',
                'name'=>'pks_document'
            ])

        </div>

        {{-- ========================= --}}
        {{-- B. LEGALIITAS --}}
        {{-- ========================= --}}

        <div class="document-group">

            <div class="document-group-title">

                <div class="group-icon">

                    <i class="bi bi-folder2-open"></i>

                </div>

                <div>

                    <span class="group-code">B. Legalitas Perusahaan</span>

                </div>

            </div>

            @include('tenant.components.upload-item',[
                'label'=>'Dokumen Akta Perusahaan',
                'name'=>'akta_document'
            ])

            @include('tenant.components.upload-item',[
                'label'=>'Dokumen SK Menteri Hukum',
                'name'=>'sk_document'
            ])

            @include('tenant.components.upload-item',[
                'label'=>'Dokumen NPWP (Nomor Pokok Wajib Pajak) ',
                'name'=>'npwp_document'
            ])

            @include('tenant.components.upload-item',[
                'label'=>'Dokumen NIB (Nomor Induk Berusaha)',
                'name'=>'nib_document'
            ])

            @include('tenant.components.upload-item',[
                'label'=>'Dokumen KTP Direktur',
                'name'=>'ktp_document'
            ])

            @include('tenant.components.upload-item',[
                'label'=>'Dokumen Perizinan Lainnya',
                'name'=>'izin_document'
            ])

        </div>

        {{-- ========================= --}}
        {{-- C. PROFILE --}}
        {{-- ========================= --}}

        <div class="document-group">
            <div class="document-group-title">

                <div class="group-icon">

                    <i class="bi bi-folder2-open"></i>

                </div>

                <div>

                    <span class="group-code">C. Profile Perusahaan</span>

                </div>

            </div>

            @include('tenant.components.upload-item',[
                'label'=>'Dokumen Profile Perusahaan',
                'name'=>'profile_document'
            ])

        </div>

    </div>
    {{-- FOOTER --}}
    <div class="tenant-footer">

        {{--
            Tombol "Simpan Tenant" dengan ikon bi-floppy, konsisten
            dengan tombol "Simpan Perubahan" di halaman Edit Tenant.
        --}}
        <button class="btn-save">
        
            <span class="btn-icon-chip">
                <i class="bi bi-floppy"></i>
            </span>
        
            Simpan Tenant
        
        </button>

    </div>

</div>

</form>
@endsection
@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // ==========================
    // STATUS PKS
    // ==========================

    const radios = document.querySelectorAll('input[name="pks_status"]');

    const pksSection = document.getElementById('pksSection');
    const dataCenterSection = document.getElementById('dataCenterSection');

    const pksAlert = document.getElementById('pksAlert');
    const dcAlert = document.getElementById('dcAlert');

    function togglePKS(){

        const status = document.querySelector('input[name="pks_status"]:checked').value;
        document.querySelectorAll('.status-card').forEach(function(card){
            card.classList.remove('active');
        });

        document
        .querySelector('input[name="pks_status"]:checked')
        .closest('.status-card')
        .classList.add('active');

        const disabled = status !== 'Sudah';

        [pksSection, dataCenterSection].forEach(section=>{

            section.classList.toggle('section-disabled', disabled);

            section.querySelectorAll('input,select,textarea').forEach(function(el){

                el.disabled = disabled;

            });

        });

        if (pksAlert) {
        pksAlert.style.display = disabled ? 'flex' : 'none';
        }

        if (dcAlert) {
        dcAlert.style.display = disabled ? 'flex' : 'none';
        }

    }

    radios.forEach(function(radio){

        radio.addEventListener('change', togglePKS);

    });

    togglePKS();

    // ==========================
    // FORMAT RUPIAH
    // ==========================

    const abonemen = document.getElementById('nilai_abonemen');

    if (abonemen) {

        abonemen.addEventListener('input', function () {

            let angka = this.value.replace(/\D/g, '');

            this.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

        });

    }

    // ==========================
    // PREVIEW FOTO
    // ==========================

    const input = document.getElementById('tenant_photo');
    const photoArea = document.getElementById('photoPreview');
    const preview = document.getElementById('previewImage');
    const placeholder = document.getElementById('photoPlaceholder');

    if (photoArea && input) {

        // Klik area upload
        photoArea.addEventListener('click', function () {

            input.click();

        });

        // Preview gambar
        input.addEventListener('change', function (e) {

            const file = e.target.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function (event) {

                preview.src = event.target.result;

                preview.style.display = "block";

                placeholder.style.display = "none";

            };

            reader.readAsDataURL(file);

        });

    }
    // ==========================
    // PREVIEW DOKUMEN
    // ==========================
    [
        'pks_document',
        'akta_document',
        'sk_document',
        'npwp_document',
        'nib_document',
        'ktp_document',
        'izin_document',
        'profile_document'
    ].forEach(function(id){

        const input=document.getElementById(id);

        if(!input) return;

        input.addEventListener('change',function(){

            if(!this.files.length) return;

            const file=this.files[0];

            // nama file
            const text=document.getElementById(id+'-text');

            if(text){

                const empty=document.getElementById(id+'-empty');

                text.innerHTML=file.name;

                text.href=URL.createObjectURL(file);

                text.target="_blank";

                text.style.display="inline-block";

                text.title=file.name;

                if(empty){

                    empty.style.display="none";

                }

                text.classList.remove('text-muted');

                text.classList.add('document-link');

            }

            // icon
            const icon=document.getElementById(id+'-icon');

            if(icon){

                icon.classList.remove('empty');

                icon.classList.add('uploaded');

                icon.innerHTML='<i class="bi bi-file-earmark-pdf-fill"></i>';

            }

            // tombol
            const button=document.getElementById(id+'-button');

            if(button){

                button.classList.remove('upload');

                button.classList.add('replace');

                button.innerHTML=`
                    <i class="bi bi-arrow-repeat"></i>
                    Replace File
                `;

            }

        });

    });

});
</script>

@endpush