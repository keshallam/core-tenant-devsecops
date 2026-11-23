{{--
    ============================================================
    Taruh file ini di: resources/views/user-management/index.blade.php
    (buat folder "user-management" kalau belum ada)

    Menggunakan class CSS yang SUDAH ADA di dashboard.css / designsystem.css
    kamu untuk struktur besar (tenant-card, modern-table, status-badge,
    export-overlay/export-modal untuk shell popup). Elemen baru yang
    ditambahkan (tombol, input, toggle role, dll) memakai class dengan
    prefix "um-" dan CSS-nya sudah disertakan langsung di file ini (lihat
    <style> di bawah) supaya tampilannya konsisten walau tidak menambah
    file CSS baru.
    ============================================================
--}}

@extends('layouts.app')

@section('title', 'Management User')

@section('content')

<style>
    /* ============ Tombol "Tambah User" — minimalis, bukan pill biru terang ============ */
    .um-btn-add{
        display:inline-flex;
        align-items:center;
        gap:6px;
        height:34px;
        padding:0 14px;
        background:#111827;
        color:#fff;
        border:none;
        border-radius:8px;
        font-size:13px;
        font-weight:600;
        letter-spacing:.1px;
        cursor:pointer;
        transition:background .15s ease, transform .1s ease;
    }
    .um-btn-add:hover{ background:#1F2937; }
    .um-btn-add:active{ transform:scale(.97); }
    .um-btn-add i{ font-size:12px; }

    /* ============ Tombol aksi di tabel ============ */
    .um-actions{ display:flex; gap:6px; justify-content:center; }
    .um-action-btn{
        width:30px;
        height:30px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        border:1px solid #E5E7EB;
        background:#fff;
        border-radius:8px;
        color:#475569;
        cursor:pointer;
        transition:all .15s ease;
        font-size:13px;
        padding:0;
    }
    .um-action-btn:hover{ background:#F1F5F9; color:#0F172A; border-color:#CBD5E1; }
    .um-action-btn.um-action-danger:hover{ background:#FEF2F2; color:#DC2626; border-color:#FCA5A5; }

    /* ============ Modal shell — dipaksa flex-column supaya footer tidak pernah keluar card ============ */
    #userModalOverlay .export-modal{
        display:flex;
        flex-direction:column;
        width:100%;
        max-width:420px;
        max-height:88vh;
        overflow:hidden;
        border-radius:16px;
    }
    /* Header/body/footer sebenarnya ada DI DALAM <form>, bukan anak
       langsung .export-modal — jadi <form>-nya sendiri yang harus jadi
       flex container. min-height:0 wajib ada, kalau tidak flexbox akan
       memaksa tinggi mengikuti konten (overflow-y:auto jadi tidak
       pernah aktif dan konten malah ke-clip, bukan discroll). */
    #userModalOverlay .export-modal > form{
        display:flex;
        flex-direction:column;
        min-height:0;
        overflow:hidden;
    }
    #userModalOverlay .export-header{
        padding:20px 22px 14px;
        border-bottom:1px solid #F1F5F9;
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        flex:0 0 auto;
    }
    #userModalOverlay .export-header h3{
        margin:0 0 2px;
        font-size:16px;
        font-weight:700;
        color:#0F172A;
    }
    #userModalOverlay .export-header p{
        margin:0;
        font-size:12px;
        color:#94A3B8;
    }
    #userModalOverlay .export-close{
        width:28px;height:28px;border:none;background:#F8FAFC;border-radius:8px;
        display:flex;align-items:center;justify-content:center;color:#64748B;cursor:pointer;
        flex:0 0 auto;
    }
    #userModalOverlay .export-close:hover{ background:#F1F5F9; color:#0F172A; }
    #userModalOverlay .export-body{
        padding:18px 22px;
        overflow-y:auto;
        flex:1 1 auto;
        min-height:0;
    }
    #userModalOverlay .export-footer{
        padding:16px 22px;
        border-top:1px solid #F1F5F9;
        display:flex;
        justify-content:flex-end;
        flex:0 0 auto;
    }

    /* ============ Input & label ============ */
    .um-field label{
        display:block;
        font-size:12.5px;
        font-weight:600;
        color:#334155;
        margin-bottom:6px;
    }
    .um-input{
        width:100%;
        height:38px;
        padding:0 12px;
        border:1px solid #E2E8F0;
        border-radius:10px;
        font-size:13px;
        color:#0F172A;
        background:#fff;
        transition:border-color .15s ease, box-shadow .15s ease;
    }
    .um-input:focus{
        outline:none;
        border-color:#2563EB;
        box-shadow:0 0 0 3px rgba(37,99,235,.12);
    }
    .um-hint{ display:block; margin-top:5px; font-size:10.5px; color:#94A3B8; }

    /* ============ Password baru + toggle mata ============ */
    .um-password-wrap{ position:relative; }
    .um-password-wrap .um-input{ padding-right:38px; }
    .um-eye-toggle{
        position:absolute;
        right:6px; top:50%; transform:translateY(-50%);
        width:26px;height:26px;border:none;background:transparent;
        color:#94A3B8; cursor:pointer; display:flex; align-items:center; justify-content:center;
    }
    .um-eye-toggle:hover{ color:#475569; }

    /* ============ Password saat ini — read-only reference ============ */
    .um-current-password{
        display:flex;
        align-items:center;
        gap:8px;
        background:#F1F5F9;
        border:1px solid #E2E8F0;
        border-radius:10px;
        padding:0 10px;
        height:38px;
    }
    .um-current-password .um-lock-icon{
        color:#94A3B8;
        font-size:13px;
        flex:0 0 auto;
    }
    .um-current-password input{
        flex:1;
        border:none;
        background:transparent;
        font-family:'SFMono-Regular',Consolas,'Liberation Mono',Menlo,monospace;
        font-size:13px;
        letter-spacing:.4px;
        color:#334155;
        outline:none;
        cursor:not-allowed;
    }
    .um-copy-btn{
        border:none;background:transparent;color:#94A3B8;cursor:pointer;
        width:24px;height:24px;display:flex;align-items:center;justify-content:center;
        flex:0 0 auto;
    }
    .um-copy-btn:hover{ color:#2563EB; }

    /* ============ Role — segmented toggle ============ */
    .um-role-toggle{
        display:flex;
        background:#F1F5F9;
        border-radius:10px;
        padding:3px;
        gap:3px;
    }
    .um-role-btn{
        flex:1;
        border:none;
        background:transparent;
        padding:8px 0;
        font-size:12.5px;
        font-weight:600;
        color:#64748B;
        border-radius:8px;
        cursor:pointer;
        transition:all .15s ease;
    }
    .um-role-btn.active{
        background:#fff;
        color:#0F172A;
        box-shadow:0 1px 3px rgba(15,23,42,.12);
    }
    .um-role-btn:not(.active):hover{ color:#334155; }

    /* ============ Tombol Simpan ============ */
    .um-btn-save{
        height:38px;
        padding:0 20px;
        background:#2563EB;
        color:#fff;
        border:none;
        border-radius:10px;
        font-size:13px;
        font-weight:600;
        display:inline-flex;
        align-items:center;
        gap:6px;
        cursor:pointer;
        transition:background .15s ease;
    }
    .um-btn-save:hover{ background:#1D4ED8; }
</style>

<div class="tenant-card" style="margin-top:16px;">

    <div class="tenant-card-header">

        <div class="tenant-title">
            <h3>Management User</h3>
        </div>

        <div class="tenant-tools">
            <button type="button" id="btnAddUser" class="um-btn-add">
                <i class="bi bi-plus-lg"></i>
                Tambah User
            </button>
        </div>

    </div>

    @if(session('success'))
        <div style="margin:0 14px 12px;padding:10px 14px;border-radius:10px;background:#DCFCE7;color:#15803D;font-size:12px;font-weight:600;">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="margin:0 14px 12px;padding:10px 14px;border-radius:10px;background:#FEE2E2;color:#DC2626;font-size:12px;font-weight:600;">
            <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div style="margin:0 14px 12px;padding:10px 14px;border-radius:10px;background:#FEE2E2;color:#DC2626;font-size:12px;">
            <ul style="margin:0;padding-left:16px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-wrapper">

        <table class="modern-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="text-center">{{ $users->firstItem() + $loop->index }}</td>
                        <td style="text-align:left;font-weight:600;color:#0F172A;">{{ $user->name }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="status-badge success"><span class="dot"></span> Administrator</span>
                            @else
                                <span class="status-badge warning"><span class="dot"></span> User</span>
                            @endif
                        </td>
                        <td>
                            <div class="um-actions">

                                <button
                                    type="button"
                                    class="um-action-btn btn-edit-user"
                                    title="Edit / Reset Password / Ubah Role"
                                    data-id="{{ $user->id }}"
                                    data-name="{{ $user->name }}"
                                    data-username="{{ $user->username }}"
                                    data-email="{{ $user->email }}"
                                    data-role="{{ $user->role }}"
                                    data-default-password="{{ $user->default_password }}">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                @if($user->id !== auth()->id())
                                    <form action="{{ route('user-management.destroy', $user->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?');"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="um-action-btn um-action-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:30px;text-align:center;color:#94A3B8;">
                            Belum ada akun.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

    <div class="table-footer">
        <div class="table-info">
            Menampilkan <strong>{{ $users->firstItem() ?? 0 }}</strong> - <strong>{{ $users->lastItem() ?? 0 }}</strong> dari <strong>{{ $users->total() }}</strong> akun
        </div>
        <div class="table-pagination">
            {{ $users->links() }}
        </div>
    </div>

</div>

{{-- ================= MODAL TAMBAH / EDIT USER ================= --}}
{{-- Satu modal ini menangani: Tambah User, Edit User, Reset Password
     (kosongkan field password saat edit = tidak berubah), dan Ubah Role. --}}

<div class="export-overlay" id="userModalOverlay">

    <div class="export-backdrop" id="userModalBackdrop"></div>

    <div class="export-modal">

        <form id="userForm" method="POST" action="{{ route('user-management.store') }}">
            @csrf
            <input type="hidden" name="_method" id="userFormMethod" value="POST">

            <div class="export-header">
                <div>
                    <h3 id="userModalTitle">Tambah User</h3>
                    <p>Isi data akun di bawah ini.</p>
                </div>
                <button type="button" class="export-close" id="userModalClose">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="export-body">

                <div class="um-field mb-3">
                    <label>Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="userName" class="um-input" required>
                </div>

                <div class="um-field mb-3">
                    <label>Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" id="userUsername" class="um-input" autocomplete="off" required>
                    <small class="um-hint">Tanpa spasi. Huruf, angka, strip (-), atau underscore (_) saja.</small>
                </div>

                <div class="um-field mb-3">
                    <label>Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="userEmail" class="um-input" required>
                </div>

                <div class="um-field mb-3" id="currentPasswordGroup" style="display:none;">
                    <label>Password Saat Ini</label>
                    <div class="um-current-password">
                        <i class="bi bi-lock-fill um-lock-icon"></i>
                        <input type="text" id="currentPassword" readonly>
                        <button type="button" class="um-copy-btn" id="copyCurrentPassword" title="Salin password">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                    <small class="um-hint">Password default akun ini (referensi, bukan wajib diisi).</small>
                </div>

                <div class="um-field mb-3">
                    <label>
                        Password Baru
                        <span class="text-danger" id="userPasswordRequiredMark">*</span>
                    </label>
                    <div class="um-password-wrap">
                        <input type="password" name="password" id="userPassword" class="um-input" autocomplete="new-password">
                        <button type="button" class="um-eye-toggle" id="togglePasswordVisibility" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <small class="um-hint" id="userPasswordHint">Minimal 8 karakter.</small>
                </div>

                <div class="um-field mb-3">
                    <label>Role <span class="text-danger">*</span></label>
                    <div class="um-role-toggle">
                        <button type="button" class="um-role-btn" data-value="user">User</button>
                        <button type="button" class="um-role-btn" data-value="admin">Administrator</button>
                    </div>
                    <input type="hidden" name="role" id="userRole" value="user" required>
                </div>

            </div>

            <div class="export-footer">
                <button type="submit" class="um-btn-save">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
            </div>

        </form>

    </div>

</div>

@push('scripts')
<script>
(function () {

    const overlay             = document.getElementById('userModalOverlay');
    const backdrop             = document.getElementById('userModalBackdrop');
    const closeBtn              = document.getElementById('userModalClose');
    const addBtn                 = document.getElementById('btnAddUser');
    const form                    = document.getElementById('userForm');
    const methodInput              = document.getElementById('userFormMethod');
    const modalTitle                = document.getElementById('userModalTitle');
    const nameInput                  = document.getElementById('userName');
    const usernameInput               = document.getElementById('userUsername');
    const emailInput                   = document.getElementById('userEmail');
    const passwordInput                 = document.getElementById('userPassword');
    const currentPasswordGroup           = document.getElementById('currentPasswordGroup');
    const currentPassword                 = document.getElementById('currentPassword');
    const passwordHint                     = document.getElementById('userPasswordHint');
    const passwordRequiredMark               = document.getElementById('userPasswordRequiredMark');
    const roleInput                            = document.getElementById('userRole');
    const roleButtons                           = document.querySelectorAll('.um-role-btn');
    const eyeToggle                              = document.getElementById('togglePasswordVisibility');
    const copyBtn                                 = document.getElementById('copyCurrentPassword');

    const storeUrl = "{{ route('user-management.store') }}";
    const baseUrl  = "{{ url('management-user') }}"; // sesuaikan kalau prefix URL kamu beda

    function openModal(){
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(){
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    function setRole(value){
        roleInput.value = value;
        roleButtons.forEach(function (btn) {
            btn.classList.toggle('active', btn.dataset.value === value);
        });
    }

    roleButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            setRole(this.dataset.value);
        });
    });

    if (eyeToggle) {
        eyeToggle.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            this.innerHTML = isPassword
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';
        });
    }

    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            if (!currentPassword.value) return;
            navigator.clipboard.writeText(currentPassword.value).then(function () {
                const original = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="bi bi-check2"></i>';
                setTimeout(function () { copyBtn.innerHTML = original; }, 1200);
            });
        });
    }

    function resetToCreateMode(){
        form.action = storeUrl;
        methodInput.value = 'POST';
        modalTitle.textContent = 'Tambah User';
        form.reset();

        currentPasswordGroup.style.display = 'none';
        currentPassword.value = '';

        passwordInput.type = 'password';
        if (eyeToggle) eyeToggle.innerHTML = '<i class="bi bi-eye"></i>';
        passwordInput.required = true;
        passwordHint.textContent = 'Minimal 8 karakter.';
        passwordRequiredMark.style.display = 'inline';

        setRole('user');
    }

    addBtn.addEventListener('click', function () {
        resetToCreateMode();
        openModal();
    });

    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });

    document.querySelectorAll('.btn-edit-user').forEach(function (btn) {

        btn.addEventListener('click', function () {

            const id             = this.dataset.id;
            const name           = this.dataset.name;
            const username       = this.dataset.username;
            const email          = this.dataset.email;
            const role           = this.dataset.role;
            const defaultPassword = this.dataset.defaultPassword;

            form.action = baseUrl + '/' + id;
            methodInput.value = 'PUT';
            modalTitle.textContent = 'Edit User';

            nameInput.value     = name;
            usernameInput.value = username;
            emailInput.value    = email;
            setRole(role);

            currentPasswordGroup.style.display = 'block';
            currentPassword.value = defaultPassword && defaultPassword.length
                ? defaultPassword
                : 'Tidak tersedia';

            passwordInput.value = '';
            passwordInput.type = 'password';
            if (eyeToggle) eyeToggle.innerHTML = '<i class="bi bi-eye"></i>';

            passwordInput.required = false;
            passwordHint.textContent = 'Kosongkan jika tidak ingin mengubah password.';
            passwordRequiredMark.style.display = 'none';

            openModal();

        });

    });

})();
</script>
@endpush

@endsection