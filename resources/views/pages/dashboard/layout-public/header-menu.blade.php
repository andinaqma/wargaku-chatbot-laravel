<header x-data="{ mobileOpen: false, infoOpen: false, userOpen: false }"
    class="sticky top-0 z-[999] bg-[#B50000] shadow-md {{ Route::is('landing.index', 'peta') ? '' : 'header-scrolled' }}">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 lg:px-8">

        {{-- Logo --}}
        <a href="{{ route('landing.index') }}" class="flex shrink-0 items-center gap-2">
            <img src="{{ asset('images/illustration/logo-wargaku.png') }}" alt="Wargaku" class="h-9 w-9 object-contain transition-transform duration-300 hover:rotate-6 hover:scale-110">
            <span class="text-lg font-bold text-white">WargaKu</span>
        </a>

        {{-- Desktop menu --}}
        <nav class="hidden items-center gap-6 lg:flex">
            <a href="{{ route('landing.index') }}#top"
                class="nav-underline flex items-center gap-1.5 text-sm font-medium text-white/90 hover:text-white">
                <i class="fa-solid fa-house"></i> Beranda
            </a>
            <a href="{{ route('event') }}"
                class="nav-underline flex items-center gap-1.5 text-sm font-medium text-white/90 hover:text-white {{ Route::is('event') ? 'text-white' : '' }}">
                <i class="fa-solid fa-newspaper"></i> Berita &amp; Agenda
            </a>
            <a href="{{ route('landing.index') }}#categories"
                class="nav-underline flex items-center gap-1.5 text-sm font-medium text-white/90 hover:text-white">
                <i class="fa-solid fa-list-check"></i> Layanan
            </a>
            <a href="{{ route('downloads.guidebook') }}"
                class="nav-underline flex items-center gap-1.5 text-sm font-medium text-white/90 hover:text-white">
                <i class="fa-solid fa-book"></i> Panduan
            </a>

            {{-- Informasi dropdown --}}
                 <div class="relative" @click.outside="infoOpen = false" @keydown.escape.window="infoOpen = false">
                    <button @click="infoOpen = !infoOpen"
                    class="nav-underline flex items-center gap-1.5 text-sm font-medium text-white/90 hover:text-white {{ Route::is('informasi') ? 'text-white' : '' }}">
                    <i class="fa-solid fa-circle-info"></i> Informasi
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="infoOpen ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="infoOpen" x-transition x-cloak
                    class="absolute left-0 mt-3 w-52 overflow-hidden rounded-xl bg-white py-2 shadow-lg">
                    <a href="{{ route('informasi') }}" class="block px-4 py-2 text-sm text-black-2 hover:bg-whiten">Informasi Kota</a>
                    <a href="{{ route('peta') }}" class="block px-4 py-2 text-sm text-black-2 hover:bg-whiten">Peta</a>
                </div>
            </div>
        </nav>

        {{-- Right side: auth--}}
        <div class="hidden items-center gap-4 lg:flex">
            @if(($activeNotifications ?? collect())->count())
                <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false" @keydown.escape.window="notifOpen = false">
                    <button @click="notifOpen = !notifOpen" class="nav-underline relative p-2 text-white/90 hover:text-white" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell text-lg"></i>
                    <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-white"></span>
                </button>
                <div x-show="notifOpen" x-transition x-cloak
                    class="absolute right-0 z-40 mt-3 w-72 rounded-xl bg-white p-3 shadow-lg">
                    <p class="mb-2 text-sm font-semibold text-black-2">Notifikasi</p>
                    <div class="max-h-72 space-y-2 overflow-y-auto">
                        @foreach($activeNotifications as $notif)
                            <div class="rounded-lg bg-whiten px-3 py-2 text-sm text-black-2">
                                {{ $notif->message }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
            @auth
                @if (auth()->user()->hasAnyRole(['Admin', 'sdo']))
                    <a href="{{ route('dashboard.index') }}" class="nav-underline text-sm font-medium text-white/90 hover:text-white">
                        <i class="fa-solid fa-layer-group me-1"></i> Dashboard
                    </a>
                @endif
                    <div class="relative" @click.outside="userOpen = false" @keydown.escape.window="userOpen = false">
                        <button @click="userOpen = !userOpen" class="nav-underline flex items-center gap-1.5 text-sm font-medium text-white">
                        <i class="fa-solid fa-circle-user text-lg"></i> {{ Str::limit(auth()->user()->name, 14) }}
                        <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="userOpen ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="userOpen" x-transition x-cloak
                        class="absolute right-0 mt-3 w-48 overflow-hidden rounded-xl bg-white py-2 shadow-lg">
                        @if (!auth()->user()->hasAnyRole(['OPD', 'Asisten']))
                            <a href="{{ route('dashboard.profile') }}" class="block px-4 py-2 text-sm text-black-2 hover:bg-whiten">
                                <i class="fa-solid fa-user me-2"></i>Profile
                            </a>
                            <a href="{{ route('dashboard.change-password') }}" class="block px-4 py-2 text-sm text-black-2 hover:bg-whiten">
                                <i class="fa-solid fa-lock me-2"></i>Ubah Password
                            </a>
                            <a href="{{ route('bookmark') }}" class="block px-4 py-2 text-sm text-black-2 hover:bg-whiten">
                                <i class="fa-solid fa-bookmark me-2"></i>Bookmark
                            </a>
                        @endif
                        <button type="button" data-target-logout-modal
                            class="block w-full px-4 py-2 text-left text-sm text-danger hover:bg-whiten">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                        </button>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="nav-underline flex items-center gap-1.5 text-sm font-medium text-white/90 hover:text-white">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                </a>
            @endauth
        </div>

        {{-- Mobile toggle --}}
        <button @click="mobileOpen = !mobileOpen" class="text-white lg:hidden" aria-label="Menu">
            <i class="fa-solid fa-bars text-xl" x-show="!mobileOpen"></i>
            <i class="fa-solid fa-xmark text-xl" x-show="mobileOpen" x-cloak></i>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div x-show="mobileOpen" x-transition x-cloak class="border-t border-white/20 bg-[#B50000] px-4 py-4 lg:hidden">
        <div class="flex flex-col gap-3">
            <a href="{{ route('landing.index') }}#top" class="text-sm font-medium text-white"><i class="fa-solid fa-house me-2"></i>Beranda</a>
            <a href="{{ route('event') }}" class="text-sm font-medium text-white"><i class="fa-solid fa-newspaper me-2"></i>Berita &amp; Agenda</a>
            <a href="{{ route('landing.index') }}#categories" class="text-sm font-medium text-white"><i class="fa-solid fa-list-check me-2"></i>Layanan</a>
            <a href="{{ route('downloads.guidebook') }}" class="text-sm font-medium text-white"><i class="fa-solid fa-book me-2"></i>Panduan</a>
            <a href="{{ route('informasi') }}" class="text-sm font-medium text-white"><i class="fa-solid fa-circle-info me-2"></i>Informasi</a>
            <div class="my-1 border-t border-white/20"></div>
            @if(($activeNotifications ?? collect())->count())
            <div x-data="{ notifOpen: false }">
                <button @click="notifOpen = !notifOpen" class="flex w-full items-center justify-between text-sm font-medium text-white">
                    <span><i class="fa-solid fa-bell me-2"></i>Notifikasi</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="notifOpen ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="notifOpen" x-transition x-cloak class="mt-2 space-y-2 pl-2">
                    @foreach($activeNotifications as $notif)
                        <div class="rounded-lg bg-white/10 px-3 py-2 text-sm text-white">
                            {{ $notif->message }}
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
            @auth
                @if (auth()->user()->hasAnyRole(['Admin', 'sdo']))
                    <a href="{{ route('dashboard.index') }}" class="text-sm font-medium text-white"><i class="fa-solid fa-layer-group me-2"></i>Dashboard</a>
                @endif
                @if (!auth()->user()->hasAnyRole(['OPD', 'Asisten']))
                    <a href="{{ route('dashboard.profile') }}" class="text-sm font-medium text-white"><i class="fa-solid fa-user me-2"></i>Profile</a>
                    <a href="{{ route('bookmark') }}" class="text-sm font-medium text-white"><i class="fa-solid fa-bookmark me-2"></i>Bookmark</a>
                @endif
                <button type="button" data-target-logout-modal class="text-left text-sm font-medium text-white">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                </button>
            @else
                <a href="{{ route('login') }}" class="text-sm font-medium text-white"><i class="fa-solid fa-right-to-bracket me-2"></i>Masuk</a>
            @endauth
        </div>
    </div>
</header>

<style>
    /* Menu utama sedikit membesar pas di-hover */
    .nav-underline {
        transition: transform .2s ease;
        display: inline-flex;
    }
    .nav-underline:hover {
        transform: scale(1.08);
    }


    header.header-scrolled {
        border-radius: 0 0 50px 0;
        transition: border-radius .3s ease;
    }
</style>