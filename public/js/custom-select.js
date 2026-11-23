/* ====================================================================
   CUSTOM SELECT — JS
   ====================================================================
   LOKASI FILE INI HARUS PERSIS: public/js/custom-select.js

   Cukup include file ini SEKALI di layout utama kamu (misal
   resources/views/layouts/app.blade.php dan layouts/user.blade.php),
   dia otomatis menginisialisasi SEMUA elemen .custom-select yang ada
   di halaman manapun — tidak perlu inisialisasi manual per halaman.

   Taruh sebelum </body>:
   <script src="{{ asset('js/custom-select.js') }}"></script>
==================================================================== */

document.addEventListener('DOMContentLoaded', function () {

    function closeAllPanels(exceptPanel) {

        document.querySelectorAll('.custom-select-panel.show').forEach(function (panel) {
            if (panel !== exceptPanel) {
                panel.classList.remove('show');
            }
        });

        document.querySelectorAll('.custom-select-trigger.active').forEach(function (trigger) {
            const panel = trigger.parentElement.querySelector('.custom-select-panel');
            if (panel !== exceptPanel) {
                trigger.classList.remove('active');
            }
        });

    }

    document.querySelectorAll('.custom-select').forEach(function (wrapper) {

        const trigger = wrapper.querySelector('.custom-select-trigger');
        const panel = wrapper.querySelector('.custom-select-panel');
        const nativeSelect = wrapper.querySelector('.custom-select-native');
        const valueText = wrapper.querySelector('.custom-select-value');
        const options = wrapper.querySelectorAll('.custom-select-option');

        if (!trigger || !panel || !nativeSelect || !valueText) return;

        // Sinkronkan tampilan tombol + opsi "selected" berdasarkan
        // value <select> asli saat ini (misal dari old()/request()).
        function syncFromNative() {

            const currentValue = nativeSelect.value;
            let matchedLabel = null;

            options.forEach(function (opt) {

                if (opt.dataset.value === currentValue) {
                    opt.classList.add('selected');
                    matchedLabel = opt.textContent.trim();
                } else {
                    opt.classList.remove('selected');
                }

            });

            valueText.textContent = matchedLabel || valueText.dataset.placeholder || valueText.textContent;

            wrapper.classList.toggle('has-value', !!currentValue);

        }

        // Simpan placeholder asli sekali di awal
        valueText.dataset.placeholder = valueText.textContent.trim();

        syncFromNative();

        // Buka / tutup panel
        trigger.addEventListener('click', function (e) {

            e.stopPropagation();

            const isOpen = panel.classList.contains('show');

            closeAllPanels(isOpen ? null : panel);

            if (isOpen) {
                panel.classList.remove('show');
                trigger.classList.remove('active');
            } else {
                panel.classList.add('show');
                trigger.classList.add('active');
            }

        });

        // Klik salah satu opsi
        options.forEach(function (opt) {

            opt.addEventListener('click', function () {

                nativeSelect.value = opt.dataset.value;

                // Trigger event 'change' ke <select> asli, supaya semua
                // script filter yang SUDAH ADA di project (yang listen
                // via addEventListener('change', ...)) tetap jalan
                // TANPA perlu diubah sama sekali.
                nativeSelect.dispatchEvent(new Event('change', { bubbles: true }));

                syncFromNative();

                panel.classList.remove('show');
                trigger.classList.remove('active');

            });

        });

        // Dukungan keyboard dasar: Enter/Space buka panel, Escape tutup
        trigger.addEventListener('keydown', function (e) {

            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                trigger.click();
            }

            if (e.key === 'Escape') {
                panel.classList.remove('show');
                trigger.classList.remove('active');
            }

        });

    });

    // Klik di luar dropdown manapun -> tutup semua panel yang terbuka
    document.addEventListener('click', function () {
        closeAllPanels(null);
    });

});
