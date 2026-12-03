@extends('pages.dashboard.layout-public.app')

@section('style')
    <style>

        .map-wrapper {
            position: relative;
            width: 100vw;
            height: calc(100vh);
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

        /* ==========================
        SIDEBAR: SEARCH + KATEGORI + CHIP
        ========================== */

        .map-sidebar-card {
            position: fixed;
            top: 100px;
            left: 20px;
            width: 340px;
            max-height: calc(100vh - 120px);
            background: rgba(255, 255, 255, .97);
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .2);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow: visible;
        }

        .sidebar-search-wrap {
            padding: 16px 16px 12px;
            border-bottom: 1px solid #f0f0f0;
            position: relative;
        }

        .sidebar-search-wrap .input-group {
            background: #fff;
            border-radius: 50px;
            border: 1px solid #eee;
            padding: 4px 14px;
            align-items: center;
        }

        .sidebar-search-wrap .input-group .btn {
            padding: 4px 2px;
            box-shadow: none;
            line-height: 1;
            transition: transform .15s ease, color .15s ease;
        }

        .sidebar-search-wrap .input-group .btn:hover {
            transform: scale(1.2);
        }

        .sidebar-search-wrap .form-control {
            border: none;
            background: transparent;
            box-shadow: none;
            padding-left: 8px;
        }

        .sidebar-search-wrap .form-control:focus {
            box-shadow: none;
            outline: none;
        }

        .sidebar-search-wrap .form-control {
            outline: none;
        }

        .category-tabs {
            display: flex;
            justify-content: space-between;
            padding: 16px 16px 10px;
            gap: 6px;
        }

        .category-tab {
            background: none;
            border: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            flex: 1;
            padding: 0 0 8px;
            border-bottom: 3px solid transparent;
            transition: .2s;
        }

        .category-tab .tab-icon-circle {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 17px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .category-tab:hover .tab-icon-circle {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .22);
        }

        .category-tab.active .tab-icon-circle {
            box-shadow: 0 4px 12px rgba(0, 0, 0, .25);
        }

        .category-tab .tab-label {
            font-size: 12px;
            font-weight: 600;
            color: #444;
        }

        .category-tab.active {
            border-bottom-color: #dc3545;
        }

        .facility-chip-list {
            padding: 4px 16px 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            overflow-y: auto;
            max-height: 240px;
        }

        .facility-item {
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            margin: 0;
            border-radius: 20px;
            background: #eeeeee;
            font-size: 13px;
            color: #333;
            transition: background .2s ease, transform .15s ease, box-shadow .15s ease;
            border: none;
        }

        .facility-item:hover {
            background: #e2e2e2;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(0, 0, 0, .12);
        }

        .facility-item:active {
            transform: translateY(0);
        }

        .facility-item .check-icon {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .facility-item.active {
            background: #cfcfcf;
            color: #222;
            font-weight: 600;
        }

        /* ==========================
        SEARCH RESULT DROPDOWN
        ========================== */

        .search-result-list {
            position: absolute;
            left: 16px;
            right: 16px;
            margin-top: 6px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
            overflow: hidden;
            z-index: 9999;
            max-height: 260px;
            overflow-y: auto;
            display: none;
        }

        .search-result-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            cursor: pointer;
            transition: all .2s ease;
            border-bottom: 1px solid #f1f1f1;
        }

        .search-result-item:last-child {
            border-bottom: none;
        }

        .search-result-item:hover {
            background: #f5f8ff;
            padding-left: 20px;
        }

        /* ==========================
        DETAIL PANEL (KANAN)
        ========================== */

        .detail-panel {
            position: fixed;
            top: 100px;
            right: 20px;
            width: 340px;
            max-height: calc(100vh - 120px);
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .2);
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }

        .detail-panel.show {
            display: block;
        }

        .detail-panel-image {
            position: relative;
            width: 100%;
            height: 160px;
            background-color: #f1f1f1;
            background-image:
                linear-gradient(45deg, #e9ecef 25%, transparent 25%),
                linear-gradient(-45deg, #e9ecef 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, #e9ecef 75%),
                linear-gradient(-45deg, transparent 75%, #e9ecef 75%);
            background-size: 20px 20px;
            background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
            border-radius: 18px 18px 0 0;
            overflow: hidden;
        }

        .detail-panel-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .detail-panel-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, .45);
            color: #fff;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
            transition: transform .15s ease, background .15s ease;
        }

        .detail-panel-close:hover {
            transform: scale(1.12);
            background: rgba(0, 0, 0, .65);
        }

        .detail-panel-body {
            padding: 18px;
        }

        .detail-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }

        .detail-status-dot.buka {
            background: #198754;
        }

        .detail-status-dot.tutup {
            background: #dc3545;
        }

        .detail-actions .btn {
            font-size: 13px;
            transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
        }

        .detail-actions .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
            filter: brightness(1.05);
        }

        .detail-actions .btn:active {
            transform: translateY(0);
        }

        #btnGmaps {
            transition: transform .15s ease, box-shadow .15s ease;
        }

        #btnGmaps:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        @media (max-width: 767px) {
            .map-sidebar-card, .detail-panel {
                width: calc(100vw - 40px);
            }
        }

        /* ==========================
        CUSTOM MODAL (bukan Bootstrap)
        ========================== */

        .custom-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .custom-modal-backdrop.show {
            display: flex;
        }

        .custom-modal-box {
            background: #fff;
            border-radius: 14px;
            width: 100%;
            max-width: 500px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .3);
        }

        .custom-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid #eee;
        }

        .custom-modal-body {
            padding: 20px;
        }

        .custom-modal-close {
            background: none;
            border: none;
            font-size: 22px;
            line-height: 1;
            color: #888;
            cursor: pointer;
            transition: transform .2s ease, color .2s ease;
        }

        .custom-modal-close:hover {
            transform: scale(1.15) rotate(90deg);
        }
    </style>
