<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

    <title>Wargaku</title>

    <!-- Bootstrap core CSS -->
    {{-- <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet"> --}}

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/templatemo-scholar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link href="{{ asset('images/illustration/logo-wargaku.png') }}" rel="icon">

    <!--TemplateMo 586 Scholar https://templatemo.com/tm-586-scholar -->

    <style>
        .text-truncate-3 {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: justify;
        }

        .h-100px {
            height: 100px;
        }

        .scroll {
            overflow: hidden;
            position: relative;
        }

        .scrollable-content {
            width: 100%;
            height: 100%;
            overflow-y: auto;
            position: absolute;
            top: 0;
            left: 0;
            scrollbar-width: thin;
            /* Untuk Firefox */
            scrollbar-color: rgba(0, 0, 0, 0.5) transparent;
            /* Untuk Firefox */
        }

        /* Untuk Webkit (Chrome, Safari) */
        .scrollable-content::-webkit-scrollbar {
            width: 8px;
            /* Lebar scrollbar */
        }

        .scrollable-content::-webkit-scrollbar-track {
            background: transparent;
            /* Latar belakang track */
        }

        .scrollable-content::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0);
            /* Warna thumb */
            border-radius: 10px;
            /* Sudut membulat */
        }

        .scrollable-content::-webkit-scrollbar-thumb:hover {
            background-color: rgba(0, 0, 0, 0);
            /* Warna saat hover */
        }

        .text-justify {
            text-align: justify !important;
        }

        /* FLOATING :: WEB */
        #floating-button {
            width: 55px;
            height: 55px;
            border-radius: 50% 50% 50% 20%;
            background: #15ad4d;
            position: fixed;
            bottom: 30px;
            right: 30px;
            cursor: pointer;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.2);
        }

        .contact {
            color: white;
            position: absolute;
            top: 5px;
            display: block;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            padding: 0;
            margin: 0;
            line-height: 55px;
            font-size: 38px;
            font-family: "Roboto";
            font-weight: 300;
            animation: plus-out 0.3s;
            transition: all 0.3s;
        }

        #container-floating {
            position: fixed;
            width: 70px;
            height: 70px;
            bottom: 30px;
            right: 30px;
            z-index: 50;
        }

        #container-floating:hover {
            /* height: 400px; */
            /* width: 90px; */
            padding: 30px;
            height: 260px;
            width: 60px;
        }

        #container-floating:hover .contact {
            animation: plus-in 0.15s linear;
            animation-fill-mode: forwards;
        }

        .edit {
            position: absolute;
            top: 7px;
            display: block;
            bottom: 0;
            left: 0;
            display: block;
            right: 0;
            padding: 0;
            opacity: 0;
            margin: auto;
            line-height: 65px;
            transform: rotateZ(-70deg);
            transition: all 0.3s;
            animation: edit-out 0.3s;
        }

        #container-floating:hover .edit {
            animation: edit-in 0.2s;
            animation-delay: 0.1s;
            animation-fill-mode: forwards;
        }

        @keyframes edit-in {
            from {
                opacity: 0;
                transform: rotateZ(-70deg);
            }

            to {
                opacity: 1;
                transform: rotateZ(0deg);
            }
        }

        @keyframes edit-out {
            from {
                opacity: 1;
                transform: rotateZ(0deg);
            }

            to {
                opacity: 0;
                transform: rotateZ(-70deg);
            }
        }

        @keyframes plus-in {
            from {
                opacity: 1;
                transform: rotateZ(0deg);
            }

            to {
                opacity: 0;
                transform: rotateZ(180deg);
            }
        }

        @keyframes plus-out {
            from {
                opacity: 0;
                transform: rotateZ(180deg);
            }

            to {
                opacity: 1;
                transform: rotateZ(0deg);
            }
        }

        .floating-item-vertical {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            position: fixed;
            z-index: 300;
            transform: scale(0);
            cursor: pointer;
            background: #15ad4d;
            right: 30px;
            animation-delay: 0.2s;
            animation: bounce-out-nds 0.3s linear;
            animation-fill-mode: forwards;
        }

        .nds {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            position: fixed;
            z-index: 300;
            transform: scale(0);
            cursor: pointer;
        }

        .nd1 {
            background: #15ad4d;
            right: 30px;
            bottom: 110px;
            animation-delay: 0.2s;
            animation: bounce-out-nds 0.3s linear;
            animation-fill-mode: forwards;
        }

        .nd3 {
            background: #15ad4d;
            right: 30px;
            bottom: 170px;
            animation-delay: 0.15s;
            animation: bounce-out-nds 0.15s linear;
            animation-fill-mode: forwards;
        }

        .nd4 {
            background: #15ad4d;
            right: 30px;
            bottom: 230px;
            animation-delay: 0.1s;
            animation: bounce-out-nds 0.1s linear;
            animation-fill-mode: forwards;
        }

        @keyframes bounce-nds {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes bounce-out-nds {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(0);
            }
        }

        #container-floating:hover .floating-item-vertical {
            animation: bounce-nds 0.25s linear;
            animation-fill-mode: forwards;
        }

        .letter {
            font-size: 23px;
            color: white;
            position: absolute;
            left: 0;
            right: 0;
            margin: 0;
            top: 0;
            bottom: 0;
            text-align: center;
            line-height: 40px;
        }

        .letter-text {
            color: white;
            position: absolute;
            left: 0;
            right: 0;
            margin: 0;
            top: 18px;
            bottom: 0;
            text-align: center;
            line-height: 40px;
        }

        .reminder {
            position: absolute;
            left: 0;
            right: 0;
            margin: auto;
            top: 0;
            bottom: 0;
            line-height: 40px;
        }

        .profile {
            border-radius: 50%;
            width: 40px;
            position: absolute;
            top: 0;
            bottom: 0;
            margin: auto;
            right: 20px;
        }

        iframe {
            height: calc(100vh - 4px);
            width: calc(100vw - 4px);
            box-sizing: border-box;
            margin-top: 80px;
        }

        .header-area {
            background-color: #ff5f5f !important;
            border-radius: 0px 0px 25px 25px;
            height: 80px !important;
            position: fixed !important;
            top: 0 !important;
            left: 0;
            right: 0;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.15) !important;
            -webkit-transition: all .5s ease 0s;
            -moz-transition: all .5s ease 0s;
            -o-transition: all .5s ease 0s;
            transition: all .5s ease 0s;
        }
    </style>
