@extends('pages.dashboard.layout-public.app')

@section('style')
    <style>
        .event-hero {
            background: #ffffff;
            margin-top: 0 !important;
        }

        .event-hero h2 {
            font-size: 2rem;
        }

        .update-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #e8e9ed;
            border: 1px solid #d5d7dd;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: .875rem;
            color: #333;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }

        .sticky-filter-agenda {
            position: -webkit-sticky;
            position: sticky;
            top: 90px;
            z-index: 99;
        }

        .search-input-wrap {
            flex: 1 1 auto;
        }

        .search-input-wrap .input-group {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }

        .search-input-wrap .input-group-text,
        .search-input-wrap .form-control {
            border: none;
            background: #f0f1f5;
            padding-top: .7rem;
            padding-bottom: .7rem;
        }

        .search-input-wrap .form-control:focus {
            box-shadow: none;
        }

        .btn-filter-toggle {
            background: #d81c22;
            border-color: #d81c22;
            color: #fff;
            border-radius: 10px;
            padding: .6rem 1.4rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-filter-toggle:hover,
        .btn-filter-toggle:focus,
        .btn-filter-toggle.active {
            background: #b8171c;
            border-color: #b8171c;
            color: #fff;
        }

        .urutan-select {
            border-radius: 10px;
            padding: .6rem 1rem;
            border: 1px solid #dee2e6;
            background-color: #fff;
            min-width: 160px;
        }

        .filter-panel {
            border-radius: 14px;
        }

        /* ===== EVENT CARD ===== */
        .event-card {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0,0,0,.1);
            transition: transform .15s ease, box-shadow .15s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,.12);
        }

        .event-card .event-thumb {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            display: block;
        }

        .event-card .event-body {
            background: #d81c22;
            color: #fff;
            padding: 16px 18px 20px;
            flex: 1;
        }

        .event-card .event-date {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: 8px;
            opacity: .95;
        }

        .event-card .event-title {
            font-size: .95rem;
            font-weight: 600;
            line-height: 1.4;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-card a {
            text-decoration: none;
            color: inherit;
        }
    </style>
@endsection

@section('content-public')
<section class="section event event-hero py-5">
    <div class="container">

        <div class="text-center mb-4">
            <h2 class="fw-bold">Agenda Kota</h2>
            <p class="text-muted mb-0">
                Temukan berbagai agenda dan kegiatan Pemerintah Kota Surabaya.
            </p>
        </div>

        {{-- BADGE UPDATE TERAKHIR --}}
        <div class="mb-3">
            @if($logimport)
                <span class="update-badge">
                    <i class="far fa-clock text-danger"></i>
                    Data Terupdate :
                    {{ \Carbon\Carbon::parse($logimport->created_at)->format('d-m-Y') }} |
                    {{ \Carbon\Carbon::parse($logimport->created_at)->format('H:i') }} WIB
                </span>
            @endif
        </div>

        {{-- FILTER --}}
        <form class="mb-5">

            <div class="d-flex flex-wrap align-items-center gap-2">

                <div class="search-input-wrap">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search text-danger"></i>
                        </span>
                        <input
                            type="text"
                            id="search"
                            class="form-control"
                            placeholder="Cari agenda...">
                    </div>
                </div>

                <button
                    type="button"
                    id="btnToggleFilter"
                    class="btn btn-filter-toggle d-flex align-items-center gap-2">
                    <i class="fas fa-sliders-h"></i>
                    Filter
                </button>

                

            </div>

            {{-- PANEL FILTER LANJUTAN (KATEGORI / BULAN / TAHUN) --}}
            <div class="mt-3" id="filterPanel" style="display: none;">
                <div class="card border-0 shadow-sm filter-panel">
                    <div class="card-body">

                       <div class="row g-3 align-items-end">

    <div class="col-lg-3">
        <label class="form-label fw-semibold">Urutkan</label>
        <select class="form-select" id="urutan">
            <option value="">Terbaru</option>
            <option value="terbaru">Tanggal Terbaru</option>
            <option value="terlama">Tanggal Terlama</option>
            <option value="a-z">A-Z</option>
            <option value="z-a">Z-A</option>
        </select>
    </div>

    <div class="col-lg-3">
        <label class="form-label fw-semibold">Kategori</label>
        <select class="form-select" id="kategori">
            <option value="">Semua</option>
            @foreach($kategori as $item)
                <option value="{{ $item->id_category_event }}">
                    {{ $item->nama_category_event }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-lg-3">
        <label class="form-label fw-semibold">Bulan</label>
        <select class="form-select" id="bulan">
            <option value="">Semua</option>
            <option value="1">Januari</option>
            <option value="2">Februari</option>
            <option value="3">Maret</option>
            <option value="4">April</option>
            <option value="5">Mei</option>
            <option value="6">Juni</option>
            <option value="7">Juli</option>
            <option value="8">Agustus</option>
            <option value="9">September</option>
            <option value="10">Oktober</option>
            <option value="11">November</option>
            <option value="12">Desember</option>
        </select>
    </div>

    <div class="col-lg-3">
        <label class="form-label fw-semibold">Tahun</label>
        <select class="form-select" id="tahun">
            <option value="">Semua</option>
            @php use Carbon\Carbon; @endphp
            @foreach($tahun as $item)
                <option
                    value="{{ $item->tahun }}"
                    {{ $item->tahun == Carbon::now()->year ? 'selected' : '' }}>
                    {{ $item->tahun }}
                </option>
            @endforeach
        </select>
    </div>

</div>

                        <hr>

                        <div class="d-flex justify-content-end">
                            <button class="btn btn-outline-secondary me-2" id="btnReset">
                                Reset
                            </button>
                            <button class="btn btn-danger" id="btnFilter">
                                Terapkan Filter
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        </form>

        {{-- CARD EVENT --}}
        <div class="row g-4" id="event_content"></div>

        <div class="d-flex justify-content-center mt-5">
            <div id="pagination"></div>
        </div>

    </div>
</section>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            loadEvents();

            $('#btnToggleFilter').click(function(e) {
                e.preventDefault();
                $('#filterPanel').slideToggle(200);
                $(this).toggleClass('active');
            });

            $('#btnFilter').click(function(e) {
                e.preventDefault();
                loadEvents();
            });
            
            $('#urutan').change(function() {
                loadEvents();
            });

            $('#btnReset').click(function(e) {
                e.preventDefault();
                resetFilters();
                loadEvents();
            });

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                loadEvents(null, null, null, null, null, page);
            });
        });

        function loadEvents(search = null, kategori = null, bulan = null, tahun = null, urutan = null, page = 1) {
            search = $('#search').val();
            kategori = $('#kategori').val();
            bulan = $('#bulan').val();
            tahun = $('#tahun').val();
            urutan = $('#urutan').val();

            $.ajax({
                type: "get",
                url: "{{ route('event.load.page') }}",
                data: {
                    search: search,
                    kategori: kategori,
                    bulan: bulan,
                    tahun: tahun,
                    urutan: urutan,
                    page: page
                },
                dataType: "json",
                success: function(response) {
                    $('#event_content').html(response.html);
                    $('#pagination').html(response.pagination);
                }
            });
        }

        function resetFilters() {
            $('#search').val('');
            $('#kategori').val('');
            $('#bulan').val('');
            $('#tahun').val('');
            $('#urutan').val('');
        }
    </script>
@endsection