@endsection

@section('content-public')
    <section class="map-wrapper">

        <!-- Sidebar: search + kategori + chip fasilitas -->
        <div class="map-sidebar-card">
            <div class="sidebar-search-wrap">
                <div class="input-group">
                    <button id="btnSearch" type="button" class="btn bg-transparent border-0 ps-0 pe-2">
                        <i class="fas fa-search text-muted"></i>
                    </button>
                    <input type="text" id="txtSearch" class="form-control" autocomplete="off" placeholder="Cari fasilitas, taman, atau lokasi...">
                </div>
                <div class="search-result-list" id="searchResult"></div>
            </div>

            <div class="category-tabs" id="categoryTabs"></div>

            <div class="facility-chip-list" id="facilityChipList"></div>
        </div>

        <!-- Detail panel: muncul saat sebuah lokasi/marker diklik -->
        <div class="detail-panel" id="detailPanel">
            <button type="button" class="detail-panel-close" id="btnCloseDetail"><i class="fas fa-times"></i></button>
            <div class="detail-panel-image" id="detailImage"></div>
            <div class="detail-panel-body">
                <h5 class="mb-2" id="detailNama"></h5>
                <div class="mb-2 small" id="detailStatus"></div>
                <div class="mb-2 small text-muted d-flex gap-2">
                    <i class="fas fa-map-marker-alt mt-1"></i>
                    <span id="detailAlamat"></span>
                </div>
                <div class="mb-3 small text-muted d-flex gap-2" id="detailJarakWrap" style="display:none;">
                    <i class="fas fa-clock mt-1"></i>
                    <span id="detailJarak"></span>
                </div>
                <div class="mb-2 fw-semibold small">Deskripsi</div>
                <p class="small text-muted" id="detailDeskripsi"></p>
                <div class="d-flex gap-2 detail-actions mb-2">
                    <a href="#" target="_blank" id="btnRute" class="btn btn-primary flex-fill rounded-pill d-flex align-items-center justify-content-center">
                        <i class="fas fa-location-arrow me-1"></i>Rute
                    </a>
                    <button type="button" class="btn btn-dark rounded-pill d-flex align-items-center justify-content-center" id="btnDetailLokasi">
                        <i class="fas fa-list me-1"></i>Detail
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill d-flex align-items-center justify-content-center" id="btnShare">
                        <i class="fas fa-share-alt"></i>
                    </button>
                </div>
                <a href="#" target="_blank" id="btnGmaps" class="btn btn-outline-primary w-100 rounded-pill d-flex align-items-center justify-content-center">
                    <i class="fab fa-google me-1"></i>Buka di Google Maps
                </a>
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

    
    <div class="custom-modal-backdrop" id="modalLokasiBackdrop">
        <div class="custom-modal-box">
            <div class="custom-modal-header">
                <h5 class="mb-0" id="namaLokasi"></h5>
                <button type="button" class="custom-modal-close" id="btnCloseModalLokasi">&times;</button>
            </div>

            <div class="custom-modal-body">
                <div id="detailLokasi"></div>
            </div>
        </div>

    </div>