</head>

<body>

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

    <div class="modal fade" id="logoutModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('logout') }}" method="GET" id="logout">
                </form>
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin ingin keluar?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger"onclick="document.getElementById('logout').submit()">Ya</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->

    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav d-flex align-items-center">
                        <!-- ***** Logo Start ***** -->
                        <a href="{{ route('landing.index') }}" class="logo">
                            <div class=" d-flex align-items-center">
                                <img src="{{ asset('images/illustration/logo-wargaku.png') }}" alt=""
                                    class="me-3" style="width: 80px;">
                                <h1>WargaKu</h1>
                            </div>
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="{{ route('landing.index') }}#top"><i
                                        class="fa-solid fa-house me-2"></i>Beranda</a></li>
                            <li class="scroll-to-section"><a href="{{ route('informasi')}}"><i
                                        class="fa-solid fa-id-badge me-2"></i>Informasi</a></li>
                            <li class="scroll-to-section"><a href="{{ route('event') }}"
                                        class="{{ Route::is('event') ? 'active' : '' }}"><i
                                        class="fa-solid fa-calendar me-2"></i>Agenda Kota</a></li>
                            @if (Auth::check() || Session::has('access_token'))
                                @if (Auth::user()->hasAnyRole(['Admin', 'sdo']))
                                    <li class="scroll-to-section"><a href={{ route('dashboard.index') }}><i
                                                class="fa-solid fa-layer-group me-2"></i>Dashboard</a>
                                    </li>
                                @endif
                                <li class="scroll-to-section">
                                    <div class="dropdown">
                                        <a href="#" class=" text-decoration-none" data-bs-toggle="dropdown">
                                            <span class="fa-solid fa-user me-2"></span>{{ Auth::user()->name }}
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="text-black"
                                                    href="{{ route('dashboard.profile', ['id' => Auth::user()->id]) }}"
                                                    style="font-size: 12px">
                                                    <i class="fa-solid fa-user me-2"></i>Profile
                                                </a>
                                            </li>
                                            <li>
                                                <a class="text-black"
                                                    href="{{route('dashboard.change-password', ['id' => Auth::user()->id]) }}"
                                                    style="font-size: 11px">
                                                    <i class="fa-solid fa-lock me-2"></i>Ubah Password
                                                </a>
                                            </li>
                                            <li>
                                                <a class="text-black"
                                                    href="{{ route('bookmark') }}"
                                                    style="font-size: 12px">
                                                    <i class="fa-solid fa-bookmark me-2"></i>Bookmark
                                                </a>
                                            </li>
                                            <li>
                                                <a class="text-black" type="button" data-bs-toggle="modal"
                                                    data-bs-target="#logoutModal" style="font-size: 12px">
                                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            @else
                                <li class="scroll-to-section"><a href={{ route('login') }}><i
                                            class="fa-solid fa-right-to-bracket me-2"></i>Login</a></li>
                            @endif
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->


    <iframe id="iframeClient" src="{{ $app->auth_url }}" frameborder="0" allowfullscreen></iframe>




    <!-- Scripts -->
    <!-- Bootstrap core JavaScript -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/isotope.min.js') }}"></script>
    <script src="{{ asset('js/owl-carousel.js') }}"></script>
    <script src="{{ asset('js/counter.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
        const dropdownElementList = document.querySelectorAll('.dropdown-toggle')
        const dropdownList = [...dropdownElementList].map(dropdownToggleEl => new bootstrap.Dropdown(dropdownToggleEl))

        document.getElementById("iframeClient").addEventListener("load", function() {
        try {
                const iframeDoc = this.contentDocument || this.contentWindow.document;

                // Override semua <a>
                const links = iframeDoc.querySelectorAll("a");
                links.forEach(a => a.setAttribute("target", "_blank"));

                // Override semua button yang punya event klik redirect
                const buttons = iframeDoc.querySelectorAll("button");
                buttons.forEach(btn => {
                    btn.addEventListener("click", function(e) {
                        const onclick = btn.getAttribute("onclick") || "";
                        if (onclick.includes("parent") || onclick.includes("top")) {
                            e.preventDefault();
                            window.open(btn.closest("a")?.href || "#", "_blank");
                        }
                    });
                });

            } catch (err) {
                console.warn("Tidak bisa inject iframe karena cross-origin, pakai mode override target saja.", err);
            }
        });
    </script>
<x-chatbot-widget />
</body>

</html>
