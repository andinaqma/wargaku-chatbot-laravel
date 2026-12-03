<style>
    .delete-icon-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        margin: 0 auto;
    }

    .modal-content {
        border: none;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    #deletePengaduanModal .modal-header {
        border-bottom: none;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    }

    #deletePengaduanModal .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        transition: all 0.2s ease;
    }

    #deletePengaduanModal .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }

    #deletePengaduanModal .alert-warning {
        background-color: #fff3cd;
        border-color: #ffeeba;
        border-radius: 6px;
    }
</style>

<div class="modal fade" id="deletePengaduanModal" tabindex="-1" aria-labelledby="deletePengaduanModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title mb-0" id="deletePengaduanModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus Pengaduan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body py-5">
                <div class="text-center mb-4">
                    <div class="delete-icon-container mb-3">
                        <div
                            class="delete-icon-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center">
                            <i class="fas fa-trash-alt text-danger" style="font-size: 3.5rem;"></i>
                        </div>
                    </div>
                    <h4 class="mb-3">Hapus Pengaduan?</h4>
                    <p class="text-center mb-1">Apakah Anda yakin ingin menghapus pengaduan:</p>
                    <p class="fw-bold text-danger mb-3" id="pengaduanTitle">#P-2023-001 - Kebocoran Pipa Air</p>

                    <div class="alert alert-warning d-flex align-items-center p-3 mx-auto" style="max-width: 400px;">
                        <div class="alert-icon me-3">
                            <i class="fas fa-exclamation-circle text-warning fs-4"></i>
                        </div>
                        <div class="small text-start">
                            Tindakan ini tidak dapat dibatalkan dan semua data terkait pengaduan akan dihapus secara
                            permanen.
                        </div>
                    </div>
                </div>

                <form id="deletePengaduanForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="pengaduan_id" id="pengaduan_id">
                </form>
            </div>
            <div class="modal-footer justify-content-center border-top-0">
                <button type="button" class="btn btn-light px-4 me-2" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-danger px-4" id="confirmDeleteBtn">
                    <i class="fas fa-trash-alt me-2"></i>Hapus Pengaduan
                </button>
            </div>
        </div>
    </div>
</div>
