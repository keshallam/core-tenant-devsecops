@extends('layouts.app')

@section('title', 'Recycle Bin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/recycle.css') }}">
@endpush

@section('content_header')

<div class="recycle-page-header">

    <div>
        <h2>Recycle Bin</h2>
        <p>Tenant yang sudah dihapus, bisa dipulihkan atau dihapus permanen di sini.</p>
    </div>

    <a href="{{ route('tenant.index') }}" class="recycle-back-btn">
        <i class="bi bi-arrow-left"></i>
        Kembali
    </a>

</div>

@stop

@section('content')

<div class="recycle-card">

    <div class="recycle-card-header">

        <h5>Tenant Terhapus</h5>

        <span class="recycle-count-badge">
            <i class="bi bi-trash3"></i>
            {{ $tenants->total() }} Data
        </span>

    </div>

    @if($tenants->count())

        <div class="recycle-table-wrapper">

            <table class="recycle-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tenant</th>
                        <th>PIC</th>
                        <th>Status PKS</th>
                        <th>Dihapus Pada</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($tenants as $tenant)

                    <tr>

                        <td>{{ $tenants->firstItem() + $loop->index }}</td>

                        <td>
                            <span class="recycle-tenant-name">
                                {{ $tenant->tenant_name }}
                            </span>
                        </td>

                        <td>{{ $tenant->pic_name }}</td>

                        <td>
                            @if($tenant->pks_status == 'Sudah')
                                <span class="recycle-status success">
                                    <span class="dot"></span>
                                    Sudah PKS
                                </span>
                            @else
                                <span class="recycle-status warning">
                                    <span class="dot"></span>
                                    Belum PKS
                                </span>
                            @endif
                        </td>

                        <td>
                            {{--
                                UPDATED — FIX TIMEZONE:
                                deleted_at tersimpan dalam UTC (default Laravel).
                                Tanpa ->timezone('Asia/Jakarta'), jam yang tampil
                                adalah jam UTC mentah (selisih -7 jam dari WIB).
                                ->timezone() mengonversi ke waktu lokal WIB SAAT
                                ditampilkan saja — data di database tidak diubah.
                            --}}
                            <div class="recycle-deleted-at">
                                <strong>
                                    {{ \Carbon\Carbon::parse($tenant->deleted_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}
                                </strong>
                                <span>
                                    {{ \Carbon\Carbon::parse($tenant->deleted_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB
                                </span>
                            </div>
                        </td>

                        <td>
                            <div class="recycle-actions">

                                <form
                                    action="{{ route('tenant.restore', $tenant->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    data-confirm
                                    data-variant="success"
                                    data-confirm-icon="bi-arrow-counterclockwise"
                                    data-confirm-title="Pulihkan tenant ini?"
                                    data-confirm-message="&quot;{{ $tenant->tenant_name }}&quot; akan dikembalikan ke Data Tenant aktif."
                                    data-confirm-button="Ya, Restore">

                                    @csrf
                                    @method('PUT')

                                    <button type="submit" class="recycle-action-btn restore">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        Restore
                                    </button>

                                </form>

                                <form
                                    action="{{ route('tenant.forceDelete', $tenant->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    data-confirm
                                    data-variant="danger"
                                    data-confirm-icon="bi-exclamation-triangle"
                                    data-confirm-title="Hapus permanen?"
                                    data-confirm-message="&quot;{{ $tenant->tenant_name }}&quot; akan dihapus permanen dan TIDAK BISA dikembalikan lagi."
                                    data-confirm-button="Ya, Hapus Permanen">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="recycle-action-btn delete">
                                        <i class="bi bi-trash3"></i>
                                        Hapus Permanen
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

        @if($tenants->hasPages())

            <div class="recycle-card-header" style="border-top:1px solid #EEF2F7; border-bottom:none;">
                {{ $tenants->links() }}
            </div>

        @endif

    @else

        <div class="recycle-empty">

            <div class="recycle-empty-icon">
                <i class="bi bi-trash3"></i>
            </div>

            <h6>Recycle Bin kosong</h6>
            <p>Belum ada tenant yang dihapus.</p>

        </div>

    @endif

</div>

{{-- Modal konfirmasi generik (dipakai tombol Restore & Hapus Permanen di atas) --}}
@include('partials.confirm-modal')

@stop