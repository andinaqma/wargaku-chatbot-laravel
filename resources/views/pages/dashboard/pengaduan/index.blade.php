@extends('pages.dashboard.layout-public.app')

@section('style')
    <style>
        .sticky-filter-agenda {
            position: -webkit-sticky;
            position: sticky;
            top: 100px;
            z-index: 99;
        }

        .bg-light-secondary {
            background-color: #f0f1f5;
        }

        /* Beberapa style tambahan untuk chat */
        .chat-history {
            background-color: #f8f9fa;
        }

        .admin-message .message {
            border-top-left-radius: 0.1rem !important;
        }

        .user-message .message {
            border-top-right-radius: 0.1rem !important;
        }

        /* Style untuk tombol upload gambar */
        #attach-image-btn {
            overflow: hidden;
        }

        .bg-light-danger {
            background-color: #FFEEF3 !important;
        }

        .bg-light-primary {
            background-color: #E9F3FF !important;
        }
    </style>
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #0ea5e9;
            --light-gray: #f8fafc;
            --dark-gray: #334155;
            --white: #ffffff;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 24px;
        }

        .nav-tabs {
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .nav-tabs .nav-link {
            border: none;
            font-weight: 600;
            color: var(--secondary-color);
            padding: 12px 20px;
            border-radius: 0;
            margin-right: 8px;
            position: relative;
        }

        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            background-color: transparent;
            border-bottom: 3px solid var(--primary-color);
        }

        .nav-tabs .nav-link:hover:not(.active) {
            color: var(--dark-gray);
            border-bottom: 3px solid #e2e8f0;
        }

        .form-label {
            color: var(--dark-gray);
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        /* .form-control,
            .form-select {
                padding: 10px 16px;
                border-radius: 8px;
                border: 1px solid #e2e8f0;
                box-shadow: none;
                transition: all 0.2s ease;
            }

            .form-control:focus,
            .form-select:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
            } */

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .btn-success:hover {
            background-color: #059669;
            border-color: #059669;
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }

        .btn-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }

        .badge {
            padding: 6px 12px;
            font-weight: 500;
            font-size: 0.75rem;
            border-radius: 20px;
        }

        .badge.bg-secondary {
            background-color: #dbeafe !important;
            color: #1e40af;
        }

        .badge.bg-success {
            background-color: #d1fae5 !important;
            color: #065f46;
        }

        .badge.bg-warning {
            background-color: #fef3c7 !important;
            color: #92400e;
        }

        .badge.bg-danger {
            background-color: #fee2e2 !important;
            color: #b91c1c;
        }

        .complaint-card {
            border-left: 4px solid #ff5f5f;
            border-radius: 8px;
            margin-bottom: 16px;
            background-color: white;
            transition: all 0.3s ease;
        }

        .complaint-card:hover {
            transform: translateY(-3px);
        }

        .complaint-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .complaint-meta {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 16px;
        }

        .complaint-category {
            background-color: #f8fafc;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .complaint-content {
            margin-top: 16px;
        }

        hr {
            margin: 20px 0;
            opacity: 0.1;
        }

        .filter-section-blue {
            background-color: #b3ceeb;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .filter-section-yellow {
            background-color: #efeacb;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 16px;
            color: var(--dark-gray);
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .nav-tabs .nav-link.active {
            color: #ff5f5f;
            border-bottom: 3px solid #ff5f5f;
        }

        .page-link {
            color: #000;
        }
    </style>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .section-heading h2 {
            position: relative;
            color: #212529;
            font-size: 1.75rem;
        }

        .section-heading h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -10px;
            height: 4px;
            width: 60px;
            background: linear-gradient(to right, #dc3545, #f8d7da);
            border-radius: 2px;
        }

        .section-heading p {
            font-size: 0.95rem;
            margin-top: 15px;
            color: #6c757d;
        }

        .btn-add-pengaduan {
            background-color: #dc3545;
            border-color: #dc3545;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(220, 53, 69, 0.2);
            transition: all 0.3s ease;
        }

        .btn-add-pengaduan:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
            transform: translateY(-2px);
        }

        .btn-add-pengaduan i {
            font-size: 1rem;
        }

        .pengaduan-stats {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            font-size: 0.85rem;
            color: #6c757d;
        }

        .stat-item i {
            color: #dc3545;
            margin-right: 5px;
            font-size: 0.8rem;
        }

        .heading-container {
            background-color: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
            margin-bottom: 2rem;
            border-left: 4px solid #dc3545;
        }

        @media (max-width: 768px) {
            .heading-flex-container {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 20px;
            }

            .btn-add-pengaduan {
                align-self: stretch;
            }
        }
    </style>
