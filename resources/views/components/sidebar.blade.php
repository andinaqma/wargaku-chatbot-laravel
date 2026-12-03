<aside :class="[
    sidebarToggle ? 'translate-x-0' : '-translate-x-full',
    isCollapsed ? 'w-16' : 'w-72'
]"
    class="fixed left-0 top-0 z-50 flex h-screen flex-col overflow-hidden bg-gradient-to-b from-red-800 to-red-900 shadow-xl transition-all duration-300 ease-in-out lg:static lg:translate-x-0"
    @click.outside="sidebarToggle = false" x-data="{ isCollapsed: false }">

    <!-- Sidebar Header Section -->
    <div class="relative border-b border-white/10 px-4 py-4">
        <!-- Logo and Title -->
        <div class="flex items-center gap-3" x-show="!isCollapsed" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-x-10" x-transition:enter-end="opacity-100 translate-x-0">
            <a href="{{ auth()->user()->hasRole(['Asisten','OPD']) ? '#' : route('landing.index') }}" class="flex items-center">
                <img class="h-10 w-10 rounded-lg shadow-lg" src="{{ url('images/logo/wargaku_photo.png') }}"
                    alt="Logo" />
                <h1 class="ml-2 text-2xl font-bold text-white">Warga<span class="text-yellow-300">Ku</span></h1>
            </a>

            <button class="ml-auto block lg:hidden rounded-full p-1 hover:bg-white/10 transition-colors"
                @click.stop="sidebarToggle = !sidebarToggle">
                <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Collapsed Logo -->
        <div class="flex justify-center py-2" x-show="isCollapsed" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <a href="{{ route('landing.index') }}" class="flex items-center justify-center">
                <img class="h-8 w-8 rounded-lg shadow-lg" src="{{ url('images/logo/wargaku_photo.png') }}"
                    alt="Logo" />
            </a>
        </div>

        <!-- Collapse Button - Absolute Positioned -->
        <button
            class="absolute -right-3 top-12 flex h-6 w-6 items-center justify-center rounded-full bg-white text-red-800 shadow-md hover:bg-gray-100"
            @click="isCollapsed = !isCollapsed">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"
                    x-show="!isCollapsed" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"
                    x-show="isCollapsed" />
            </svg>
        </button>
    </div>

    <!-- Sidebar Menu Content -->
    <div class="no-scrollbar flex flex-col overflow-y-auto py-2 h-full">
        <!-- Main Navigation -->
        <nav class="px-3 py-4" x-data="{ selected: $persist('Dashboard') }">
            <!-- Menu Item: Dashboard -->
            <div class="mb-2 px-4 py-2" x-show="!isCollapsed">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-white">NAVIGASI UTAMA</h3>
            </div>

            <!-- Full Menu -->
            <div x-show="!isCollapsed" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <ul class="mb-6 space-y-1.5">
                    <!-- Beranda -->
                    <li>
                        <a href="{{ route('dashboard.index') }}"
                            class="group flex items-center gap-2.5 rounded-lg px-4 py-3 font-medium text-white hover:bg-white/10 active:bg-white/15 {{ request()->routeIs('dashboard.index') ? 'bg-white/20' : '' }}">
                            <span
                                class="flex h-5 w-5 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                <i class="fa-solid fa-home text-sm"></i>
                            </span>
                            <span>Beranda</span>
                        </a>
                    </li>

                    <!-- Panduan -->
                    {{-- <li>
                        <a href="{{ route('dashboard.panduan') }}"
                            class="group flex items-center gap-2.5 rounded-lg px-4 py-3 font-medium text-white hover:bg-white/10 active:bg-white/15 {{ request()->routeIs('dashboard.panduan') ? 'bg-white/20' : '' }}">
                            <span
                                class="flex h-5 w-5 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                <i class="fa-solid fa-book text-sm"></i>
                            </span>
                            <span>Panduan</span>
                        </a>
                    </li> --}}

                    <!-- Dynamic Menu Items -->
                    @foreach ($menus as $menu)
                        @if (array_key_exists('sub_menu', $menu))
                            <!-- Dropdown Menu -->
                            <li x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="group flex w-full items-center justify-between rounded-lg px-4 py-3 font-medium text-white hover:bg-white/10 active:bg-white/15">
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-5 w-5 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                            <i class="{{ $menu['icon'] }} text-sm"></i>
                                        </span>
                                        <span>{{ $menu['title'] }}</span>
                                    </div>
                                    <span class="shrink-0 transition-transform" :class="open ? 'rotate-180' : ''">
                                        <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </button>

                                <div class="mt-1 space-y-1 px-4" x-show="open" x-collapse>
                                    @foreach ($menu['sub_menu'] as $sub_menu)
                                        <a href="{{ route($sub_menu['href']) }}"
                                            class="flex items-center gap-2 rounded-md px-4 py-2 text-sm font-medium text-gray-200 hover:bg-white/10 hover:text-white {{ request()->routeIs($sub_menu['href']) ? 'bg-white/10 text-white' : '' }}">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-300"></span>
                                            <span>{{ $sub_menu['title'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </li>
                        @else
                            <!-- Regular Menu Item -->
                            <li>
                                <a href="{{ route($menu['href']) }}"
                                    class="group flex items-center gap-2.5 rounded-lg px-4 py-3 font-medium text-white hover:bg-white/10 active:bg-white/15 {{ request()->routeIs($menu['href']) ? 'bg-white/20' : '' }}">
                                    <span
                                        class="flex h-5 w-5 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                        <i class="{{ $menu['icon'] }} text-sm"></i>
                                    </span>
                                    <span>{{ $menu['title'] }}</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>

                <!-- OTHERS Group -->
                <div class="mb-2 px-4 py-2">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-white">LAINNYA</h3>
                </div>

                <ul class="mb-6 space-y-1.5">
                    <!-- Akun Saya -->
                    <li>
                        <a href="{{ route('dashboard.account.index') }}"
                            class="group flex items-center gap-2.5 rounded-lg px-4 py-3 font-medium text-white hover:bg-white/10 active:bg-white/15 {{ request()->routeIs('dashboard.account.index') ? 'bg-white/20' : '' }}">
                            <span
                                class="flex h-5 w-5 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                <i class="fa-solid fa-user text-sm"></i>
                            </span>
                            <span>Akun Saya</span>
                        </a>
                    </li>

                    <!-- Halaman Utama -->
                    @if (!auth()->user()->hasRole(['Asisten','OPD']))
                    <li>
                        <a href="{{ route('landing.index') }}"
                            class="group flex items-center gap-2.5 rounded-lg px-4 py-3 font-medium text-white hover:bg-white/10 active:bg-white/15 {{ request()->routeIs('landing.index') ? 'bg-white/20' : '' }}">
                            <span
                                class="flex h-5 w-5 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                <i class="fa-solid fa-home text-sm"></i>
                            </span>
                            <span>Halaman Utama</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

            <!-- Collapsed Menu Icons Only -->
            <div class="px-2" x-show="isCollapsed" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <ul class="flex flex-col items-center space-y-3 py-3">
                    <!-- Beranda -->
                    <li class="w-full">
                        <a href="{{ route('dashboard.index') }}"
                            class="group flex flex-col items-center justify-center rounded-lg py-3 hover:bg-white/10 {{ request()->routeIs('dashboard.index') ? 'bg-white/20' : '' }}">
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                <i class="fa-solid fa-home"></i>
                            </span>
                        </a>
                    </li>

                    <!-- Panduan -->
                    <li class="w-full">
                        <a href="{{ route('dashboard.panduan') }}"
                            class="group flex flex-col items-center justify-center rounded-lg py-3 hover:bg-white/10 {{ request()->routeIs('dashboard.panduan') ? 'bg-white/20' : '' }}">
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                <i class="fa-solid fa-book"></i>
                            </span>
                        </a>
                    </li>

                    <!-- Divider -->
                    <li class="w-full">
                        <div class="border-t border-white/10 my-2"></div>
                    </li>

                    <!-- Dynamic Menu Icons -->
                    @foreach ($menus as $menu)
                        @if (!array_key_exists('sub_menu', $menu))
                            <li class="w-full">
                                <a href="{{ route($menu['href']) }}"
                                    class="group flex flex-col items-center justify-center rounded-lg py-3 hover:bg-white/10 {{ request()->routeIs($menu['href']) ? 'bg-white/20' : '' }}">
                                    <span
                                        class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                        <i class="{{ $menu['icon'] }}"></i>
                                    </span>
                                </a>
                            </li>
                        @endif
                    @endforeach

                    <!-- Divider -->
                    <li class="w-full">
                        <div class="border-t border-white/10 my-2"></div>
                    </li>

                    <!-- Akun Saya -->
                    <li class="w-full">
                        <a href="{{ route('dashboard.account.index') }}"
                            class="group flex flex-col items-center justify-center rounded-lg py-3 hover:bg-white/10 {{ request()->routeIs('dashboard.account.index') ? 'bg-white/20' : '' }}">
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                <i class="fa-solid fa-user"></i>
                            </span>
                        </a>
                    </li>

                    <!-- Halaman Utama -->
                    <li class="w-full">
                        <a href="{{ route('landing.index') }}"
                            class="group flex flex-col items-center justify-center rounded-lg py-3 hover:bg-white/10 {{ request()->routeIs('landing.index') ? 'bg-white/20' : '' }}">
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/10 text-white group-hover:bg-white/20">
                                <i class="fa-solid fa-home"></i>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <!-- Footer -->
    <div class="mt-auto border-t border-white/10 px-4 py-4" x-show="!isCollapsed">
        <div class="flex items-center gap-3">
            {{-- <div class="h-10 w-10 overflow-hidden rounded-full bg-white/10">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=ffffff" alt="User"
                    class="h-full w-full object-cover" />
            </div>
            <div>
                <h4 class="text-sm font-medium text-white">@auth('web')
                    {{ Auth::user()->name }}
                    @else
                    {{ session('user')->name }}
                    @endauth</h4>
                <p class="text-xs text-gray-400"> {{ Auth::user()->role }}</p>
            </div>
            <button data-modal-target="logout-modal" data-modal-toggle="logout-modal"
                class="ml-auto rounded-full p-1.5 text-white hover:bg-white/10 hover:text-white ">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button> --}}
        </div>
    </div>
</aside>
