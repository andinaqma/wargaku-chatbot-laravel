<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        Dashboard Admin
    </title>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">

    @vite('resources/css/app.css')
    @routes
    @livewireStyles
    <style>
        .check-bookmark:checked[type="checkbox"] {
            background-image: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" width="2391px" height="2391px" version="1.1" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd" clip-rule="evenodd"%0AviewBox="0 0 1285.12 1285.12" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:xodm="http://www.corel.com/coreldraw/odm/2003"%3E%3Cg id="Layer_x0020_1"%3E%3Cmetadata id="CorelCorpID_0Corel-Layer"/%3E%3Crect fill="none" width="1285.12" height="1285.12"/%3E%3Cpath fill="%23d10100" fill-rule="nonzero" d="M320.09 1072.52l0 -779.31c0,-44.5 36.11,-80.61 80.62,-80.61l483.7 0c44.51,0 80.62,36.11 80.62,80.61l0 779.31 -322.47 -188.11 -322.47 188.11z"/%3E%3C/g%3E%3C/svg%3E') !important;
            border: none !important;
        }

        .check-bookmark {
            width: 1.75rem;
            height: 1.75rem;
            margin-top: -0.125rem;
            vertical-align: top;
            background-color: transparent;
            background-image: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" width="2391px" height="2391px" version="1.1" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd" clip-rule="evenodd"%0AviewBox="0 0 1285.12 1285.12" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:xodm="http://www.corel.com/coreldraw/odm/2003"%3E%3Cg id="Layer_x0020_1"%3E%3Cmetadata id="CorelCorpID_0Corel-Layer"/%3E%3Cg id="_2618192718160"%3E%3Crect fill="none" width="1285.12" height="1285.12"/%3E%3Cpath fill="%23A1A1A1" fill-rule="nonzero" d="M320.09 1072.52l0 -779.31c0,-44.5 36.11,-80.61 80.62,-80.61l483.7 0c44.51,0 80.62,36.11 80.62,80.61l0 779.31 -322.47 -188.11 -322.47 188.11z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E') !important;
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            border: none !important;
            appearance: none;
            print-color-adjust: exact;
        }
    </style>
    {{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}
    {{-- Chart JS --}}
    {{-- <script src="{{ asset('vendor/chart.js/chart.js') }}"></script> --}}

</head>

<body x-data="{ 'page': '{{ $page }}', 'loaded': true, 'darkMode': false, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }">
    <!-- ===== Preloader Start ===== -->
    @include('components.preloader')
    <!-- ===== Preloader End ===== -->
    <!-- ===== Page Wrapper Start ===== -->
    <div class="flex h-screen overflow-hidden">
        <!-- ===== Sidebar Start ===== -->
        <x-sidebar />
        <!-- ===== Sidebar End ===== -->
        <!-- ===== Content Area Start ===== -->
        <div class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden">
            <!-- ===== Header Start ===== -->
            <x-header />
            <!-- ===== Header End ===== -->

            <!-- ===== Main Content Start ===== -->
            <main>
                <div class="flex flex-col min-h-screen">
                    <div class="flex-grow">
                        <div class="mx-auto max-w-screen-2xl p-7 md:p-10 2xl:p-15">
                            <!-- Your main content here -->
                            {{ $slot }}
                        </div>
                    </div>
                    <x-footer />
                </div>
            </main>

            <!-- ===== Main Content End ===== -->
        </div>
        <!-- ===== Content Area End ===== -->
    </div>

    <x-logout-modal></x-logout-modal>
    <!-- ===== Page Wrapper End ===== -->
    <script src="https://kit.fontawesome.com/728000543f.js" crossorigin="anonymous"></script>
    @vite('resources/js/app.js')
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    @stack('js')
    @livewireScripts

    {{-- MODAL GLOBAL --}}
    @include('components.dashboard-modal')

</body>

</html>
