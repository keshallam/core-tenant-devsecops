@php

$document = $tenant->documents
            ->where('document_type',$type)
            ->first();

@endphp

<div class="upload-row">

    <div class="upload-box">

        <div class="upload-left">

            <div
                id="{{ $name }}-icon"
                class="upload-icon {{ $document ? 'uploaded' : 'empty' }}">

                @if($document)
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                @else
                    <i class="bi bi-cloud-arrow-up"></i>
                @endif

            </div>

            <div class="upload-info">

                <strong>{{ $label }}</strong>

                <a
                    id="{{ $name }}-filename"
                    href="{{ $document ? route('tenant.document.show', $document) : '#' }}"
                    target="_blank"
                    class="{{ $document ? 'document-link' : 'text-muted document-link' }}">

                    {{ $document ? $document->file_name : 'Belum ada file' }}

                </a>

            </div>

        </div>

        <div class="upload-action">

            <label
                id="{{ $name }}-button"
                class="btn-upload-outline {{ $document ? 'replace' : 'upload' }}">

                <i
                    id="{{ $name }}-button-icon"
                    class="bi {{ $document ? 'bi-arrow-repeat' : 'bi-upload' }}">
                </i>

                <span id="{{ $name }}-button-text">

                    {{ $document ? 'Replace File' : 'Upload File' }}

                </span>

                <input
                    id="{{ $name }}"
                    hidden
                    type="file"
                    name="{{ $name }}"
                    accept="application/pdf">

            </label>

        </div>

    </div>

</div>