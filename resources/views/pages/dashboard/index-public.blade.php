@extends('pages.dashboard.layout-public.app')

@section('style')
<style>
    
    
        .event_filter {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 1.25rem;
            margin-left: auto !important;
            margin-right: auto !important;
            margin-bottom: 4.375rem;
            padding: .9375rem 1.5rem;
            list-style: none;
            background: #D10100;
            border-radius: 50px;
            width: fit-content !important;
            max-width: 100%;
            float: none !important;
        }          
        .event_filter li {
            margin: 0 !important; padding: 0 !important; list-style: none !important;
            float: none !important; display: flex !important;
        }
        .event_filter a {
            display: flex; align-items: center; padding: 0; border-radius: 15px;
            font-size: .875rem; font-weight: 500; color: #fff; background: transparent;
            cursor: pointer; transition: all .3s ease; white-space: nowrap; line-height: 1;
        }
        .event_filter a.is_active {
            background: #fff; color: #e20000; padding: .3125rem .625rem;
        }
        .event_filter a:hover:not(.is_active) {
            background: rgba(255, 255, 255, .15);
        }

    
    .app-badge { position: absolute; top: .75rem; right: .75rem; padding: .2rem .65rem;
        border-radius: 9999px; font-size: .68rem; font-weight: 700; color: #fff; }

    
    .desc-scroll {
        scrollbar-width: thin; /* Firefox */
        scrollbar-color: rgba(0, 0, 0, 0.18) transparent; /* Firefox */
    }
    .desc-scroll::-webkit-scrollbar {
        width: 4px;
    }
    .desc-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    .desc-scroll::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.18);
        border-radius: 9999px;
    }
    .desc-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 0, 0, 0.32);
    }

    
    .hover-scale {
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .hover-scale:hover {
        transform: scale(1.045);
        box-shadow: 0 10px 25px -8px rgba(0, 0, 0, .18);
    }

    
    .hover-glow {
        border: 2px solid transparent;
        transition: border-color .25s ease, box-shadow .25s ease;
    }
    .hover-glow:hover {
        border-color: #D10100;
        box-shadow: 0 0 12px rgba(209, 1, 0, .35);
    }

    
    .notif-fade-mask {
        mask-image: linear-gradient(to bottom, transparent 0, black 16px, black calc(100% - 28px), transparent 100%);
        -webkit-mask-image: linear-gradient(to bottom, transparent 0, black 16px, black calc(100% - 28px), transparent 100%);
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, .5) transparent;
    }
    .notif-fade-mask::-webkit-scrollbar {
        width: 5px;
    }
    .notif-fade-mask::-webkit-scrollbar-track {
        background: transparent;
    }
    .notif-fade-mask::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, .5);
        border-radius: 9999px;
    }

    
    [x-cloak] {
        display: none !important;
    }

    
    @keyframes notifPopIn {
        0% {
            opacity: 0;
            transform: translateY(-24px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .notif-pop-in {
        animation: notifPopIn 0.6s ease-out both;
    }

    
    .owl-hero-favorites .owl-nav {
        position: absolute;
        top: 50%;
        left: -14px;
        right: -14px;
        display: flex;
        justify-content: space-between;
        transform: translateY(-50%);
        pointer-events: none;
    }
    .owl-hero-favorites .owl-nav button.owl-prev,
    .owl-hero-favorites .owl-nav button.owl-next {
        pointer-events: auto;
        width: 28px;
        height: 28px;
        border-radius: 9999px;
        background: #fff;
        color: #D10100;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .25);
    }
    .owl-hero-favorites .owl-nav button.owl-prev:hover,
    .owl-hero-favorites .owl-nav button.owl-next:hover {
        background: #D10100;
        color: #fff;
    }
    .owl-hero-favorites.owl-carousel {
        position: relative;
    }

    
    .owl-banner.owl-carousel {
        position: relative;
    }

    
    .owl-banner .owl-dots {
        position: absolute;
        bottom: 16px;
        left: 0;
        right: 0;
        display: flex;
        justify-content: center;
        gap: 8px;
    }
    .owl-banner .owl-dots .owl-dot span {
        display: block;
        width: 8px;
        height: 8px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.5);
        transition: all .25s ease;
    }
    .owl-banner .owl-dots .owl-dot.active span {
        width: 22px;
        background: #fff;
    }
</style>
@endsection

@section('content-public')

{{-- ===== HERO ===== --}}
<section id="top" class="relative overflow-hidden rounded-br-[8rem] bg-gradient-to-l from-[#B50000] via-[#B50000] via-60% to-[#640003] text-white lg:rounded-br-[12rem]">
    @if(($activeNotifications ?? collect())->count())
        <div class="pointer-events-none absolute inset-x-0 top-4 z-30 flex justify-center px-4 lg:top-8">
            <div class="notif-fade-mask pointer-events-auto max-h-[460px] w-full max-w-md overflow-y-auto">
                <div class="flex flex-col gap-2 pb-10 pt-3">
                    @foreach($activeNotifications as $notif)
                    {{-- ===== notifikasi ===== --}}
                        <div x-data="{ show: false, settled: false }"
                            x-init="setTimeout(() => show = true, {{ 300 + ($loop->index * 200) }}); setTimeout(() => settled = true, {{ 3300 + ($loop->index * 200) }})"
                            x-show="show"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 -translate-y-6"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-90"
                            class="w-full shrink-0">
                            <div :class="settled ? 'opacity-80 hover:opacity-100' : 'opacity-100'"
                                class="overflow-hidden rounded-xl bg-white shadow-lg ring-1 ring-black/5 transition-opacity duration-700">
                                <div class="flex items-center justify-between gap-3 bg-primaryRed px-5 py-3">
                                    <h3 class="text-sm font-bold uppercase tracking-wide text-white">Informasi Surabaya</h3>
                                    <button @click="show = false"
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-white text-white hover:bg-white/10"
                                        aria-label="Tutup notifikasi">
                                        <i class="fa-solid fa-xmark text-xs"></i>
                                    </button>
                                </div>
                                <div class="bg-red-50 px-5 py-4 text-sm font-medium text-black-2">
                                    <p>{{ $notif->message }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 lg:grid-cols-2 lg:px-8 lg:py-24">
        <div>
            <h1 class="text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                Satu Portal Untuk Semua Layanan Kota.
            </h1>
            <p class="mt-4 max-w-lg text-sm text-white/85 sm:text-base">
                WargaKu menghubungkan warga dengan layanan kesehatan, pendidikan, perizinan, kesejahteraan sosial,
                dan pengaduan Pemerintah Kota Surabaya dalam satu aplikasi terpadu.
            </p>

            @php
                $isLoggedIn = auth()->check();

                if ($isLoggedIn) {
                    
                    $heroApps = \App\Models\Application::whereHas('t_bookmark', function ($q) {
                            $q->where('id_user', auth()->id())->where('favorite', true);
                        })
                        ->where('status', 'Active')
                        ->where('visibility', 'public')
                        ->with(['t_bookmark' => function ($q) {
                            $q->where('id_user', auth()->id())->where('favorite', true);
                        }])
                        ->get()
                        ->sortByDesc(function ($app) {
                            return optional($app->t_bookmark->first())->order;
                        })
                        ->values();
                } else {
                    
                    $heroApps = \App\Models\Application::withCount(['t_bookmark as bookmark_count' => function ($q) {
                            $q->where('favorite', true);
                        }])
                        ->where('status', 'Active')
                        ->where('visibility', 'public')
                        ->orderByDesc('bookmark_count')
                        ->take(20)
                        ->get()
                        ->filter(function ($app) {
                            return $app->bookmark_count > 0;
                        })
                        ->take(3)
                        ->values();
                }

                
                if ($heroApps->isEmpty()) {
                    $heroApps = $applicationCategories->flatMap->applications->take(6);
                }
            @endphp
            @if ($heroApps->count())
                <div class="mt-6">
                    @if ($heroApps->count() > 3)
                        <div class="owl-carousel owl-hero-favorites" style="max-width: 360px;">
                            @foreach ($heroApps as $app)
                                <a href="{{ $app->auth_url ?? '#' }}" target="_blank"
                                    class="hover-glow flex h-28 w-28 items-center justify-center rounded-2xl bg-white p-3 shadow-sm ring-1 ring-black/5"
                                    title="{{ $app->name }}">
                                    <img src="{{ $app->image }}" alt="{{ $app->name }}" class="max-h-[6.5rem] max-w-[6.5rem] object-contain">
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="flex items-center gap-3">
                            @foreach ($heroApps as $app)
                                <a href="{{ $app->auth_url ?? '#' }}" target="_blank"
                                    class="hover-glow flex h-28 w-28 items-center justify-center rounded-2xl bg-white p-3 shadow-sm ring-1 ring-black/5"
                                    title="{{ $app->name }}">
                                    <img src="{{ $app->image }}" alt="{{ $app->name }}" class="max-h-[6.5rem] max-w-[6.5rem] object-contain">
                                </a>
                            @endforeach
                        </div>
                    @endif
                    <p class="mt-2 text-xs text-white/70">
                        {{ $isLoggedIn ? 'Layanan favorit Anda' : 'Layanan paling banyak difavoritkan warga' }}
                    </p>
                </div>
            @endif

            <a href="#categories"
                class="hover-glow mt-8 inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-primaryRed shadow-lg hover:bg-white/90">
                Jelajahi Layanan <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="relative hidden items-start justify-center lg:flex">
            <img src="{{ asset('images/illustration/logo-wargaku.png') }}" alt="WargaKu"
                class="-mt-6 h-[24rem] w-[24rem] object-contain xl:h-[30rem] xl:w-[30rem]">
        </div>
    </div>
</section>

{{-- ===== BERITA & AGENDA ===== --}}
<section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h2 class="text-2xl font-bold text-black-2">Berita &amp; Agenda Kota Terkini</h2>
        <a href="{{ route('event') }}"
            class="hover-glow inline-flex items-center gap-2 rounded-full bg-primaryRed px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-800">
            Telusuri Lebih Lengkap <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div class="owl-carousel owl-banner">
        @forelse ($banner as $item)
            <div class="item relative h-[500px] overflow-hidden rounded-3xl bg-cover bg-center"
                style="background-image: url('{{ asset('storage/' . $item->image) }}');">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent"></div>
                <div class="header-text absolute bottom-8 left-8 right-8 text-white">
                    <span class="mb-3 inline-block rounded-full px-3 py-1 text-xs font-bold"
                        style="background-color: {{ $item->title_color }}">{{ $item->title }}</span>
                    <h2 class="mb-2 text-2xl font-bold">{{ $item->headline }}</h2>
                    <h3 class="text-sm font-normal text-white/85">{{ $item->description }}</h3>
                </div>
            </div>
        @empty
            <div class="item flex h-[500px] items-center justify-center overflow-hidden rounded-3xl bg-whiten text-body">
                Belum ada berita/agenda.
            </div>
        @endforelse
    </div>
</section>

{{-- ===== LAYANAN WARGAKU ===== --}}
<section class="bg-white py-16" id="categories">
    <div class="mx-auto max-w-7xl px-4 lg:px-8">
        <h2 class="mb-6 text-center text-2xl font-bold text-black-2 sm:text-3xl">Layanan Wargaku</h2>

        <div class="mx-auto mb-6 max-w-xl">
            <div class="relative">
                <input id="searchInput" type="search" placeholder="Cari ..."
                    class="w-full rounded-full border border-stroke bg-whiten py-3 pl-5 pr-12 text-sm focus:border-primaryRed focus:outline-none">
                <i class="fa-solid fa-magnifying-glass absolute right-5 top-1/2 -translate-y-1/2 text-body"></i>
            </div>
        </div>

        <ul class="event_filter mb-8">
            <li><a class="is_active" href="#!" id-category="0" data-filter="*">Tampilkan Semua</a></li>
            @foreach ($applicationCategories as $category)
                @if ($category->applications->count() > 0)
                    <li>
                        <a href="#!" id-category="{{ strtolower($category->id) }}"
                            data-filter=".{{ strtolower($category->name) }}">{{ $category->name }}</a>
                    </li>
                @endif
            @endforeach
        </ul>

      
        <div class="grid grid-cols-1 gap-6 event_box sm:grid-cols-2 lg:grid-cols-3" id="card-app"></div>
    </div>
</section>

{{-- ===== PETA FASILITAS KOTA ===== --}}
<section class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
    <div class="grid items-center gap-10 lg:grid-cols-2">
        <div>
            <h2 class="text-2xl font-bold text-black-2 sm:text-3xl">Peta Fasilitas Kota</h2>
            <p class="mt-3 text-sm text-body sm:text-base">
                Temukan lokasi Puskesmas, rumah sakit, halte, taman, hingga destinasi wisata terdekat.
                Semua titik fasilitas publik Kota Surabaya dalam satu peta interaktif.
            </p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('peta') }}?kategori=umum" class="rounded-full bg-red-50 px-4 py-2 text-xs font-semibold text-primaryRed hover:bg-red-100"><i class="fa-solid fa-wifi me-1"></i> Fasilitas Umum</a>
                <a href="{{ route('peta') }}?kategori=kesehatan" class="rounded-full bg-red-50 px-4 py-2 text-xs font-semibold text-primaryRed hover:bg-red-100"><i class="fa-solid fa-briefcase-medical me-1"></i> Fasilitas Kesehatan</a>
                <a href="{{ route('peta') }}?kategori=wisata" class="rounded-full bg-amber-50 px-4 py-2 text-xs font-semibold text-amber-600 hover:bg-amber-100"><i class="fa-solid fa-triangle-exclamation me-1"></i> Destinasi Wisata</a>
                <a href="{{ route('peta') }}?kategori=transportasi" class="rounded-full bg-red-50 px-4 py-2 text-xs font-semibold text-primaryRed hover:bg-red-100"><i class="fa-solid fa-bus me-1"></i> Transportasi</a>
            </div>
            <a href="{{ route('peta') }}"
                class="hover-glow mt-6 inline-flex items-center gap-2 rounded-full bg-primaryRed px-6 py-3 text-sm font-semibold text-white hover:bg-red-800">
                <i class="fa-solid fa-location-dot"></i> Buka Peta
            </a>
        </div>
        <div class="group relative h-72 overflow-hidden rounded-3xl ring-1 ring-stroke lg:h-80">
            <div id="mapPreview" class="h-full w-full bg-whiten"></div>
            <a href="{{ route('peta') }}"
                class="absolute inset-0 z-10 flex items-end justify-center bg-black/0 pb-4 transition group-hover:bg-black/10"
                aria-label="Buka peta interaktif">
                <span
                    class="translate-y-2 rounded-full bg-white px-4 py-2 text-xs font-semibold text-primaryRed opacity-0 shadow transition group-hover:translate-y-0 group-hover:opacity-100">
                    <i class="fa-solid fa-location-dot me-1"></i> Buka Peta Interaktif
                </span>
            </a>
        </div>
    </div>
</section>

{{-- ===== PANDUAN ===== --}}
<section id="hubungi-kami" class="scroll-mt-28 bg-primaryRed text-white">
    <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 py-16 lg:grid-cols-2 lg:px-8">
        <div>
            <h2 class="text-3xl font-bold sm:text-4xl lg:text-5xl">Panduan Menggunakan Wargaku</h2>
            <p class="mt-3 max-w-md text-base text-white/85">
                Belum familiar dengan aplikasi ini? Unduh panduan resmi untuk memahami cara mendaftar, memilih
                layanan, dan melacak status permohonan.
            </p>
            <a href="{{ route('downloads.guidebook') }}"
                class="hover-glow mt-6 inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-primaryRed hover:bg-white/90">
                <i class="fa-solid fa-file-pdf"></i> Panduan
            </a>
        </div>
          <div class="rounded-3xl bg-white/40 p-8 backdrop-blur-sm">
            <h3 class="text-4xl font-bold">Hubungi Kami</h3>
            <p class="text-3xl font-bold text-white">Pemerintahan Kota Surabaya</p>
            <p class="mt-3 text-xl font-semibold text-white/85">Jam operasional</p>
            <p class="mt-3 text-base text-white/85">08.00 - 16.00 WIB, Senin - Jumat</p>
            <p class="mt-2 text-base text-white/85"><i class="fa-solid fa-phone me-2"></i>(031) 5312144</p>
            <a href="https://wa.me/62812xxxxxxx?text=Halo%20WargaKu%2C%20saya%20ingin%20bertanya"
                target="_blank" rel="noopener"
                class="hover-glow mt-5 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-primaryRed hover:bg-white/90">
                Chat Kami
            </a>
        </div>
    </div>
</section>

@include('pages.dashboard.modal-survey')
@include('pages.dashboard.modal-konfirmasi-survey')
@include('pages.dashboard.modal-feedback-kuesioner')

@endsection

@section('script')

<script src="{{ asset('js/custom.js') }}"></script>
<script>
    
    (function () {
        const params = new URLSearchParams(window.location.search);
        const kategori = params.get('kategori');
        if (!kategori) return;

        const filterEl = document.querySelector('.event_filter');
        if (!filterEl) return;

        const target = Array.from(filterEl.querySelectorAll('a')).find(function (a) {
            const filterAttr = (a.getAttribute('data-filter') || '').replace('.', '').toLowerCase();
            return filterAttr.includes(kategori.toLowerCase());
        });

        if (target) target.click();
    })();
</script>


<script>
    if ($('.owl-hero-favorites').length) {
        $('.owl-hero-favorites').owlCarousel({
            items: 3,
            loop: true,
            nav: true,
            dots: false,
            margin: 12,
            touchDrag: true,
            mouseDrag: true,
            navText: [
                '<i class="fa-solid fa-chevron-left"></i>',
                '<i class="fa-solid fa-chevron-right"></i>',
            ],
        });
    }
</script>


<script>
    function initMapPreview() {
        const el = document.getElementById('mapPreview');
        if (!el || typeof google === 'undefined') return;

        new google.maps.Map(el, {
            center: { lat: -7.257472, lng: 112.752090 },
            zoom: 12,
            disableDefaultUI: true,
            gestureHandling: 'none',
            keyboardShortcuts: false,
            clickableIcons: false,
            styles: [
                { featureType: 'poi', stylers: [{ visibility: 'off' }] }
            ]
        });
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDn3_LnIwIGOrAQZbzXfWtfX_guFBrxbqM&v=weekly&callback=initMapPreview" async defer></script>
@endsection