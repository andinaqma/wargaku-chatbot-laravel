<!DOCTYPE html>
<html lang="en">
@include('pages.dashboard.layout-public.header')
@yield('style')
<body class="bg-white">
    <a href="#main-content" class="skip-to-content-link">Lompat ke konten utama</a>

    <div id="a11y-page-scope">
        <!-- ***** Preloader Start ***** -->
        <div id="js-preloader" class="js-preloader">
            <div class="preloader-inner">
                <span class="dot"></span>
                <div class="dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
        <!-- ***** Preloader End ***** -->
        <!-- ***** Header Area Start ***** -->
        @include('pages.dashboard.layout-public.header-menu')
        <!-- ***** Header Area End ***** -->
        {{-- Content --}}
        <main id="main-content" tabindex="-1">
            @yield('content-public')
        </main>
        {{-- Content --}}
        @include('pages.dashboard.logout-modal')
        @include('pages.dashboard.modal-gamis')
        {{-- Footer --}}
        @php
            $segment1 = request()->segment(1);
        @endphp
        @if ($segment1 != 'peta')
            @include('pages.dashboard.layout-public.footer')
        @endif
    </div>

    @include('components.accessibility-widget')
     
    <script src="https://cdn.jsdelivr.net/npm/sienna-accessibility@latest/dist/sienna-accessibility.umd.js"
            data-position="bottom-left"
            data-asw-lang="id"
            defer></script>

    <!-- Scripts -->
    @include('pages.dashboard.layout-public.scripts')
    <x-chatbot-widget />
</body>
</html>