@extends('pages.dashboard.layout-public.app')

@section('style')
    <style>

        /* Search Bar Overlay */
        .search-overlay {
            position: fixed;
            top: 100px;
            right: 20px;
            width: 350px;
            z-index: 1000;
        }

        .search-input {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            padding: 12px 20px;
            border-radius: 50px;
            width: 100%;
        }

        /* Peta memenuhi seluruh layar */
        .map-wrapper {
            position: relative;
            width: 100vw;
            height: calc(100vh); /* Sesuaikan jika ada header sistem */
            overflow: hidden;
        }

        .map-container {
            width: 100%;
            height: 100vh !important;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #888;
        }

        /* Sidebar Legend Overlay */
        .sidebar-legend {
            position: fixed;
            top: 100px;
            left: 20px;
            width: 320px;
            max-height: calc(100vh - 120px);
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            overflow-y: auto;
            z-index: 1000;
        }

      

        .sidebar-legend {
            position: fixed;
            top: 100px;
            left: 20px;
            width: 320px;
            max-height: calc(100vh - 120px);
            background: rgba(255,255,255,0.95);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.2);
            overflow-y: auto;
            z-index: 1000;
        }

        /* ==========================
        MENU UTAMA
        ========================== */

        .main-category{
            cursor:pointer;
            padding:12px;
            background:#0d6efd;
            color:#fff;
            border-radius:8px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-weight:600;
        }

        .arrow-main{
            transition:.3s;
        }

        .main-content{
            display:none;
            margin-top:10px;
        }

        /* ==========================
        SUB KATEGORI
        ========================== */

        .sub-header{
            cursor:pointer;
            padding:12px;
            background:#f8f9fa;
            border:1px solid #eee;
            border-radius:8px;
            margin-bottom:5px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-weight:600;
            transition:.2s;
        }

        .sub-header:hover{
            background:#e9ecef;
        }

        .sub-header i.fa-chevron-down{
            transition:.3s;
        }

        /* ==========================
        ISI SUB KATEGORI
        ========================== */

        .sub-content{
            display:none;
            padding-left:15px;
            margin-bottom:10px;
        }

        .facility-item{
            cursor:pointer;
            padding:8px 10px;
            margin:3px 0;
            border-radius:6px;
            display:flex;
            align-items:center;
            gap:10px;
            transition:.2s;
        }

        .facility-item:hover{
            background:#f1f3f5;
        }

        /* icon check */

        .check-icon{
            opacity:0;
            color:#198754;
            width:18px;
        }

        .facility-item.active{
            background:#e8f5e9;
            color:#198754;
            font-weight:600;
        }

        .facility-item.active .check-icon{
            opacity:1;
        }
    </style>
@endsection

