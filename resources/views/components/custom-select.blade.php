{{--
    ====================================================================
    KOMPONEN: custom-select.blade.php
    ====================================================================
    LOKASI FILE INI HARUS PERSIS: resources/views/components/custom-select.blade.php

    Dropdown pengganti <select> native, tampilan bisa didesain penuh
    (sesuai design system project — radius, shadow, hover, dsb),
    TAPI tetap kompatibel 100% dengan JS filter yang sudah ada di
    project kamu (dashSearchInput, userLocationFilter, dst).

    Caranya: komponen ini tetap merender <select> ASLI di baliknya
    (disembunyikan), lalu menampilkan tombol + panel custom di atasnya.
    Saat user klik salah satu opsi custom, JS akan:
      1. Set value ke <select> asli
      2. Trigger event 'change' ke <select> asli
    Jadi semua script lama (yang listen ke event 'change' pada select)
    tetap jalan tanpa perlu diubah sama sekali.

    ====================================================================
    CARA PAKAI (di file .blade.php manapun)
    ====================================================================

    @include('components.custom-select', [
        'id'          => 'userLocationFilter',   // WAJIB SAMA dengan id lama, supaya JS lama tetap nemu elemen-nya
        'name'        => 'room_name',            // name attribute untuk <select> (dipakai kalau di-submit lewat <form>)
        'placeholder' => 'Semua Lokasi',
        'options'     => $locationOptions,       // array/collection: ['Bali' => 'Bali', 'Jawa' => 'Jawa', ...]
        'selected'    => request('room_name'),   // (opsional) value yang sedang aktif, misal dari query string
    ])
--}}

@php
    // Normalisasi options: terima collection/array biasa ATAU array asosiatif
    $normalizedOptions = collect($options ?? [])->mapWithKeys(function ($item, $key) {
        // Kalau array asosiatif (value => label) sudah dari controller
        if (is_string($key) && !is_int($key)) {
            return [$key => $item];
        }
        // Kalau cuma list biasa (value dan label sama)
        return [$item => $item];
    });

    $currentValue = old($name, $selected ?? request($name, ''));
@endphp

<div class="custom-select" data-name="{{ $name }}">

    <button type="button" class="custom-select-trigger" id="{{ $id }}Trigger">
        <span class="custom-select-value">{{ $placeholder }}</span>
        <i class="bi bi-chevron-down"></i>
    </button>

    <div class="custom-select-panel" id="{{ $id }}Panel">

        <div class="custom-select-option" data-value="">
            {{ $placeholder }}
        </div>

        @foreach($normalizedOptions as $value => $label)
            <div class="custom-select-option" data-value="{{ $value }}">
                {{ $label }}
            </div>
        @endforeach

    </div>

    {{-- Select asli, disembunyikan secara visual saja (bukan display:none)
         supaya tetap bisa dibaca/di-submit oleh form & JS lama --}}
    <select name="{{ $name }}" id="{{ $id }}" class="custom-select-native" tabindex="-1" aria-hidden="true">

        <option value="">{{ $placeholder }}</option>

        @foreach($normalizedOptions as $value => $label)
            <option value="{{ $value }}" {{ (string) $currentValue === (string) $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach

    </select>

</div>
