@extends('pages.dashboard.layout-public.app')

@section('style')

@endsection

@section('content-public')
<section class="section event">
    <div class="container">
        <div class="row g-5 justify-content-center">
            {{-- @dd($event->toArray()) --}}
            <div class="col-lg-12 text-center">
                <div class="section-heading mb-0">
                    <h2>Detail Event</h2>
                    <div class="d-flex flex-column">
                        <span class="fw-bold fs-5">{{ $event->name_indonesia }}.</span>
                        <span class="fw-semibold"><i class="fas fa-calendar-day me-2"></i>{{ \Carbon\Carbon::parse($event->start_date)->format('d-m-Y') }} - {{ \Carbon\Carbon::parse($event->end_date)->format('d-m-Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <img src="{{ $event->event_thumbnail }}" class="img-fluid rounded mb-3" alt="">
                    <p class="text-dark">
                        {{ $event->description_indonesia }}
                    </p>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <span class="badge bg-danger rounded-pill fs-6 mb-3 fw-normal"><i class="fa-solid fa-masks-theater me-2"></i>Event</span>
                                    <div class="fs-6">
                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora alias modi nisi repellat vel quasi dolore. Odio tenetur nostrum unde.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <span class="badge bg-danger rounded-pill fs-6 mb-3 fw-normal"><i class="fa-solid fa-location-dot me-2"></i>Lokasi</span>
                                    <div class="fs-6">
                                        {{ $event->address}}.
                                    </div>
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4695.006942783545!2d{{ $event->longitude }}!3d{{ $event->latitude }}!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f9179afef873%3A0xa1dae5477c250cbf!2sJl.%20Kembang%20Jepun%2C%20Surabaya%2C%20Jawa%20Timur!5e1!3m2!1sid!2sid!4v1730860999496!5m2!1sid!2sid"
                                        style="width: 100%; height: 190px; margin-top: 20px;"
                                        class="rounded"
                                        allowfullscreen=""
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card bg-danger">
                                <div class="card-body text-center">
                                    <div class="d-flex flex-column fw-bold text-white mb-3">
                                        <i class="fas fa-headset fs-1 mb-2"></i>
                                        <span class="fs-4">INFORMASI</span>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <div class="fw-bold text-white"><i class="fa-brands fa-whatsapp me-2"></i>+6285733XXXXXX</div>
                                        <div class="fw-bold text-white"><i class="fa-regular fa-envelope me-2"></i>pemkot_surabaya@mailku.oke</div>
                                    </div>
                                </div>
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

@endsection
