@extends('layouts.app')

@section('title', 'Edit Tenant')
@section('content')

<form action="{{ route('tenant.update',$tenant->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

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

            <h2>Edit Tenant</h2>

            <p>

                Dashboard

                <i class="bi bi-chevron-right"></i>

                Data Tenant

                <i class="bi bi-chevron-right"></i>

                Edit Tenant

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

                    @if($tenant->tenant_photo)

                        <img
                            id="previewImage"
                            class="preview-image"
                            src="{{ asset('storage/'.$tenant->tenant_photo) }}">

                        <div
                            class="photo-placeholder"
                            id="photoPlaceholder"
                            style="display:none;">

                            <i class="bi bi-cloud-arrow-up"></i>

                            <h6>Click to Upload Photo</h6>

                            <small>
                                JPG / PNG • Maks. 2 MB
                            </small>

                        </div>

                    @else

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

                    @endif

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
                                value="{{ old('tenant_name', $tenant->tenant_name) }}"
                                placeholder="Masukkan nama tenant">
                        </div>

                        <div class="form-group-modern">
                            <label>Instansi <span class="text-danger">*</span></label>

                            <select
                                name="institution"
                                class="modern-input">

                                <option value="">Pilih Instansi</option>

                                @foreach(['Pemerintahan','BUMN','BUMD','Swasta'] as $inst)

                                    <option
                                        value="{{ $inst }}"
                                        {{ old('institution',$tenant->institution)==$inst ? 'selected' : '' }}>

                                        {{ $inst }}

                                    </option>

                                @endforeach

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
                                value="{{ old('pic_name',$tenant->pic_name) }}"
                                placeholder="Masukkan nama PIC">

                        </div>

                        <div class="form-group-modern">

                            <label>No HP PIC <span class="text-danger">*</span></label>

                            <input
                                type="text"
                                name="pic_phone"
                                class="modern-input"
                                value="{{ old('pic_phone',$tenant->pic_phone) }}"
                                placeholder="08xxxxxxxxxx">

                        </div>

                    </div>

                    {{-- ========================= --}}
                    {{-- ALAMAT --}}
                    {{-- UPDATED: textarea biasa diganti komponen --}}
                    {{-- address-picker (autocomplete LocationIQ + mini map), --}}
                    {{-- di-prefill dari alamat & koordinat tenant yang sudah ada --}}
                    {{-- ========================= --}}

                    @include('tenant.components.address-picker', [
                        'alamatValue' => old('alamat', $tenant->alamat),
                        'latValue'    => old('latitude', $tenant->latitude),
                        'lngValue'    => old('longitude', $tenant->longitude),
                    ])

                    {{-- ========================= --}}
                    {{-- STATUS PKS --}}
                    {{-- ========================= --}}

                    <div class="form-group-modern mt-3">

                        <label class="status-title">
                            Status PKS <span class="text-danger">*</span>
                        </label>

                        <div class="status-card-group">

                            <label class="status-card status-belum {{ old('pks_status',$tenant->pks_status) != 'Sudah' ? 'active' : '' }}">

                                <input
                                    type="radio"
                                    name="pks_status"
                                    value="Belum"
                                    {{ old('pks_status',$tenant->pks_status) != 'Sudah' ? 'checked' : '' }}>

                                <span class="status-circle"></span>

                                <div class="status-content">

                                    <strong>Belum PKS</strong>

                                    <small>Tenant belum menandatangani PKS.</small>

                                </div>

                            </label>

                            <label class="status-card status-sudah {{ old('pks_status',$tenant->pks_status) == 'Sudah' ? 'active' : '' }}">

                                <input
                                    type="radio"
                                    name="pks_status"
                                    value="Sudah"
                                    {{ old('pks_status',$tenant->pks_status) == 'Sudah' ? 'checked' : '' }}>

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

                <div class="form-section" id="pksSection">

                    <div class="card-title-modern">

                        <i class="bi bi-file-earmark-check"></i>

                        <div>

                            <h5>Informasi PKS</h5>

                            <p class="section-description">
                                Informasi terkait Perjanjian Kerja Sama.
                            </p>

                        </div>

                    </div>

                    <div class="section-alert" id="pksAlert" style="display:none;">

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
                                class="modern-input"
                                value="{{ old('pks_number',$tenant->pks_number) }}">

                        </div>

                        {{-- Tanggal PKS --}}
                        <div class="form-group-modern">

                            <label>Tanggal PKS</label>

                            <input
                                type="date"
                                name="tanggal_pks"
                                class="modern-input"
                                value="{{ old('tanggal_pks',$tenant->tanggal_pks) }}">

                        </div>

                        {{-- Mulai Kontrak --}}
                        <div class="form-group-modern">

                            <label>Tanggal Mulai Kontrak</label>

                            <input
                                type="date"
                                name="contract_start"
                                class="modern-input"
                                value="{{ old('contract_start',$tenant->contract_start) }}">

                        </div>

                        {{-- Berakhir Kontrak --}}
                        <div class="form-group-modern">

                            <label>Tanggal Berakhir Kontrak</label>

                            <input
                                type="date"
                                name="contract_end"
                                class="modern-input"
                                value="{{ old('contract_end',$tenant->contract_end) }}">

                        </div>

                    </div> {{-- form-grid --}}

                </div> {{-- form-section --}}
            </div> {{-- form-card --}}

            {{-- ========================= --}}
            {{-- INFORMASI DATA CENTER --}}
            {{-- ========================= --}}

            <div class="form-card fixed-card">

                <div class="form-section" id="dataCenterSection">

                    <div class="card-title-modern">

                        <i class="bi bi-hdd-stack"></i>

                        <div>

                            <h5>Informasi Data Center</h5>

                            <p class="section-description">
                                Informasi penempatan tenant.
                            </p>

                        </div>

                    </div>

                    <div class="section-alert" id="dcAlert" style="display:none;">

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

                                @foreach([
                                    'Kalimantan',
                                    'Jawa',
                                    'Sulawesi',
                                    'Maluku',
                                    'Papua',
                                    'Bali',
                                    'Nusantara'
                                ] as $room)

                                    <option
                                        value="{{ $room }}"
                                        {{ old('room_name',$tenant->room_name)==$room ? 'selected' : '' }}>

                                        {{ $room }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Jenis Layanan --}}
                        <div class="form-group-modern">

                            <label>Jenis Layanan</label>

                            <select
                                name="service_type"
                                class="modern-input">

                                <option value="">Pilih Jenis Layanan</option>

                                <option value="Colocation"
                                    {{ old('service_type',$tenant->service_type)=='Colocation' ? 'selected' : '' }}>
                                    Colocation
                                </option>

                                <option value="VPS"
                                    {{ old('service_type',$tenant->service_type)=='VPS' ? 'selected' : '' }}>
                                    VPS
                                </option>

                            </select>

                        </div>

                        {{-- Nomor Rack --}}
                        <div class="form-group-modern">

                            <label>Nomor Rack</label>

                            <input
                                type="text"
                                name="rack_number"
                                class="modern-input"
                                value="{{ old('rack_number',$tenant->rack_number) }}"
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
                                    value="{{ old('nilai_abonemen',$tenant->nilai_abonemen) }}"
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
                    placeholder="Contoh: Tenant akan melakukan instalasi perangkat pada minggu pertama bulan depan...">{{ old('notes',$tenant->notes) }}</textarea>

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

            @include('tenant.components.edit-upload-item',[
                'label'=>'Dokumen PKS / MoU',
                'name'=>'pks_document',
                'type'=>'PKS / MoU',
                'tenant'=>$tenant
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

            @include('tenant.components.edit-upload-item',[
                'label'=>'Dokumen Akta Perusahaan',
                'name'=>'akta_document',
                'type'=>'Akta Perusahaan',
                'tenant'=>$tenant
            ])

            @include('tenant.components.edit-upload-item',[
                'label'=>'Dokumen SK Menteri Hukum',
                'name'=>'sk_document',
                'type'=>'SK Menteri Hukum',
                'tenant'=>$tenant
            ])

            @include('tenant.components.edit-upload-item',[
                'label'=>'Dokumen NPWP (Nomor Pokok Wajib Pajak) ',
                'name'=>'npwp_document',
                'type'=>'NPWP',
                'tenant'=>$tenant
            ])

            @include('tenant.components.edit-upload-item',[
                'label'=>'Dokumen NIB (Nomor Induk Berusaha)',
                'name'=>'nib_document',
                'type'=>'NIB',
                'tenant'=>$tenant
            ])

            @include('tenant.components.edit-upload-item',[
                'label'=>'Dokumen KTP Direktur',
                'name'=>'ktp_document',
                'type'=>'KTP Direktur',
                'tenant'=>$tenant
            ])

            @include('tenant.components.edit-upload-item',[
                'label'=>'Dokumen Perizinan Lainnya',
                'name'=>'izin_document',
                'type'=>'Perizinan Lainnya',
                'tenant'=>$tenant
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

            @include('tenant.components.edit-upload-item',[
                'label'=>'Dokumen Profile Perusahaan',
                'name'=>'profile_document',
                'type'=>'Profile Perusahaan',
                'tenant'=>$tenant
            ])

        </div>

    </div>
    {{-- FOOTER --}}
    <div class="tenant-footer">

    <button class="btn-save">
    
        <span class="btn-icon-chip">
            <i class="bi bi-floppy"></i>
        </span>
    
        Simpan Perubahan
    
    </button>

    </div>

</div>

</form>
@endsection

@push('scripts')
<link rel="stylesheet" href="{{ asset('css/tenant-create.css') }}">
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

        const checkedRadio = document.querySelector('input[name="pks_status"]:checked');

        if(!checkedRadio) return;

        const status = checkedRadio.value;

        document.querySelectorAll('.status-card').forEach(function(card){
            card.classList.remove('active');
        });

        checkedRadio.closest('.status-card').classList.add('active');

        const disabled = status !== 'Sudah';

        [pksSection, dataCenterSection].forEach(function(section){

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

        // format nilai awal (jika ada) saat halaman dimuat
        if (abonemen.value) {

            let angkaAwal = abonemen.value.replace(/\D/g, '');

            abonemen.value = angkaAwal.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

        }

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
    // NAMA FILE DOKUMEN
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

            const icon=document.getElementById(id+'-icon');
            const name=document.getElementById(id+'-filename');
            const button=document.getElementById(id+'-button');

            // ubah icon
            if(icon){

                icon.classList.remove('empty');
                icon.classList.add('uploaded');
                icon.innerHTML='<i class="bi bi-file-earmark-pdf-fill"></i>';

            }

            // ubah nama file
            if(name){

                const url = URL.createObjectURL(file);

                name.textContent = file.name;
                name.href = url;
                name.target = "_blank";
                name.title = file.name;

                name.classList.remove('text-muted');
                name.classList.add('document-link');

            }

            const iconBtn=document.getElementById(id+'-button-icon');
            const textBtn=document.getElementById(id+'-button-text');

            if(button){

                button.classList.remove('upload');
                button.classList.add('replace');

            }

            if(iconBtn){

                iconBtn.className='bi bi-arrow-repeat';

            }

            if(textBtn){

                textBtn.innerText='Replace File';

            }

        });

    });

});
</script>

@endpush