@endsection

@section('content-public')
    <section class="section complaint">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ auth()->user()->hasRole(['Asisten', 'OPD'])? route('dashboard.index'): route('landing.index') }}"
                    class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
        <div class="container py-4">
            <div class="heading-container">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center heading-flex-container">
                        <div class="section-heading mb-0">
                            <h2 class="fw-bold mb-3">List Pengaduan</h2>
                            <p class="mb-2">Daftar lengkap semua pengaduan yang telah disubmit ke sistem</p>
                        </div>
                        <a href="#" class="btn btn-add-pengaduan d-flex align-items-center text-white"
                            data-bs-toggle="modal" data-bs-target="#addPengaduanModal" id="addPengaduanBtn">
                            <i class="fas fa-plus-circle me-2"></i> Tambah Pengaduan
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">

            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        @if ($roles == 'OPD')
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pengaduan-tab" data-bs-toggle="tab"
                                        data-bs-target="#pengaduan" type="button" role="tab" aria-controls="pengaduan"
                                        aria-selected="true">
                                        <i class="fas fa-building me-2"></i>OPD
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tanggapan-tab" data-bs-toggle="tab"
                                        data-bs-target="#tanggapan" type="button" role="tab" aria-controls="tanggapan"
                                        aria-selected="false">
                                        <i class="fas fa-user me-2"></i>Warga
                                    </button>
                                </li>
                            </ul>
                        @endif

                        <div class="tab-content" id="myTabContent">
                            <!-- TAB PENGADUAN -->
                            <div class="tab-pane fade show active" id="pengaduan" role="tabpanel"
                                aria-labelledby="pengaduan-tab">
                                <div class="filter-section-blue card shadow-sm border-0 rounded-3 mb-4">
                                    <div class="card-header bg-white py-3 px-4 border-0">
                                        <h5 class="section-title m-0 d-flex align-items-center">
                                            <span
                                                class="filter-icon-wrapper bg-danger bg-opacity-10 p-2 rounded-circle me-2">
                                                <i class="fas fa-filter text-danger"></i>
                                            </span>
                                            Filter Pengaduan
                                        </h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="row g-3">
                                            <!-- Search Field - First Row -->
                                            <div class="col-12 mb-2">
                                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                    <span class="input-group-text bg-white border-0">
                                                        <i class="fas fa-search text-danger"></i>
                                                    </span>
                                                    <input class="form-control border-0 py-2" type="search"
                                                        placeholder="Cari pengaduan berdasarkan kata kunci..."
                                                        aria-label="Search" id="keyword_pengaduan">
                                                </div>
                                            </div>

                                            <!-- Filter First Row -->
                                            <div class="col-12 col-md-4">
                                                <label for="no_tiket_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-hashtag me-1 text-danger"></i> Nomer Tiket
                                                </label>
                                                <input type="text" class="form-control border-0 shadow-sm rounded-3"
                                                    id="no_tiket_pengaduan" placeholder="Masukkan nomer tiket">
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="kecamatan_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-map-signs me-1 text-danger"></i> Kecamatan
                                                </label>
                                                <select class="form-select select2filter shadow-sm rounded-3 border-0"
                                                    aria-label="Kecamatan" id="kecamatan_pengaduan">
                                                    <option selected value="0">Pilih Kecamatan</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="kelurahan_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-map-marker-alt me-1 text-danger"></i> Kelurahan
                                                </label>
                                                <select class="form-select select2filter shadow-sm rounded-3 border-0"
                                                    aria-label="Kelurahan" id="kelurahan_pengaduan">
                                                    <option selected value="0">Pilih Kelurahan</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="status_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-tag me-1 text-danger"></i> Status Pengaduan
                                                </label>
                                                <select class="form-select select2filter shadow-sm rounded-3 border-0"
                                                    aria-label="Status pengaduan" id="status_pengaduan">
                                                    <option selected value="">Pilih Status</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="kategori_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-th-large me-1 text-danger"></i> Kategori Pengaduan
                                                </label>
                                                <select class="form-select select2filter shadow-sm rounded-3 border-0"
                                                    aria-label="Kategori pengaduan" id="kategori_pengaduan">
                                                    <option selected value="">Pilih Kategori</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="topik_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-bookmark me-1 text-danger"></i> Topik Pengaduan
                                                </label>
                                                <select class="form-select select2filter shadow-sm rounded-3 border-0"
                                                    aria-label="Topik pengaduan" id="topik_pengaduan">
                                                    <option selected value="">Pilih Topik</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-8">
                                                <label class="form-label text-muted small mb-1">
                                                    <i class="fas fa-calendar-alt me-1 text-danger"></i> Rentang
                                                    Tanggal Pengaduan
                                                </label>
                                                <div class="row g-2">
                                                    <div class="col-12 col-sm-6">
                                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                            <span class="input-group-text bg-white border-0">
                                                                <i class="fas fa-calendar-day text-muted"></i>
                                                            </span>
                                                            <input type="date"
                                                                class="form-control border-0 flatpickrPengaduan"
                                                                id="tanggal_mulai" name="tanggal"
                                                                placeholder="Dari Tanggal">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-sm-6">
                                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                            <span class="input-group-text bg-white border-0">
                                                                <i class="fas fa-calendar-check text-muted"></i>
                                                            </span>
                                                            <input type="date"
                                                                class="form-control border-0 flatpickrPengaduan"
                                                                id="tanggal_selesai" name="tanggal"
                                                                placeholder="Sampai Tanggal">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="col-12 col-md-4">
                                                <label class="form-label text-muted small mb-1">
                                                    <i class="fas fa-sliders-h me-1 text-danger"></i> Tindakan
                                                </label>
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-danger flex-grow-1 py-2 shadow-sm"
                                                        type="submit" id="filterPengaduan">
                                                        <i class="fas fa-filter me-2"></i>Terapkan Filter
                                                    </button>
                                                    <button class="btn btn-outline-secondary flex-grow-1 py-2"
                                                        type="submit" id="resetPengaduan">
                                                        <i class="fas fa-undo me-2"></i>Reset
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="pengaduan-container"></div>
                                <div class="pagination-wrapper mt-4"
                                    style="overflow-x: auto; -webkit-overflow-scrolling: touch;padding: 0 1rem;">
                                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2"
                                        id="pagination_pengaduan" style="min-width: max-content;">
                                        <!-- Tombol-tombol pagination akan dimuat di sini -->
                                    </div>
                                </div>

                            </div>

                            <!-- TAB TANGGAPAN -->
                            <div class="tab-pane fade" id="tanggapan" role="tabpanel" aria-labelledby="tanggapan-tab">
                                <div class="filter-section-yellow card shadow-sm border-0 rounded-3 mb-4">
                                    <div class="card-header bg-white py-3 px-4 border-0">
                                        <h5 class="section-title m-0 d-flex align-items-center">
                                            <span
                                                class="filter-icon-wrapper bg-danger bg-opacity-10 p-2 rounded-circle me-2">
                                                <i class="fas fa-filter text-danger"></i>
                                            </span>
                                            Filter Pengaduan
                                        </h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="row g-3">
                                            <!-- Main Search Bar -->
                                            <div class="col-12 mb-2">
                                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                    <span class="input-group-text bg-white border-0">
                                                        <i class="fas fa-search text-danger"></i>
                                                    </span>
                                                    <input class="form-control border-0 py-2" type="search"
                                                        placeholder="Cari pengaduan berdasarkan kata kunci..."
                                                        aria-label="Search" id="keyword_tanggapan">
                                                </div>
                                            </div>

                                            <!-- First Row Searches -->
                                            <div class="col-12 col-md-4">
                                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                    <span class="input-group-text bg-white border-0">
                                                        <i class="fas fa-ticket-alt text-danger"></i>
                                                    </span>
                                                    <input class="form-control border-0 py-2" type="search"
                                                        id="cari_nomor_tiket" placeholder="Cari Nomor Tiket"
                                                        aria-label="Search">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                    <span class="input-group-text bg-white border-0">
                                                        <i class="fas fa-user text-danger"></i>
                                                    </span>
                                                    <input class="form-control border-0 py-2" type="search"
                                                        id="cari_nama_warga" placeholder="Cari Nama Warga"
                                                        aria-label="Search">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                            <span class="input-group-text bg-white border-0">
                                                                <i class="fas fa-map-marker-alt text-danger"></i>
                                                            </span>
                                                            <select class="form-select select2filter border-0 py-2"
                                                                aria-label="Kecamatan" id="filter_kecamatan_tanggapan">
                                                                <option disabled selected value="0">Pilih Kecamatan
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                            <span class="input-group-text bg-white border-0">
                                                                <i class="fas fa-building text-danger"></i>
                                                            </span>
                                                            <select class="form-select select2filter border-0 py-2"
                                                                aria-label="Kelurahan" id="filter_kelurahan_tanggapan"
                                                                disabled>
                                                                <option disabled selected value="0">Pilih Kelurahan
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Categories Row -->
                                            <div class="col-12 col-md-4">
                                                <label for="status_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-tag me-1 text-danger"></i> Status Pengaduan
                                                </label>
                                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                    <select class="form-select select2filter border-0 py-2"
                                                        aria-label="Status pengaduan" id="status_tanggapan">
                                                        <option selected value="">Pilih Status</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="kategori_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-th-large me-1 text-danger"></i> Kategori Pengaduan
                                                </label>
                                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                    <select class="form-select select2filter border-0 py-2"
                                                        aria-label="Kategori pengaduan" id="kategori_tanggapan">
                                                        <option selected value="">Pilih Kategori</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label for="topik_pengaduan" class="form-label text-muted small mb-1">
                                                    <i class="fas fa-bookmark me-1 text-danger"></i> Topik Pengaduan
                                                </label>
                                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                    <select class="form-select select2filter border-0 py-2"
                                                        aria-label="Topik pengaduan" id="topik_tanggapan">
                                                        <option selected value="">Pilih Topik</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Date Range Row -->
                                            <div class="col-12 col-md-8">
                                                <label class="form-label text-muted small mb-1">
                                                    <i class="fas fa-calendar-alt me-1 text-danger"></i> Rentang
                                                    Tanggal Tanggapan
                                                </label>
                                                <div class="row g-2">
                                                    <div class="col-12 col-sm-6">
                                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                            <span class="input-group-text bg-white border-0">
                                                                <i class="fas fa-calendar-day text-muted"></i>
                                                            </span>
                                                            <input type="date"
                                                                class="form-control border-0 py-2 flatpickrTanggapan"
                                                                id="tanggal_mulai_tanggapan" name="tanggal"
                                                                placeholder="Dari Tanggal">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-sm-6">
                                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                                            <span class="input-group-text bg-white border-0">
                                                                <i class="fas fa-calendar-check text-muted"></i>
                                                            </span>
                                                            <input type="date"
                                                                class="form-control border-0 py-2 flatpickrTanggapan"
                                                                id="tanggal_selesai_tanggapan" name="tanggal"
                                                                placeholder="Sampai Tanggal">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="col-12 col-md-4">
                                                <label class="form-label text-muted small mb-1">
                                                    <i class="fas fa-sliders-h me-1 text-danger"></i> Tindakan
                                                </label>
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-danger flex-grow-1 py-2 shadow-sm"
                                                        type="submit" id="filterTanggapan">
                                                        <i class="fas fa-filter me-2"></i>Terapkan Filter
                                                    </button>
                                                    <button class="btn btn-outline-secondary flex-grow-1 py-2"
                                                        type="submit" id="resetTanggapan">
                                                        <i class="fas fa-undo me-2"></i>Reset
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tanggapan-container"></div>
                                <div class="pagination-wrapper mt-4"
                                    style="overflow-x: auto; -webkit-overflow-scrolling: touch;padding: 0 1rem;">
                                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2"
                                        id="pagination_tanggapan" style="min-width: max-content;">
                                        <!-- Tombol-tombol pagination akan dimuat di sini -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <!-- Modal Add Pengaduan -->
        @include('pages.dashboard.pengaduan.modal-pengaduan')

        <!-- Modal Hapus Pengaduan -->
        @include('pages.dashboard.pengaduan.modal-hapus-pengaduan')

        <!-- Modal Detail Pengaduan -->
        @include('pages.dashboard.pengaduan.modal-detail-pengaduan')


    </section>
@endsection

@section('script')
    @include('pages.dashboard.pengaduan.indexJS')
@endsection
