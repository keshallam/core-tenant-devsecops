<div class="upload-row">

    <div class="upload-box">

        <div class="upload-left">

            <!-- ICON -->
            <div class="upload-icon empty" id="{{ $name }}-icon">

                <i class="bi bi-cloud-arrow-up"></i>

            </div>

            <div class="upload-info">

                <strong>{{ $label }}</strong>

                <!-- NAMA FILE -->
                <a
                    id="{{ $name }}-text"
                    href="#"
                    class="document-link"
                    style="display:none;"
                    target="_blank">

                </a>

                <small
                    id="{{ $name }}-empty"
                    class="text-muted">

                    Belum ada file

                </small>

            </div>

        </div>

        <div class="upload-right">

            <input
                type="file"
                id="{{ $name }}"
                name="{{ $name }}"
                accept=".pdf"
                hidden>

            <!-- BUTTON -->
            <button
                id="{{ $name }}-button"
                type="button"
                class="btn-upload-outline upload"
                onclick="document.getElementById('{{ $name }}').click()">

                <i class="bi bi-upload"></i>

                <span>Upload File</span>

            </button>

        </div>

    </div>

</div>