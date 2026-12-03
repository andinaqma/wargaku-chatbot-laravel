<!-- Button trigger modal -->
{{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalGamis">
    Launch demo modal
</button> --}}

<!-- Modal -->
<div class="modal fade" id="modalGamis" tabindex="-1" aria-labelledby="modalGamisLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalGamisLabel">Cek Gamis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body ">
                <div class="d-flex flex-column align-items-center gap-3">
                    <p id="gamis-text">Mohon tunggu beberapa saat.</p>
                    <a id="modalGamisLogin" class="d-none btn btn-danger" href="{{ route('login') }}">
                        <i class="fa-solid fa-right-to-bracket me-2 text-white"></i>Login
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
