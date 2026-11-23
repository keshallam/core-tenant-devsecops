<div class="modal fade" id="tenantDetailModal">

    <div class="modal-dialog tenant-modal-dialog modal-dialog-centered">

        <div class="modal-content detail-modal">

            <!-- HEADER -->
            <div class="modal-header detail-header">

                <div class="detail-header-left">

                    <div class="header-icon">
                        <i class="bi bi-buildings"></i>
                    </div>

                    <div>
                        <h3>Detail Tenant</h3>
                        <p>Informasi lengkap data tenant</p>
                    </div>

                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <!-- BODY -->
            <div class="modal-body">

                <div class="detail-grid">

                    <!-- FOTO -->
                    <div class="tenant-photo-card">

                        <img
                            id="detail_photo"
                            src="https://placehold.co/450x300?text=Tenant">

                        <h4 id="detail_name">
                            -
                        </h4>

                        <span class="tenant-active">
                            Tenant Aktif
                        </span>

                    </div>

                    <!-- INFORMASI -->
                    <div class="tenant-info-card">

                        <h4>Informasi Tenant</h4>

                        <div class="info-list">

                            <!-- Nama Tenant -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon">
                                        <i class="bi bi-buildings"></i>
                                    </div>
                                    <span>Nama Tenant</span>
                                </div>

                                <strong id="detail_name_info"></strong>
                            </div>

                            <!-- Instansi -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon">
                                        <i class="bi bi-bank"></i>
                                    </div>
                                    <span>Instansi</span>
                                </div>

                                <strong id="detail_instansi"></strong>
                            </div>

                            <!-- Lokasi Penempatan -->
                            <div class="info-item">

                                <div class="info-label">

                                    <div class="info-icon">

                                        <i class="bi bi-geo-alt"></i>

                                    </div>

                                    <span>Lokasi Penempatan</span>

                                </div>

                                <strong id="detailRoom">-</strong>

                            </div>

                            <!-- Nomor Rack -->
                            <div class="info-item">

                                <div class="info-label">

                                    <div class="info-icon">

                                        <i class="bi bi-hdd-rack"></i>

                                    </div>

                                    <span>Nomor Rack</span>

                                </div>

                                <strong id="detailRack">-</strong>

                            </div>

                            <!-- Jenis Layanan -->
                            <div class="info-item">

                                <div class="info-label">

                                    <div class="info-icon">

                                        <i class="bi bi-cloud"></i>

                                    </div>

                                    <span>Jenis Layanan</span>

                                </div>

                                <strong id="detailService">-</strong>

                            </div>

                            <!-- Nama PIC -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span>Nama PIC</span>
                                </div>

                                <strong id="detail_pic"></strong>
                            </div>

                            <!-- No HP PIC -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon">
                                        <i class="bi bi-telephone"></i>
                                    </div>
                                    <span>No HP PIC</span>
                                </div>

                                <strong id="detail_phone"></strong>
                            </div>

                            <!-- Status PKS -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon">
                                        <i class="bi bi-patch-check"></i>
                                    </div>
                                    <span>Status PKS</span>
                                </div>

                                <strong id="detail_status"></strong>
                            </div>

                            <!-- No PKS -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>
                                    <span>No PKS</span>
                                </div>

                                <strong id="detail_pks"></strong>
                            </div>

                            <!-- Mulai Kontrak -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon">
                                        <i class="bi bi-calendar-event"></i>
                                    </div>
                                    <span>Mulai Kontrak</span>
                                </div>

                                <strong id="detail_start"></strong>
                            </div>

                            <!-- Berakhir Kontrak -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon danger">
                                        <i class="bi bi-calendar-x"></i>
                                    </div>
                                    <span>Berakhir Kontrak</span>
                                </div>

                                <strong id="detail_end"></strong>
                            </div>

                            <!-- Catatan -->
                            <div class="info-item">
                                <div class="info-label">
                                    <div class="info-icon">
                                        <i class="bi bi-chat-left-text"></i>
                                    </div>
                                    <span>Catatan</span>
                                </div>

                                <strong id="detail_notes"></strong>
                            </div>

                        </div>

                    </div>

                    <!-- DOKUMEN -->
                    <div class="tenant-document-card">

                        <div class="document-header">

                            <h4>Dokumen Tenant</h4>

                            <span class="document-count">
                                0
                            </span>

                        </div>

                        <div id="document-list">

                            <div class="document-item">

                                <div>

                                    <strong>Perjanjian Kontrak</strong>

                                    <small>Tidak ada dokumen</small>

                                </div>

                            </div>

                            <div class="document-item">

                                <div>

                                    <strong>PKS</strong>

                                    <small>Tidak ada dokumen</small>

                                </div>

                            </div>

                            <div class="document-item">

                                <div>

                                    <strong>Surat Penunjukan PIC</strong>

                                    <small>Tidak ada dokumen</small>

                                </div>

                            </div>

                            <div class="document-item">

                                <div>

                                    <strong>NIB / Legalitas</strong>

                                    <small>Tidak ada dokumen</small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>