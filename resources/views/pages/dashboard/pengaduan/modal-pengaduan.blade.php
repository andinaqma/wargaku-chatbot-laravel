<div class="modal fade" id="addPengaduanModal" tabindex="-1" aria-labelledby="addPengaduanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <div class="d-flex align-items-center">
                    <i class="fas fa-file-alt fs-4 me-2"></i>
                    <h5 class="modal-title mb-0" id="addPengaduanModalLabel">Tambah Pengaduan Baru</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="pengaduanForm" enctype="multipart/form-data" method="POST">
                    <!-- Form sections -->
                    @if (auth()->user()->roles[0]->name == 'OPD')
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-user me-2"></i>Data Warga dan Pengaduan
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="tanggal_keluhan" class="form-label">Tanggal Pengaduan <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                            <input type="date" class="form-control flatpickr" id="tanggal_keluhan"
                                                name="tanggal_keluhan" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="channel" class="form-label">Channel <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-list"></i></span>
                                            <select class="form-select" id="channel" name="channel_id" required>
                                                <option value="">Pilih Channel</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="nama_warga" class="form-label">Nama Warga <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control" id="nama_warga" name="nama_warga"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin"
                                                required>
                                                <option value="">Pilih Jenis Kelamin</option>
                                                <option value="laki-laki">Laki-laki</option>
                                                <option value="perempuan">Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="telepon" class="form-label">No Telepon <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            <input type="text" class="form-control" id="telepon" name="telepon"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="social_media" class="form-label">Social Media <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fab fa-facebook"></i></span>
                                            <input type="text" class="form-control" id="social_media"
                                                name="social_media" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-tags me-2"></i>Kategori dan Topik
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="kategori" class="form-label">Kategori Pengaduan <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-folder"></i></span>
                                        <select class="form-select select2" id="kategori" name="kategori" required>
                                            <option selected disabled value="">Pilih Kategori</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="topik" class="form-label">Topik Pengaduan <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-list"></i></span>
                                        <select class="form-select select2" id="topik" name="topik" required>
                                            <option selected disabled value="">Pilih Topik</option>
                                            <!-- Data akan di-load via AJAX -->
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="jenis_topik" class="form-label">Jenis Topik Pengaduan <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                        <select class="form-select select2" id="jenis_topik" name="jenis_topik"
                                            disabled>
                                            <option selected disabled value="">Pilih Jenis Topik</option>
                                            <!-- Data akan di-load via AJAX -->
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="instansi" class="form-label">Instansi Perangkat Daerah <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                                        <select class="form-select select2" id="instansi" name="instansi" required>
                                            <option selected disabled value="">Pilih Instansi</option>
                                            <!-- Data akan di-load via AJAX -->
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-align-left me-2"></i>Isi Pengaduan
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="isi_pengaduan" class="form-label">Detail Pengaduan <span
                                        class="text-danger">*</span></label>
                                <div class="form-text mb-2">
                                    Deskripsikan masalah dengan jelas dan berikan detail yang cukup untuk membantu
                                    penyelesaian masalah.
                                </div>
                                <textarea class="form-control" id="isi_pengaduan" name="isi_pengaduan" rows="5"
                                    placeholder="Jelaskan pengaduan Anda secara detail..." required></textarea>
                                <div class="form-text text-end mt-1">
                                    <span id="charCount">0</span>/1000 karakter
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-map-marker-alt me-2"></i>Lokasi Kejadian
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info d-flex align-items-center" role="alert">
                                <i class="fas fa-info-circle me-2"></i>
                                <div>
                                    Klik pada peta untuk menandai lokasi kejadian atau geser marker untuk menyesuaikan
                                    lokasi.
                                </div>
                            </div>

                            {{-- <div class="mb-3">
                                <label for="search-location" class="form-label">Cari Lokasi</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search-location"
                                        placeholder="Contoh: Jalan Pemuda Surabaya">
                                    <button type="button" class="btn btn-outline-primary" id="use-my-location">
                                        <i class="fas fa-location-arrow"></i>
                                    </button>
                                </div>
                            </div> --}}
                            <div class="m-2">
                                <div id="place-autocomplete-card" class="form-control">
                                    <!-- Autocomplete element akan dimasukkan di sini oleh JS -->
                                </div>
                                <input type="hidden" id="location" name="location" required>
                            </div>

                            <div class="m-2">
                                <div id="map" class="rounded border" style="height: 300px;"></div>
                                <input type="hidden" id="latitude" name="latitude" required>
                                <input type="hidden" id="longitude" name="longitude" required>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="kecamatan" class="form-label">Kecamatan <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map"></i></span>
                                        <select class="form-select select2" id="kecamatan" name="kecamatan" required>
                                            <option selected disabled value="">Pilih Kecamatan</option>
                                            <!-- Data akan di-load via AJAX -->
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="kelurahan" class="form-label">Kelurahan <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-map-signs"></i></span>
                                        <select class="form-select select2" id="kelurahan" name="kelurahan" required
                                            disabled>
                                            <option selected disabled value="">Pilih Kecamatan terlebih dahulu
                                            </option>
                                            <!-- Data akan di-load via AJAX -->
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-paperclip me-2"></i>Lampiran
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="lampiran" class="form-label">Foto Pendukung <span
                                        class="text-danger">*</span></label>
                                <div class="form-text mb-2">
                                    Unggah foto yang jelas untuk membantu proses penyelesaian masalah (max 1MB).
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-camera"></i></span>
                                    <input class="form-control" type="file" id="lampiran" name="lampiran"
                                        accept="image/*" required>
                                </div>
                            </div>

                            <div id="preview-container" class="d-none mt-3">
                                <label class="form-label">Pratinjau</label>
                                <div class="position-relative d-inline-block">
                                    <img id="image-preview" src="" alt="Preview" class="img-thumbnail"
                                        style="max-height: 200px;">
                                    <button type="button" id="remove-image"
                                        class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle"
                                        style="margin-top: -10px; margin-right: -10px; width: 24px; height: 24px; padding: 0; font-size: 12px;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="text-muted small me-auto">
                    <i class="fas fa-exclamation-circle me-1"></i> Kolom dengan tanda <span
                        class="text-danger">*</span> wajib diisi
                </div>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" id="submitPengaduan">
                    <i class="fas fa-paper-plane me-1"></i>Submit Pengaduan
                </button>
            </div>
        </div>
    </div>
</div>