@endsection

@section('script')
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDn3_LnIwIGOrAQZbzXfWtfX_guFBrxbqM&v=weekly&libraries=places" height="100vh">
    </script>

    <script>
        let map;
        let markerCache = {};
        let markerObjects = {};
        let searchMarker = null;
        let categoriesData = [];
        let activeCategoryIndex = 0;
        let activeJenis = new Set();
        let userPosition = null;

        $( document ).ready(function() {
            loadSidebar();
        });

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
            zoom: 12,
            center: {
                lat: -7.257472,
                lng: 112.752090
            },
            mapTypeControl: true,
            mapTypeControlOptions: {
                style: google.maps.MapTypeControlStyle.INSET,
                position: google.maps.ControlPosition.RIGHT_BOTTOM
            },
            styles: [
                {
                    featureType: "poi",
                    stylers: [{ visibility: "off" }]
                },
            ]
        });

        // Geser control map type sedikit ke kiri dari sudut kanan bawah
        google.maps.event.addListenerOnce(map, 'idle', function() {
            const controlDiv = document.querySelector(
                '.gm-style-mtc, [title="Ubah jenis peta"], [aria-label="Ubah jenis peta"]'
            )?.closest('.gmnoprint');

            if (controlDiv) {
                controlDiv.style.marginRight = '10px'; // atur jaraknya di sini
            }
        });
        }

        window.onload = initMap;

        // =========================
        // SIDEBAR: KATEGORI (TAB IKON) + CHIP FASILITAS
        // =========================

        function loadSidebar()
        {
            $.ajax({
                url: '{{ route("get-sidebar-peta") }}',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    categoriesData = response;

                    
                    const initialIndex = getInitialCategoryIndexFromUrl();
                    if (initialIndex !== null) {
                        activeCategoryIndex = initialIndex;
                    }

                    renderCategoryTabs();
                    renderFacilityChips(activeCategoryIndex);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        }

        function getInitialCategoryIndexFromUrl()
        {
            const params = new URLSearchParams(window.location.search);
            const kategori = params.get('kategori');
            if (!kategori) return null;

            const keyword = kategori.toLowerCase();

            const index = categoriesData.findIndex(function(k) {
                const label = (k.label_pendek || '').toLowerCase();
                const nama = (k.nama_kategori_lokasi || '').toLowerCase();
                return label.includes(keyword) || nama.includes(keyword);
            });

            return index >= 0 ? index : null;
        }

        function renderCategoryTabs()
        {
            let html = '';

            categoriesData.forEach((kategori, index) => {

                const activeClass = index === activeCategoryIndex ? 'active' : '';
                const color = kategori.kode_warna_kategori_lokasi || '#0d6efd';

                html += `
                    <button type="button" class="category-tab ${activeClass}" data-index="${index}">
                        <span class="tab-icon-circle" style="background-color: ${color}">
                            <i class="${kategori.favicon || 'fas fa-map-marker-alt'}"></i>
                        </span>
                        <span class="tab-label">${kategori.label_pendek || kategori.nama_kategori_lokasi}</span>
                    </button>
                `;

            });

            $('#categoryTabs').html(html);
        }

        function renderFacilityChips(index)
        {
            activeCategoryIndex = index;

            const kategori = categoriesData[index];
            if (!kategori) return;

            const color = kategori.kode_warna_kategori_lokasi || '#0d6efd';
            let html = '';

            kategori.jenis.forEach(jenis => {

                const isActive = activeJenis.has(jenis.id_name) ? 'active' : '';

                html += `
                    <div class="facility-item ${isActive}" data-id="${jenis.id_name}">
                        <span class="check-icon" style="background-color: ${color}"></span>${jenis.nama_jenis_lokasi}
                    </div>
                `;

            });

            $('#facilityChipList').html(html);
        }

        $(document).on('click', '.category-tab', function(){
            const index = parseInt($(this).data('index'));
            $('.category-tab').removeClass('active');
            $(this).addClass('active');
            renderFacilityChips(index);
        });

        // =========================
        // ITEM PILIHAN (CHIP FASILITAS)
        // =========================

        $(document).on('click', '.facility-item', function(){

            $(this).toggleClass('active');

            let idName = $(this).data('id');

            if($(this).hasClass('active'))
            {
                activeJenis.add(idName);
                loadMarker(idName);
            }
            else
            {
                activeJenis.delete(idName);
                hideMarker(idName);
            }

        });

        function loadMarker(idName, callback = null)
        {
            if(markerCache[idName])
            {
                showMarker(idName);

                if(callback){
                    callback();
                }
                return;
            }

            $.ajax({
                url: '{{ url("lokasi-peta") }}'+ '/' +idName,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    markerCache[idName] = response;
                    createMarkers(idName);

                    if(callback){
                        callback();
                    }

                },
                error: function(xhr) {
                    console.error(xhr.responseText);

                }
            });

        }

        function getCategoryColorForJenis(idName)
        {
            for (const kategori of categoriesData) {
                if (kategori.jenis.some(j => j.id_name === idName)) {
                    return kategori.kode_warna_kategori_lokasi || '#0d6efd';
                }
            }
            return '#0d6efd';
        }

        function buildPinIcon(color)
        {
            const svg = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="42" viewBox="0 0 32 42">'
                + '<path d="M16 0C7.163 0 0 7.163 0 16c0 11 16 26 16 26s16-15 16-26C32 7.163 24.837 0 16 0z" fill="' + color + '"/>'
                + '<circle cx="16" cy="16" r="6" fill="#ffffff"/>'
                + '</svg>';

            return {
                url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg),
                scaledSize: new google.maps.Size(32, 42),
                anchor: new google.maps.Point(16, 42),
            };
        }

        function createMarkers(idName)
        {
            let response = markerCache[idName];
            let color = getCategoryColorForJenis(idName);

            markerObjects[idName] = [];

            response.lokasi.forEach(item => {

                let marker = new google.maps.Marker({

                    position: {
                        lat: parseFloat(item.latitude),
                        lng: parseFloat(item.longitude)
                    },

                    map: map,

                    title: item.nama_lokasi,

                    icon: response.jenis.marker
                        ? {
                            url: response.jenis.marker,
                            scaledSize: new google.maps.Size(32,32)
                        }
                        : buildPinIcon(color)

                });

                markerObjects[idName].push(marker);

                marker.addListener('click', function() {
                    tampilkanDetailPanel(item);
                });

            });

        }

        function hideMarker(idName)
        {
            if(!markerObjects[idName]) return;

            markerObjects[idName].forEach(marker => {

                marker.setMap(null);

            });
        }

        function showMarker(idName)
        {
            markerObjects[idName].forEach(marker => {

                marker.setMap(map);

            });
        }

        // =========================
        // DETAIL PANEL (KANAN)
        // =========================

        function tampilkanDetailPanel(item)
        {
            $('#detailNama').text(item.nama_lokasi);
            tampilkanStatusJam(item.jam_operasional);
            $('#detailAlamat').text(item.alamat || '-');
            $('#detailDeskripsi').text(item.deskripsi || 'Deskripsi belum tersedia.');

            if (item.gambar) {
                $('#detailImage').html('<img src="' + item.gambar + '" alt="' + item.nama_lokasi + '">');
            } else {
                $('#detailImage').html('');
            }

            const lat = parseFloat(item.latitude);
            const lng = parseFloat(item.longitude);

            $('#btnRute').attr('href', 'https://www.google.com/maps/dir/?api=1&destination=' + lat + ',' + lng);
            $('#btnGmaps').attr('href', 'https://www.google.com/maps/search/?api=1&query=' + lat + ',' + lng);

            // isi modal lama juga (dipakai tombol "Detail")
            $('#namaLokasi').html(item.nama_lokasi);
            $('#detailLokasi').html(`
                <table class="table table-sm">
                    <tr><th>Nama Lokasi</th><td>${item.nama_lokasi}</td></tr>
                    <tr><th>Alamat</th><td>${item.alamat || '-'}</td></tr>
                    <tr><th>Jam Operasional</th><td>${item.jam_operasional || '-'}</td></tr>
                    <tr><th>Deskripsi</th><td>${item.deskripsi || '-'}</td></tr>
                    <tr><th>Latitude</th><td>${item.latitude}</td></tr>
                    <tr><th>Longitude</th><td>${item.longitude}</td></tr>
                </table>
            `);

            tampilkanJarak(lat, lng);

            $('#detailPanel').addClass('show');
        }

        $('#btnCloseDetail').click(function(){
            $('#detailPanel').removeClass('show');
        });

        $('#btnDetailLokasi').click(function(){
            $('#modalLokasiBackdrop').addClass('show');
        });

        $('#btnCloseModalLokasi').click(function(){
            $('#modalLokasiBackdrop').removeClass('show');
        });

        
        $('#modalLokasiBackdrop').on('click', function(e){
            if (e.target === this) {
                $(this).removeClass('show');
            }
        });

        $('#btnShare').click(function(){
            const nama = $('#detailNama').text();
            const url = $('#btnGmaps').attr('href');

            if (navigator.share) {
                navigator.share({ title: nama, url: url }).catch(function(){});
            } else if (navigator.clipboard) {
                navigator.clipboard.writeText(url);
                alert('Link lokasi disalin ke clipboard.');
            }
        });

        function tampilkanStatusJam(jamOperasional)
        {
            if (!jamOperasional) {
                $('#detailStatus').html('');
                return;
            }

            let text = jamOperasional.trim();

            if (text.toLowerCase() === '24 jam') {
                $('#detailStatus').html(
                    '<span class="detail-status-dot buka"></span><span class="text-success fw-semibold">Buka</span> &bull; 24 Jam'
                );
                return;
            }

            const match = text.match(/(\d{1,2})[.:](\d{2})\s*-\s*(\d{1,2})[.:](\d{2})/);

            if (match) {
                const now = new Date();
                const nowMinutes = now.getHours() * 60 + now.getMinutes();
                const openMinutes = parseInt(match[1]) * 60 + parseInt(match[2]);
                const closeMinutes = parseInt(match[3]) * 60 + parseInt(match[4]);
                const isOpen = nowMinutes >= openMinutes && nowMinutes <= closeMinutes;

                $('#detailStatus').html(
                    (isOpen
                        ? '<span class="detail-status-dot buka"></span><span class="text-success fw-semibold">Buka</span>'
                        : '<span class="detail-status-dot tutup"></span><span class="text-danger fw-semibold">Tutup</span>'
                    ) + ' &bull; ' + text
                );
                return;
            }

            $('#detailStatus').text(text);
        }

        // =========================
        // JARAK DARI LOKASI USER
        // =========================

        function getUserPosition(callback)
        {
            if (userPosition) {
                callback(userPosition);
                return;
            }

            if (!navigator.geolocation) {
                callback(null);
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    userPosition = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                    callback(userPosition);
                },
                function() {
                    callback(null);
                },
                { timeout: 8000 }
            );
        }

        function haversineKm(lat1, lng1, lat2, lng2)
        {
            const toRad = (deg) => deg * Math.PI / 180;
            const R = 6371;
            const dLat = toRad(lat2 - lat1);
            const dLng = toRad(lng2 - lng1);
            const a = Math.sin(dLat / 2) ** 2 +
                Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        }

        function tampilkanJarak(destLat, destLng)
        {
            $('#detailJarakWrap').hide();

            getUserPosition(function(pos) {
                if (!pos) return;

                if (typeof google !== 'undefined' && google.maps.DirectionsService) {

                    const directionsService = new google.maps.DirectionsService();

                    directionsService.route({
                        origin: pos,
                        destination: { lat: destLat, lng: destLng },
                        travelMode: google.maps.TravelMode.DRIVING
                    }, function(result, status) {
                        if (status === 'OK' && result.routes.length) {
                            const leg = result.routes[0].legs[0];
                            $('#detailJarak').text(leg.duration.text + ' dari lokasi anda (' + leg.distance.text + ')');
                            $('#detailJarakWrap').show();
                        } else {
                            tampilkanJarakEstimasi(pos, destLat, destLng);
                        }
                    });

                } else {
                    tampilkanJarakEstimasi(pos, destLat, destLng);
                }
            });
        }

        function tampilkanJarakEstimasi(pos, destLat, destLng)
        {
            const km = haversineKm(pos.lat, pos.lng, destLat, destLng);
            const menit = Math.max(1, Math.round((km / 25) * 60));
            $('#detailJarak').text('\u2248 ' + menit + ' menit dari lokasi anda (' + km.toFixed(1) + ' km)');
            $('#detailJarakWrap').show();
        }

        // =========================
        // PENCARIAN
        // =========================

        $('#btnSearch').click(function(){
            let keyword = $('#txtSearch').val();
            if(keyword == '') {
                $('#searchResult').html('').hide();
                return;
            }

            searchLokasi(keyword);

        });

        $('#txtSearch').keypress(function(e){
            if(e.which == 13){
                $('#btnSearch').click();
            }

        });

        $('#txtSearch').keyup(function() {
            let keyword = $('#txtSearch').val();
            if(keyword == '') {
                $('#searchResult').html('').hide();
                return;
            }
        });

        function searchLokasi(keyword)
        {
            $.ajax({
                url: '{{ url("search-lokasi") }}',
                type: 'GET',
                data: {keyword : keyword},
                dataType: 'json',
                success: function(result) {
                    if(result.length == 0){
                        alert('Lokasi tidak ditemukan');
                        return;
                    }

                    if(result.length == 1)
                    {
                        focusLokasi(result[0]);
                        return;
                    }

                    tampilkanListHasil(result);

                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });

        }

        function focusLokasi(lokasi)
        {
            const position = {
                lat: parseFloat(lokasi.latitude),
                lng: parseFloat(lokasi.longitude)
            };

            map.setCenter(position);
            map.setZoom(18);

            if(searchMarker)
            {
                searchMarker.setMap(null);
            }

            searchMarker = new google.maps.Marker({
                position: position,
                map: map,
                title: lokasi.nama_lokasi,

                animation: google.maps.Animation.BOUNCE,

                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png'
                }
            });

            const infoWindow = new google.maps.InfoWindow({
                content: `
                    <strong>${lokasi.nama_lokasi}</strong>
                `
            });

            infoWindow.open(map, searchMarker);
            $('#searchResult').html('').hide();

            setTimeout(() => {

                searchMarker.setAnimation(null);

            }, 3000);
        }

        function tampilkanListHasil(data)
        {
            let html = '';

            data.forEach(item => {

                html += `
                    <div class="search-result-item text-muted result-item"
                        data-lat="${item.latitude}"
                        data-lng="${item.longitude}"
                        data-nama="${item.nama_lokasi}">
                        ${item.nama_lokasi}
                    </div>
                `;

            });

            $('#searchResult').html(html).show();
        }

        $(document).on('click', '.result-item', function(){
            focusLokasi({
                nama_lokasi : $(this).data('nama'),
                latitude    : $(this).data('lat'),
                longitude   : $(this).data('lng')
            });

            $('#searchResult').hide();

        });

    </script>
@endsection