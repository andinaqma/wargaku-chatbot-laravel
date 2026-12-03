@extends('pages.dashboard.layout-public.app')

@section('style')
    <style>
        .informasi-section {
            background-color: #ffffff;
            margin-top: 2rem !important;
        }

        .informasi-card {
            border-radius: 24px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .informasi-subcard {
            border-radius: 16px;
            border: 2px solid #d5d5d5;
        }

        .informasi-divider {
            border-left: 1px solid #e3e3e3;
        }

        @media (max-width: 767.98px) {
            .informasi-divider {
                border-left: none;
                border-top: 1px solid #e3e3e3;
                padding-top: 1.5rem;
                margin-top: 1.5rem;
            }
        }

        .stat-icon-box {
            width: 100px;
            height: 100px;
            object-fit: contain;
            border-radius: 12px;
            margin-bottom: .75rem;
        }

        .stat-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            min-width: 130px;
            min-height: 38px;
            padding: .5rem 1.1rem;
            font-size: 1rem;
            line-height: 1.3;
            white-space: nowrap;
            overflow: visible;
        }

        .stat-row {
            border-bottom: 1px solid #f0f0f0;
        }

        .stat-row:last-child {
            border-bottom: none;
        }
    </style>
@endsection

@section('content-public')
    <section class="section informasi informasi-section py-5">
        <div class="container">

            <div class="text-center mb-4">
                <h2 class="fw-bold mb-0">Informasi Data Kota</h2>
            </div>

            <div class="informasi-card bg-white p-4 p-md-5">

                <h3 class="fw-bold text-center mb-4">Sayang Warga</h3>

                <div class="row g-4">

                    {{-- Data Pasangan Usia Subur --}}
                    <div class="col-12 col-md-6">
                        <div class="informasi-subcard h-100 p-4">
                            <h5 class="fw-bold mb-4">Data Pasangan Usia Subur ( Info KSH )</h5>

                            <div class="row text-center g-3">
                                <div class="col-6">
                                    <img src="{{ asset('images/illustration/social.png') }}"
                                         alt="Keluarga Miskin" class="stat-icon-box">
                                    <div class="fw-semibold">Keluarga Miskin</div>
                                    <div class="fs-5 fw-bold text-danger" id="pus_keluarga_miskin">Jiwa</div>
                                </div>
                                <div class="col-6">
                                    <img src="{{ asset('images/illustration/family-gathering.png') }}"
                                         alt="Non Keluarga Miskin" class="stat-icon-box">
                                    <div class="fw-semibold">Non Keluarga Miskin</div>
                                    <div class="fs-5 fw-bold text-success" id="pus_keluarga_non_miskin">Jiwa</div>
                                </div>
                            </div>

                            {{-- total tetap tersedia untuk script, hanya disembunyikan agar sesuai desain --}}
                            <span id="pus_total" class="d-none"></span>
                        </div>
                    </div>

                    {{-- Balita Stunting & Pra Stunting --}}
                    <div class="col-12 col-md-6 informasi-divider ps-md-5">
                        <div class="informasi-subcard h-100 p-4">

                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="fw-bold mb-0">Balita Stunting</h5>
                                <span class="badge bg-danger stat-badge" id="total_d_stunting">Jiwa</span>
                            </div>
                            <div class="mb-4">
                                <div class="stat-row d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold text-dark">Surabaya</span>
                                    <span class="fw-semibold" id="total_stunting_surabaya">Jiwa</span>
                                </div>
                                <div class="stat-row d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold text-dark">Non Surabaya</span>
                                    <span class="fw-semibold" id="total_stunting_non_surabaya">Jiwa</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="fw-bold mb-0">Balita Pra Stunting</h5>
                                <span class="badge bg-danger stat-badge" id="total_pra_stunting">Jiwa</span>
                            </div>
                            <div>
                                <div class="stat-row d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold text-dark">Surabaya</span>
                                    <span class="fw-semibold" id="total_pra_stunting_surabaya">Jiwa</span>
                                </div>
                                <div class="stat-row d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold text-dark">Non Surabaya</span>
                                    <span class="fw-semibold" id="total_pra_stunting_non_surabaya">Jiwa</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
@endsection

@section('script')
    <script>
        $.ajax({
            url: '{{ route("data-stunting") }}',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                $('#total_d_stunting').text(response.data.total_stunting + ' Jiwa');
                $('#total_stunting_surabaya').text(response.data.surabaya + ' Jiwa');
                $('#total_stunting_non_surabaya').text(response.data.non_surabaya + ' Jiwa');

                $('#pus_total').text(helpCurrency(response.pasangan_subur.data.total) + ' Jiwa');
                $('#pus_keluarga_miskin').text(helpCurrency(response.pasangan_subur.data.pus_keluarga_miskin) + ' Jiwa');
                $('#pus_keluarga_non_miskin').text(helpCurrency(response.pasangan_subur.data.pus_non_keluarga_miskin) + ' Jiwa');

                $('#total_pra_stunting').text(helpCurrency(response.pra_stunting.data.total) + ' Jiwa');
                $('#total_pra_stunting_surabaya').text(helpCurrency(response.pra_stunting.data.surabaya) + ' Jiwa');
                $('#total_pra_stunting_non_surabaya').text(helpCurrency(response.pra_stunting.data.non_surabaya) + ' Jiwa');
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    </script>
@endsection