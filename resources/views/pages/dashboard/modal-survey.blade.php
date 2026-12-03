<div class="modal fade" id="surveyModal" tabindex="-1" aria-labelledby="surveyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white" id="detailPengaduanModalLabel">
                    <i class="fas fa-clipboard-list me-2"></i>Form Survey
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <form id="surveyForm">
                    <div class="row" id="form-survey">
                        <div class="col-12 mb-3">
                            <h6 class="mb-1">Pertanyaan 1 ?</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault1" checked>
                                <label class="form-check-label" for="flexRadioDefault1">
                                    Jabawan A
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault2">
                                <label class="form-check-label" for="flexRadioDefault2">
                                    Jawaban B
                                </label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <h6 class="mb-1">Pertanyaan 1 ?</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault1" checked>
                                <label class="form-check-label" for="flexRadioDefault1">
                                    Jabawan A
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault2">
                                <label class="form-check-label" for="flexRadioDefault2">
                                    Jawaban B
                                </label>
                            </div>
                        </div>
                    </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSubmit">Kirim</button>
                <button type="button" class="btn btn-loading d-none" id="btnLoading" disabled>Mohon Tunggu <i class="fas fa-spinner fa-spin"></i></button>
            </div>
            </form>
        </div>
    </div>
</div>
