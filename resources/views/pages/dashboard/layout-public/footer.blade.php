{{-- ===== FOOTER ===== --}}
<footer class="footer-wargaku bg-[#444444] text-white">
    <div class="mx-auto max-w-7xl px-4 py-16 lg:px-8">
        <div class="grid grid-cols-1 gap-y-10 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.3fr] lg:gap-x-12">

            {{-- Brand --}}
            <div class="max-w-xs">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images\illustration\logo-wargaku.png') }}" alt="WargaKu" class="h-14 w-auto shrink-0">
                    <div>
                        <h3 class="text-2xl font-extrabold leading-tight">WargaKu</h3>
                        <p class="mt-0.5 text-sm text-white/60">Pemerintah Kota Surabaya</p>
                    </div>
                </div>
                <p class="mt-3 text-sm leading-relaxed text-white/70 text-left">
                    Aplikasi resmi untuk mengakses berbagai layanan publik yang disediakan oleh
                    Pemerintah Kota Surabaya.
                </p>
                <div class="mt-5 flex items-center gap-3">
                    <a href="https://www.facebook.com/sapawargakotasurabaya/?locale=id_ID" target="_blank"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/40 text-sm no-underline transition hover:border-white hover:bg-white/10">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.youtube.com/user/MediaCenterPemkotSby" target="_blank"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/40 text-sm no-underline transition hover:border-white hover:bg-white/10">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                    <a href="https://x.com/sapawargasby" target="_blank"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/40 text-sm no-underline transition hover:border-white hover:bg-white/10">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                    <a href="https://www.instagram.com/sapawargasby/" target="_blank"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/40 text-sm no-underline transition hover:border-white hover:bg-white/10">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://www.tiktok.com/@sapawargasby" target="_blank"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-white/40 text-sm no-underline transition hover:border-white hover:bg-white/10">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                </div>
            </div>

            {{-- Layanan --}}
            <div>
                <h4 class="text-base font-bold uppercase tracking-wide">Layanan</h4>
                <ul class="mt-4 space-y-3 text-sm uppercase tracking-wide text-white/70 list-none pl-0">
                    <li><a href="{{ route('landing.index') }}?kategori=kesehatan#categories" class="no-underline transition hover:text-white">Kesehatan</a></li>
                    <li><a href="{{ route('landing.index') }}?kategori=pendidikan#categories" class="no-underline transition hover:text-white">Pendidikan</a></li>
                    <li><a href="{{ route('landing.index') }}?kategori=kemiskinan#categories" class="no-underline transition hover:text-white">Kemiskinan</a></li>
                    <li><a href="{{ route('landing.index') }}?kategori=pengaduan#categories" class="no-underline transition hover:text-white">Pengaduan</a></li>
                    <li><a href="{{ route('landing.index') }}?kategori=perizinan#categories" class="no-underline transition hover:text-white">Perizinan</a></li>
                </ul>
            </div>

         
            {{-- Tentang --}}
            <div>
                <h4 class="text-base font-bold uppercase tracking-wide">Tentang</h4>
                <ul class="mt-4 space-y-3 text-sm uppercase tracking-wide text-white/70 list-none pl-0">
                    <li><a href="#tentang-kami">Tentang Kami</a></li>
                    <li><a href="{{ route('landing.faq') }}" class="no-underline transition hover:text-white">FAQ</a></li>                    
                    <li><a href="#" class="no-underline transition hover:text-white">Bantuan</a></li>
                    <li><a href="{{ route('downloads.guidebook') }}" class="no-underline transition hover:text-white">Panduan</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h4 class="text-base font-bold uppercase tracking-wide">Kontak</h4>
                <ul class="mt-4 space-y-3 text-sm text-white/70 list-none pl-0">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot mt-0.5"></i>
                        <span>Jl. Jimerto No. 25-27, Ketabang, Kec. Genteng, Kota Surabaya, Jawa Timur 60272</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-envelope mt-0.5"></i>
                        <span>dinkominfo@surabaya.go.id</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-envelope mt-0.5"></i>
                        <span>mediacenter@surabaya.go.id</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-link mt-0.5"></i>
                        <a href="https://www.surabaya.go.id/" target="_blank"
                            class="break-all underline decoration-white/40 transition hover:text-white">https://www.surabaya.go.id/</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-16">
            <p class="text-sm">Copyright &copy; {{ date('Y') }} WargaKu. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>

    footer.footer-wargaku {
        margin-top: 0;
        min-height: auto;
        border-radius: 0;
    }
    footer.footer-wargaku::before {
        content: none;
    }

    footer.footer-wargaku a {
        color: inherit;
        text-decoration: none;
    }
    footer.footer-wargaku a:hover {
        color: #ffffff;
    }
</style>