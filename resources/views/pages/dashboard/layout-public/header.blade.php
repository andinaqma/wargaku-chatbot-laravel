<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Wargaku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/templatemo-scholar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link href="{{ asset('images/illustration/logo-wargaku.png') }}" rel="icon">

    <!--TemplateMo 586 Scholar https://templatemo.com/tm-586-scholar -->


    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css" />

    {{-- Select2 --}}
    <!-- Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <!-- Or for RTL support -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />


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

        /*
        .header-area .main-nav .menu-trigger {
            top: 0 !important;
        } */

        /* @media (max-width: 767px) {
            .header-area {
                height: 80px !important;
                margin-top: 26px;
            }
        } */

        @media (max-width: 767px) {
            .header-area .main-nav .logo {
                position: absolute;
                left: 10px;
                top: -20px;
            }
        }

        .header-area .main-nav .menu-trigger {
            top: 22px;
        }

        @media (max-width: 767px) {
            .header-area.header-sticky .nav {
                margin-top: 178px !important;
            }
        }
    </style>
</head>
