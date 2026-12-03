<div class="modal fade" id="detailPengaduanModal" tabindex="-1" aria-labelledby="detailPengaduanModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <div class="d-flex flex-column justify-content-center">
                    <h6 class="modal-title" id="detailPengaduanModalLabel">Detail Pengaduan #P-2023-001</h6>
                    <div id="pengaduan-status"><span class="badge bg-warning text-dark">Sedang Diproses</span></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body p-4" style="font-size: 10pt;">
                <div class="row g-3">
                    <!-- Left Column - Information -->
                    <div class="col-12 col-lg-6">
                        <div class="card ">
                            <div class="card-header text-center">
                                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h6>
                            </div>
                            <div class="card-body loading">
                                <div class="information-spinner text-center">
                                    <div class="spinner-border text-danger" role="status"></div>
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                            <div class="card-body card-body-information">
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Discussion -->
                    <div class="col-12 col-lg-6">
                        <div class="card">
                            <div class="card-header text-center">
                                <h6 class="mb-0">
                                    <i class="fas fa-comments me-2"></i>Tanggapan
                                </h6>
                            </div>
                            <div class="card-body card-body-chat">
                                <input type="hidden" name="keluhan_id" id="keluhan_id" value="">
                                <input type="hidden" name="no_tiket" id="no_tiket" value="">
                                <input type="hidden" name="nik" id="nik" value="">
                                <div class="discussion-content">
                                    <!-- Chat History Area -->
                                    <div class="chat-history p-3 bg-light rounded mb-3"
                                        style="overflow-y: auto; max-height: 450px;">
                                        <div class="chat-history-content"></div>
                                    </div>
                                    <!-- Chat Input Area -->
                                    <div class="chat-input-area p-3 bg-white rounded shadow-sm">
                                        <form id="chat-form" class="mb-0">
                                            <div class="input-group rounded-3 overflow-hidden tgl_tindak_lanjut">
                                                <span class="input-group-text bg-white border-0">
                                                    <i class="fas fa-calendar-check text-muted"></i>
                                                </span>
                                                <input type="date"
                                                    class="form-control border-0 py-2 flatpickrTglTindakLanjut"
                                                    id="tanggal_tindak_lanjut" name="tanggal_tindak_lanjut"
                                                    placeholder="Tanggal Tindak Lanjut">
                                                <div class="invalid-feedback"></div>
                                                <span class="input-group-text bg-white border-0">
                                                    <i class="fas fa-clock text-muted"></i>
                                                </span>
                                                <input type="time"
                                                    class="form-control border-0 py-2"
                                                    id="pukul_tindak_lanjut" name="pukul_tindak_lanjut"
                                                    placeholder="Pukul Tindak Lanjut">
                                                <div class="invalid-feedback"></div>
                                            </div>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="message-input"
                                                    placeholder="Tanggapi..." autocomplete="off">
                                                <button type="button"
                                                    class="btn btn-outline-secondary position-relative"
                                                    id="attach-image-btn">
                                                    <i class="fas fa-image"></i>
                                                    <input type="file"
                                                        class="position-absolute top-0 start-0 w-100 h-100 opacity-0"
                                                        style="cursor: pointer;" accept="image/*">
                                                </button>
                                                <button type="submit" class="btn btn-danger" id="send-message-btn">
                                                    <i class="fas fa-paper-plane"></i>
                                                </button>
                                            </div>
                                            <div id="image-preview" class="mt-2 d-none">
                                                <div class="position-relative d-inline-block">
                                                    <img src="" alt="Preview" height="60"
                                                        class="rounded border">
                                                    <button type="button"
                                                        class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle"
                                                        style="margin-top: -10px; margin-right: -10px; width: 24px; height: 24px; padding: 0; font-size: 12px;">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="btn_delete">Hapus Pengaduan</button>
                <button type="button" class="btn btn-success" id="btn_selesaikan">Selesaikan Pengaduan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
