{{--
    PARTIAL: Confirm Modal (generik & reusable)
    ============================================================
    Cara pakai — tinggal tambahkan atribut ini ke tag <form> yang
    submit-nya perlu dikonfirmasi dulu (hapus onclick="confirm(...)"
    / onsubmit="return confirm(...)" bawaan sebelumnya):

        <form
            action="..."
            method="POST"
            data-confirm
            data-variant="danger"                 (danger | success | warning)
            data-confirm-icon="bi-trash3"          (nama icon Bootstrap Icons, tanpa "bi ")
            data-confirm-title="Hapus Tenant?"
            data-confirm-message="Pesan detailnya di sini."
            data-confirm-button="Ya, Hapus">
            @csrf
            ...
        </form>

    JS di bawah ini otomatis mencegat submit form manapun yang
    punya atribut data-confirm, menampilkan modal sesuai data-*
    di atas, lalu benar-benar submit form itu HANYA setelah user
    klik tombol konfirmasi. Include partial ini SEKALI saja per
    halaman (di dashboard, Data Tenant, dan Recycle Bin).
--}}

@once
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/confirm-modal.css') }}">
@endpush

<div class="confirm-modal-overlay" id="confirmModalOverlay">

    <div class="confirm-modal-backdrop" id="confirmModalBackdrop"></div>

    <div class="confirm-modal-box">

        <div class="confirm-modal-icon" id="confirmModalIcon">
            <i class="bi bi-exclamation-triangle"></i>
        </div>

        <h3 class="confirm-modal-title" id="confirmModalTitle">Konfirmasi</h3>

        <p class="confirm-modal-message" id="confirmModalMessage">
            Apakah kamu yakin ingin melanjutkan?
        </p>

        <div class="confirm-modal-actions">

            <button type="button" class="confirm-modal-btn cancel" id="confirmModalCancelBtn">
                Batal
            </button>

            <button type="button" class="confirm-modal-btn confirm" id="confirmModalConfirmBtn">
                Ya, Lanjutkan
            </button>

        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const overlay     = document.getElementById('confirmModalOverlay');
    const backdrop     = document.getElementById('confirmModalBackdrop');
    const iconEl       = document.getElementById('confirmModalIcon');
    const titleEl      = document.getElementById('confirmModalTitle');
    const messageEl    = document.getElementById('confirmModalMessage');
    const confirmBtn   = document.getElementById('confirmModalConfirmBtn');
    const cancelBtn    = document.getElementById('confirmModalCancelBtn');

    let pendingForm = null;

    function openModal(form){

        pendingForm = form;

        const variant      = form.dataset.variant || 'danger';
        const icon         = form.dataset.confirmIcon || 'bi-exclamation-triangle';
        const title        = form.dataset.confirmTitle || 'Konfirmasi';
        const message      = form.dataset.confirmMessage || 'Apakah kamu yakin ingin melanjutkan?';
        const confirmLabel = form.dataset.confirmButton || 'Ya, Lanjutkan';

        iconEl.className = 'confirm-modal-icon ' + variant;
        iconEl.innerHTML = `<i class="bi ${icon}"></i>`;

        titleEl.textContent   = title;
        messageEl.textContent = message;

        confirmBtn.textContent = confirmLabel;
        confirmBtn.className = 'confirm-modal-btn confirm ' + variant;
        confirmBtn.disabled = false;

        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';

    }

    function closeModal(){

        overlay.classList.remove('show');
        document.body.style.overflow = '';
        pendingForm = null;

    }

    // Cegat submit SEMUA form yang punya atribut data-confirm,
    // di halaman manapun partial ini di-include.
    document.addEventListener('submit', function (e) {

        const form = e.target;

        if (form.matches('[data-confirm]') && !form.dataset.confirmed) {

            e.preventDefault();
            openModal(form);

        }

    });

    confirmBtn.addEventListener('click', function () {

        if (!pendingForm) return;

        const formToSubmit = pendingForm;

        confirmBtn.disabled = true;
        confirmBtn.textContent = 'Memproses...';

        // tandai supaya tidak dicegat lagi oleh listener submit di atas
        formToSubmit.dataset.confirmed = 'true';

        closeModal();

        formToSubmit.submit();

    });

    cancelBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', function (e) {

        if (e.key === 'Escape' && overlay.classList.contains('show')) {

            closeModal();

        }

    });

});
</script>
@endpush
@endonce