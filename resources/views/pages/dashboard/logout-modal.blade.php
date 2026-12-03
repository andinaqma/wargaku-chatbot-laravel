<!-- Modal konfirmasi logout -- custom, TIDAK pakai sistem modal Bootstrap
     (halaman publik ini load 4 versi Bootstrap JS berbeda yang saling
     tabrakan, bikin modal Bootstrap cuma nampilin backdrop gelap tanpa
     kotak dialognya -- lihat fix serupa di halaman peta/panduan) -->
<div class="custom-modal-backdrop" id="logoutModalBackdrop">
    <div class="custom-modal-box" style="max-width: 400px;">
        <form action="{{ route('logout') }}" method="GET" id="logout"></form>

        <div class="custom-modal-header">
            <h5 class="mb-0">Keluar</h5>
        </div>

        <div class="custom-modal-body">
            <p class="mb-4">Apakah anda yakin ingin keluar?</p>
            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-secondary" id="btnBatalLogout">Tidak</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('logout').submit()">Ya</button>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .5);
        z-index: 2000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .custom-modal-backdrop.show {
        display: flex;
    }

    .custom-modal-box {
        background: #fff;
        border-radius: 14px;
        width: 100%;
        max-width: 500px;
        max-height: 85vh;
        overflow-y: auto;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .3);
    }

    .custom-modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
    }

    .custom-modal-body {
        padding: 20px;
    }
</style>

<script>
    // data-target-logout-modal dipasang di tombol pemicu (lihat header-menu.blade.php)
    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-target-logout-modal]');
        if (trigger) {
            e.preventDefault();
            document.getElementById('logoutModalBackdrop').classList.add('show');
        }
    });

    document.getElementById('btnBatalLogout').addEventListener('click', function () {
        document.getElementById('logoutModalBackdrop').classList.remove('show');
    });
</script>