@section('content-public')
    <section class="map-wrapper">
        <!-- Search Bar Overlay -->
        <div class="search-overlay">
            <div class="input-group">
                <input type="text" class="form-control search-input" placeholder="Cari fasilitas, taman, atau lokasi...">
                <button class="btn btn-primary rounded-pill ms-2 shadow-sm">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        <!-- Sidebar Legend (Overlay) -->
        {{-- <div class="sidebar-legend">

            <!-- Header Utama -->
            <div class="category-header"
                data-bs-toggle="collapse"
                data-bs-target="#kategoriFasilitas"
                aria-expanded="true">
                <span>
                    <i class="fas fa-layer-group me-2"></i>
                    Kategori Fasilitas
                </span>
                <i class="fas fa-chevron-down"></i>
            </div>
        
            <div id="kategoriFasilitas" class="collapse show">
        
                <!-- Ruang Terbuka -->
                <div class="category-header"
                    data-bs-toggle="collapse"
                    data-bs-target="#cat1">
                    <span>
                        <i class="fas fa-tree text-success me-2"></i>
                        Ruang Terbuka
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </div>
        
                <div id="cat1" class="collapse">
                    <div class="sub-category">Taman Kota</div>
                    <div class="sub-category">Hutan Kota</div>
                </div>
        
                <!-- Akses Internet -->
                <div class="category-header"
                    data-bs-toggle="collapse"
                    data-bs-target="#cat2">
                    <span>
                        <i class="fas fa-wifi text-primary me-2"></i>
                        Akses Internet
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </div>
        
                <div id="cat2" class="collapse">
                    <div class="sub-category">WiFi Publik</div>
                    <div class="sub-category">Pusat Digital</div>
                </div>
        
                <!-- Kesehatan -->
                <div class="category-header"
                    data-bs-toggle="collapse"
                    data-bs-target="#cat3">
                    <span>
                        <i class="fas fa-hospital text-danger me-2"></i>
                        Kesehatan
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </div>
        
                <div id="cat3" class="collapse">
                    <div class="sub-category">Puskesmas</div>
                    <div class="sub-category">RSUD</div>
                </div>
        
            </div>
        
        </div> --}}
        <div class="sidebar-legend">

            <!-- MENU UTAMA -->
            <div class="main-category" id="btnKategori">
                <span>
                    <i class="fas fa-layer-group me-2"></i>
                    Kategori Fasilitas
                </span>
                <i class="fas fa-chevron-down arrow-main"></i>
            </div>
        
            <div class="main-content">
        
                <!-- RUANG TERBUKA -->
                <div class="sub-header">
                    <span>
                        <i class="fas fa-tree text-success me-2"></i>
                        Ruang Terbuka
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </div>
        
                <div class="sub-content">
                    <div class="facility-item" id="tamanKota">
                        <i class="fas fa-check check-icon"></i>
                        Taman Kota
                    </div>
        
                    <div class="facility-item">
                        <i class="fas fa-check check-icon"></i>
                        Hutan Kota
                    </div>
                </div>
        
                <!-- AKSES INTERNET -->
                <div class="sub-header">
                    <span>
                        <i class="fas fa-wifi text-primary me-2"></i>
                        Akses Internet
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </div>
        
                <div class="sub-content">
                    <div class="facility-item" id="wifiPublik">
                        <i class="fas fa-check check-icon"></i>
                        WiFi Publik
                    </div>
        
                    <div class="facility-item">
                        <i class="fas fa-check check-icon"></i>
                        Pusat Digital
                    </div>
                </div>
        
                <!-- KESEHATAN -->
                <div class="sub-header">
                    <span>
                        <i class="fas fa-hospital text-danger me-2"></i>
                        Kesehatan
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </div>
        
                <div class="sub-content">
                    <div class="facility-item">
                        <i class="fas fa-check check-icon"></i>
                        Puskesmas
                    </div>
        
                    <div class="facility-item">
                        <i class="fas fa-check check-icon"></i>
                        RSUD
                    </div>
                </div>
        
            </div>
        
        </div>

        <!-- Peta Area -->
        <div class="map-container" id="map">
            <div class="text-center">
                <i class="fas fa-map-marked-alt fa-4x mb-3 text-secondary"></i>
                <p class="fs-5">Area Peta Interaktif</p>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDn3_LnIwIGOrAQZbzXfWtfX_guFBrxbqM&v=weekly&libraries=places" height="100vh">
    </script>

    <script>
        let map;
        let wifiMarkers = [];
        let markers = {
            wifi: [],
            taman: []
        };
        const wifiLocations = [
            {
                nama: "WiFi Taman Bungkul",
                lat: -7.291540,
                lng: 112.739891
            },
            {
                nama: "WiFi Balai Kota",
                lat: -7.265420,
                lng: 112.747930
            },
            {
                nama: "WiFi Taman Prestasi",
                lat: -7.259890,
                lng: 112.750630
            }
        ];

        const tamanLocations = [
            {
                nama: "Taman Bungkul",
                lat: -7.291818,
                lng: 112.739516
            },
            {
                nama: "Taman Prestasi",
                lat: -7.259827,
                lng: 112.750750
            },
            {
                nama: "Taman Flora",
                lat: -7.296514,
                lng: 112.767646
            }
        ];

        function initMap() {
            const surabaya = {
                lat: -7.257472,
                lng: 112.752090
            };
        
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 12,
                center: {
                    lat: -7.257472,
                    lng: 112.752090
                },
                styles: [
                    {
                        featureType: "poi",
                        stylers: [{ visibility: "off" }]
                    },
                ]
            });
        
            // new google.maps.Marker({
            //     position: surabaya,
            //     map: map,
            //     title: "Surabaya"
            // });
        }
        
        window.onload = initMap;

        document.querySelectorAll('.category-header').forEach(header => {

            header.addEventListener('click', function() {

                const icon = this.querySelector('.fa-chevron-down');

                setTimeout(() => {

                    const target = document.querySelector(
                        this.getAttribute('data-bs-target')
                    );

                    if (target.classList.contains('show')) {
                        icon.style.transform = 'rotate(180deg)';
                    } else {
                        icon.style.transform = 'rotate(0deg)';
                    }

                }, 100);

            });

        });

        // 
        // =========================
        // MENU UTAMA
        // =========================

        const btnKategori = document.getElementById('btnKategori');
        const mainContent = document.querySelector('.main-content');

        btnKategori.addEventListener('click', function(){

            if(mainContent.style.display === 'block'){
                mainContent.style.display = 'none';
                this.querySelector('.arrow-main').style.transform = 'rotate(0deg)';
            }else{
                mainContent.style.display = 'block';
                this.querySelector('.arrow-main').style.transform = 'rotate(180deg)';
            }

        });


        // =========================
        // SUB KATEGORI
        // =========================

        document.querySelectorAll('.sub-header').forEach(header => {

            header.addEventListener('click', function(){

                const content = this.nextElementSibling;
                const arrow = this.querySelector('.fa-chevron-down');

                if(content.style.display === 'block'){
                    content.style.display = 'none';
                    arrow.style.transform = 'rotate(0deg)';
                }else{
                    content.style.display = 'block';
                    arrow.style.transform = 'rotate(180deg)';
                }

            });

        });


        // =========================
        // ITEM PILIHAN
        // =========================

        document.querySelectorAll('.facility-item').forEach(item => {

            item.addEventListener('click', function(e){

                e.stopPropagation();

                this.classList.toggle('active');

                console.log(
                    this.textContent.trim(),
                    this.classList.contains('active')
                        ? 'aktif'
                        : 'nonaktif'
                );

            });

        });

        function getSelectedFacilities(){

            let selected = [];

            document.querySelectorAll('.facility-item.active').forEach(item => {
                selected.push(item.textContent.trim());
            });

            return selected;
        }

        // console.log(getSelectedFacilities());

        function showWifiMarkers() {
            if(markers.wifi.length > 0) return;

            wifiLocations.forEach(location => {

                const marker = new google.maps.Marker({
                    position: {
                        lat: location.lat,
                        lng: location.lng
                    },
                    map: map,
                    title: location.nama,
                    icon: "https://maps.google.com/mapfiles/ms/icons/blue-dot.png"
                });

                markers.wifi.push(marker);

            });

        }

        function hideWifiMarkers() {

            markers.wifi.forEach(marker => {
                marker.setMap(null);
            });

            markers.wifi = [];

        }

        function showTamanMarkers() {

            if(markers.taman.length > 0) return;

            tamanLocations.forEach(location => {

                const marker = new google.maps.Marker({
                    position: {
                        lat: location.lat,
                        lng: location.lng
                    },
                    map: map,
                    title: location.nama,
                    icon: "https://maps.google.com/mapfiles/ms/icons/green-dot.png"
                });

                markers.taman.push(marker);

            });

        }

        function hideTamanMarkers() {

            markers.taman.forEach(marker => {
                marker.setMap(null);
            });

            markers.taman = [];

        }

        document.getElementById('wifiPublik').addEventListener('click', function(){

            const aktif = this.classList.contains('active');

            if(aktif){
                showWifiMarkers();
            }else{
                hideWifiMarkers();
            }

        });

        document.getElementById('tamanKota').addEventListener('click', function() {

            const aktif = this.classList.contains('active');

            if (aktif) {
                showTamanMarkers();
            } else {
                hideTamanMarkers();
            }

        });
    </script>
@endsection