{{-- Google Maps --}}
<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDn3_LnIwIGOrAQZbzXfWtfX_guFBrxbqM&v=weekly&libraries=places">
</script>

<script>
    let minDatePengaduan = null;
    let maxDatePengaduan = null;
    let minDateTanggapan = null;
    let maxDateTanggapan = null;
    $(document).ready(function() {
        checkTokenMedcen();
        getFilterStatus();
        getFilterKategori();
        getFilterTopik();
        filterKecamatan();
        getMasterChannel();
        // Tombol Apply Filter
        $('#filterPengaduan').click(function(e) {
            e.preventDefault();
            applyFiltersPengaduan(); // ini sudah oke
        });

        // Tombol Reset Filter
        $('#resetPengaduan').click(function(e) {
            e.preventDefault();
            console.log('Klik tombol reset');

            // Reset semua input filter ke default
            $('#status_pengaduan').val('').trigger('change');
            $('#kategori_pengaduan').val('').trigger('change');
            $('#topik_pengaduan').val('').trigger('change');
            $('#kecamatan_pengaduan').val(0).trigger('change');
            $('#kelurahan_pengaduan').val(0).trigger('change');
            $('#tanggal_mulai').val('');
            $('#tanggal_selesai').val('');
            $('#keyword_pengaduan').val('');
            $('#no_tiket_pengaduan').val('');

            // Kembalikan halaman ke awal dan tampilkan semua data
            currentPagePengaduan = 1;
            listTabPengaduan();
        });

        $('#filterTanggapan').click(function(e) {
            e.preventDefault();
            applyFiltersTanggapan();
        });

        $('#resetTanggapan').click(function(e) {
            e.preventDefault();
            $('#keyword_tanggapan').val('');
            $('#cari_nomor_tiket').val('');
            $('#cari_nama_warga').val('');
            $('#filter_kecamatan_tanggapan').val(0).trigger('change');
            $('#filter_kelurahan_tanggapan').val(0).trigger('change');
            $('#status_tanggapan').val('').trigger('change');
            $('#kategori_tanggapan').val('').trigger('change');
            $('#topik_tanggapan').val('').trigger('change');
            $('#tanggal_mulai_tanggapan').val('');
            $('#tanggal_selesai_tanggapan').val('');

            currentPageTanggapan = 1;
            listTabTanggapan();
        });

        $(".flatpickr").flatpickr({
            dateFormat: 'd-m-Y',
            allowInput: true,
            defaultDate: new Date().fp_incr(0),
            maxDate: "today"
        });
        $(".flatpickrTanggapan").flatpickr({
            dateFormat: 'd-m-Y',
            allowInput: true,
            minDate: minDateTanggapan,
            maxDate: maxDateTanggapan
        });

        $(".flatpickrTglTindakLanjut").flatpickr({
            dateFormat: 'd-m-Y',
            allowInput: true,
        });

        $(".flatpickrPengaduan").flatpickr({
            dateFormat: 'd-m-Y',
            allowInput: true,
            minDate: minDatePengaduan,
            maxDate: maxDatePengaduan
        });
        // Inisialisasi Select2
        $('.select2').select2({
            width: '75%',
            dropdownParent: $('#addPengaduanModal'),
            theme: 'bootstrap-5'
        });

        $('.select2filter', '#pengaduan').select2({
            width: '100%',
            dropdownParent: $('#pengaduan'),
            theme: 'bootstrap-5'
        });

        $('.select2filter', '#tanggapan').select2({
            width: '75%',
            dropdownParent: $('#tanggapan'),
            theme: 'bootstrap-5'
        });


        $('#addPengaduanModal').on('shown.bs.modal', function() {
            // map.invalidateSize();
        });

        // Handle delete button click
        $('#deletePengaduanModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var pengaduanId = button.data('id');
            var form = $('#deletePengaduanForm');
            form.attr('action', '/pengaduan/' + pengaduanId);
            form.find('#pengaduan_id').val(pengaduanId);
        });

        // Handle confirm delete button click
        $('#confirmDeleteBtn').on('click', function() {
            $('#deletePengaduanForm').submit();
        });

        // Untuk preview gambar yang akan diupload
        const fileInput = $('#attach-image-btn input[type="file"]');
        const imagePreview = $('.discussion-content #image-preview');

        // Event listener untuk perubahan pada input file
        fileInput.on('change', function() {
            const file = this.files[0];

            if (file) {
                // Validasi tipe file (hanya gambar)
                const validImageTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!validImageTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Tidak Valid',
                        text: 'Hanya file gambar (JPEG, PNG, GIF) yang diperbolehkan.',
                    });
                    fileInput.val(''); // Reset input file
                    return;
                }

                // Validasi ukuran file (maksimal 2MB)
                const maxSize = 2 * 1024 * 1024; // 2MB
                if (file.size > maxSize) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Terlalu Besar',
                        text: 'Ukuran file maksimal adalah 2MB.',
                    });
                    fileInput.val(''); // Reset input file
                    return;
                }

                // Tampilkan preview gambar
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.removeClass('d-none');
                    imagePreview.find('img').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            }
        });

        // Tombol hapus preview
        imagePreview.on('click', 'button', function() {
            imagePreview.addClass('d-none');
            imagePreview.find('img').attr('src', ''); // Reset src gambar
            fileInput.val(''); // Reset input file
        });


    });

    let lastTanggapanTime = null;

    function listTanggapan(id, name) {
        let url = "{{ route('pengaduan.listTanggapan', ':id') }}".replace(':id', id);

        $.ajax({
            type: "GET",
            url: url,
            dataType: "json",
            success: function(response) {
                if (response.status) {
                    let renderChat = `
                    <div class="chat-message system-message mb-3">
                        <div class="d-flex justify-content-center">
                            <div class="message bg-light border rounded p-2 mb-1" style="max-width: 80%;">
                                <p class="mb-0 text-center text-muted small">Pengaduan ${name} telah dibuat. Admin akan segera menanggapi.</p>
                            </div>
                        </div>
                    </div>`;
                    // Tangani jika result kosong
                    if (!response.result || response.result.length === 0) {
                        $('.chat-history-content').html(renderChat);
                        return;
                    }

                    // Ambil tanggapan terbaru
                    const lastData = response.result[response.result.length - 1];
                    const latestTanggapanTime = lastData ? lastData.tanggal_tanggapan : null;

                    // Jika belum ada tanggapan baru, jangan render ulang
                    if (latestTanggapanTime === lastTanggapanTime) {
                        return;
                    }

                    // Perbarui waktu tanggapan terakhir
                    lastTanggapanTime = latestTanggapanTime;

                    $.each(response.result, function(key, value) {
                        //chat instansi
                        if (value.instansi) {
                            let div_tindak_lanjut = '';
                            if (value.tanggal_tindak_lanjut != '') {
                                div_tindak_lanjut = `<div class="message-info text-danger small">Tanggal Tindak Lanjut • ${formatDateTime(value.tanggal_tindak_lanjut)} WIB</div>`;
                            }
                            renderChat += `
                <div class="chat-message admin-message mb-3">
                    <div class="d-flex">
                        <div>
                            <div class="message bg-light-primary border border-primary rounded p-3 mb-1 shadow-sm">
                                <div class="d-flex align-items-start">
                                    <img src="{{ url('images/logo/admin.jpg') }}" alt="Admin Avatar"
                                        class="rounded-circle me-2" style="width:35px !important; height:35px !important" width="32" height="32">

                                    <div style="width: fit-content;">
                                        <b>${value.user}</b>
                                        <div class="message-info text-muted small mb-2"><b>${formatDateTime(value.tanggal_tanggapan)} WIB</b></div>

                                        <p class="mb-0">${value.tanggapan}</p>`;
                                        if (value.foto) {
                                            renderChat += `
                                            <div class="message-image mt-2">
                                                <button type="button" class="btn btn-link p-0" onclick="window.open('${value.foto}', '_blank')">
                                                    <img src="${value.foto}" alt="Foto Survei"
                                                        class="img-fluid rounded" style="max-width: 200px;">
                                                </button>
                                            </div>`;
                                        }
                                        renderChat += `
                                        <div class="mt-2"> ${div_tindak_lanjut} </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
                        } else { //chat aduan
                            renderChat += `
                <div class="chat-message user-message mb-3">
                    <div class="d-flex flex-row-reverse">
                        <div>
                            <div class="message bg-light-danger border border-danger rounded p-3 mb-1 shadow-sm">
                                <div class="d-flex align-items-start">
                                    <img src="{{ url('images/logo/user.png') }}" alt="User Avatar"
                                        class="rounded-circle me-2" style="width:35px !important; height:35px !important" width="32" height="32">

                                    <div style="width: fit-content;">
                                        <b>${value.user}</b>
                                        <div class="message-info text-muted small mb-2"><b>${formatDateTime(value.tanggal_tanggapan)} WIB</b></div>

                                        <p class="mb-0">${value.tanggapan}</p>`;
                                        if (value.foto) {
                                            renderChat += `
                                            <div class="message-image mt-2">
                                                <button type="button" class="btn btn-link p-0" onclick="window.open('${value.foto}', '_blank')">
                                                    <img src="${value.foto}" alt="Foto Survei"
                                                        class="img-fluid rounded" style="max-width: 200px;">
                                                </button>
                                            </div>`;
                                        }
                                        renderChat += `
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
                        }
                    });

                    $('.chat-history-content').html(renderChat);

                    setTimeout(() => {
                        const chatHistory = $(".chat-history-content");
                        chatHistory.animate({
                            scrollTop: chatHistory[0].scrollHeight
                        }, 1000);
                    }, 2000);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Gagal memuat tanggapan.',
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error listing tanggapan:', xhr.responseText || error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat memuat tanggapan.',
                });
            },
            complete: function() {
                $('#send-message-btn').prop('disabled', false);
                $('#attach-image-btn').prop('disabled', false);
            }
        });
    }


    $('#chat-form').on('submit', function(e) {
        e.preventDefault(); // Mencegah form submit secara default
        // Ambil data dari form
        const tanggapan = $('#message-input').val();
        const tgl_tindak_lanjut = $('#tanggal_tindak_lanjut').val();
        const pukul_tindak_lanjut = $('#pukul_tindak_lanjut').val();
        const keluhanId = $('#keluhan_id').val();
        const no_tiket = $('#no_tiket').val();
        const nik = $('#nik').val();
        const foto = $('#attach-image-btn input[type="file"]')[0].files[0];

        // Validasi input
        if (!tanggapan) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Tanggapan tidak boleh kosong.',
            });
            return;
        }

        // Siapkan FormData untuk mengirim data multipart
        let formData = new FormData();
        formData.append('tanggapan', tanggapan);
        formData.append('keluhan_id', keluhanId);
        formData.append('no_tiket', no_tiket);
        formData.append('nik', nik);
        formData.append('tanggal_tindak_lanjut', tgl_tindak_lanjut);
        formData.append('pukul_tindak_lanjut', pukul_tindak_lanjut);
        if (foto) {
            formData.append('foto', foto);
        }

        // Kirim data menggunakan AJAX
        $.ajax({
            url: "{{ route('pengaduan.insertTanggapan') }}", // Route Laravel untuk insertTanggapan
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'), // Tambahkan CSRF token
            },
            beforeSend: function() {
                // Tampilkan indikator loading jika diperlukan
                $('#send-message-btn').prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i>');
            },
            success: function(response) {
                $('.invalid-feedback').text('');
                $('.form-control').removeClass('is-invalid');
                if (response.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                    });

                    // Reset form
                    resetChatForm();
                    // Memuat ulang tanggapan setelah menambahkan tanggapan
                    listTanggapan(keluhanId);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Gagal menambahkan tanggapan.',
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    // Loop setiap error dan tempel ke fieldnya
                    Object.keys(errors).forEach(function(key) {
                        let input = $('[name="'+ key +'"]');
                        input.addClass('is-invalid');
                        input.next('.invalid-feedback').text(errors[key][0]);
                    });
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat mengirim tanggapan.',
                });
            },
            complete: function() {
                // Sembunyikan indikator loading
                $('#send-message-btn').prop('disabled', false).html(
                    '<i class="fas fa-paper-plane"></i>');
            },
        });
    });

    function resetChatForm() {
        // Reset input teks
        $('#message-input').val('');
        $('#tanggal_tindak_lanjut').val('');
        $('#pukul_tindak_lanjut').val('');

        // Reset input file
        $('#attach-image-btn input[type="file"]').val('');

        // Sembunyikan preview gambar
        $('.discussion-content #image-preview').addClass('d-none').find('img').attr('src', '');

    }

    function checkTokenMedcen() {
        $.ajax({
            type: "GET",
            url: "{{ route('pengaduan.checkTokenMedcen') }}",
            dataType: "json",
            beforeSend: function() {
                // Tambahkan indikator loading jika diperlukan
                $('#loading-indicator').show();
            },
            success: function(response) {
                if (!response.status) {
                    let redirect = response.redirect;
                    let isOPD = response.is_opd;
                    // if (isOPD) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Token Media Center tidak valid.',
                            confirmButtonText: 'Klik Disini'
                        }).then(() => {
                            window.location.href = redirect;
                        });
                    // } else {
                    //     Swal.fire({
                    //         icon: 'error',
                    //         title: 'Error',
                    //         text: response.message || 'Token Media Center tidak valid.',
                    //         confirmButtonText: 'Klik Disini'
                    //         // showConfirmButton: true
                    //     }).then(() => {
                    //         window.location.href = redirect;
                    //     });
                    // }
                } else {
                    // Jika token valid, panggil fungsi berikut
                    listTabPengaduan();
                    listTabTanggapan();
                    initMap();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error checking token:', xhr.responseText || error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat memeriksa token Media Center. Silakan coba lagi.',
                    showConfirmButton: true
                });
            },
            complete: function() {
                // Sembunyikan indikator loading
                $('#loading-indicator').hide();
            }
        });
    }
    $("#addPengaduanBtn").click(function(e) {
        e.preventDefault();
        getMasterKategori();
        getMasterTopik();
        getMasterInstansi();
        getMasterKecamatan();
    });

    $('#submitPengaduan').click(function(e) {
        e.preventDefault();

        // Ambil elemen form
        let form = $('#pengaduanForm');

        // Ambil data dari form
        let formData = new FormData(form[0]);

        // Kirim data menggunakan AJAX
        $.ajax({
            url: "{{ route('pengaduan.store') }}", // Ganti dengan route yang sesuai
            type: "POST",
            data: formData,
            processData: false, // Jangan proses data karena menggunakan FormData
            contentType: false, // Jangan atur contentType karena menggunakan FormData
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Tambahkan CSRF token
            },
            beforeSend: function() {
                // Tambahkan indikator loading jika diperlukan
                $('#submitPengaduan').prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> Mengirim...');
            },
            success: function(response) {
                // Tampilkan pesan sukses
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message || 'Pengaduan berhasil disubmit.',
                });
                listTabPengaduan();

                // Reset form
                form[0].reset();
                $('.select2').val(null).trigger('change'); // Reset select2
                $('.modal').modal('hide');
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
            },
            error: function(xhr) {
                // Tampilkan pesan error
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON?.message ||
                        'Terjadi kesalahan saat mengirim pengaduan.',
                });
            },
            complete: function() {
                // Kembalikan tombol ke kondisi semula
                $('#submitPengaduan').prop('disabled', false).html(
                    '<i class="fas fa-paper-plane me-1"></i>Submit Pengaduan');
            }
        });
    });

    // Inisialisasi Map
    let map;
    let marker;
    let infoWindow;
    let center = {
        lat: -7.250445,
        lng: 112.768845
    }; // Default fallback location: Surabaya

    async function initMap() {
        // Request needed libraries.
        //@ts-ignore
        const [{
            Map
        }, {
            AdvancedMarkerElement
        }] = await Promise.all([
            google.maps.importLibrary("marker"),
            google.maps.importLibrary("places")
        ]);

        // Initialize the map with default center first
        map = new google.maps.Map(document.getElementById('map'), {
            center,
            zoom: 13,
            mapId: '4504f8b37365c3d0',
            mapTypeControl: false,
            streetViewControl: false
        });

        //@ts-ignore
        const placeAutocomplete = new google.maps.places.PlaceAutocompleteElement();
        placeAutocomplete.id = 'search-location';
        placeAutocomplete.locationBias = center;

        const card = document.getElementById('place-autocomplete-card');
        //@ts-ignore
        card.appendChild(placeAutocomplete);

        // Create infoWindow first
        infoWindow = new google.maps.InfoWindow({});

        // Initialize marker with default position first
        marker = new google.maps.marker.AdvancedMarkerElement({
            map,
            position: center,
            gmpDraggable: true,
            gmpClickable: true
        });

        // Add dragend listener to marker
        marker.addListener('dragend', function() {
            const position = marker.position;
            $('#latitude').val(position.lat);
            $('#longitude').val(position.lng);
            updateInfoWindow('<div id="infowindow-content">Lokasi yang dipilih</div>', position);
        });

        // Try to get user's current location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    // Update center to user's location
                    const userPos = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };

                    // Update map and marker position
                    map.setCenter(userPos);
                    marker.position = userPos;

                    // Update info window
                    updateInfoWindow('<div id="infowindow-content">Lokasi Anda saat ini</div>', userPos);

                    // Update form fields
                    $('#latitude').val(userPos.lat);
                    $('#longitude').val(userPos.lng);
                },
                () => {
                    // If geolocation fails, use default location
                    handleLocationError(true, infoWindow, center);
                    updateInfoWindow('<div id="infowindow-content">Lokasi default</div>', center);
                }
            );
        } else {
            // Browser doesn't support Geolocation
            handleLocationError(false, infoWindow, center);
            updateInfoWindow('<div id="infowindow-content">Lokasi default</div>', center);
        }

        // Add the gmp-placeselect listener
        //@ts-ignore
        placeAutocomplete.addEventListener('gmp-select', async ({
            placePrediction
        }) => {
            const place = placePrediction.toPlace();
            await place.fetchFields({
                fields: ['displayName', 'formattedAddress', 'location']
            });
            var address = place.formattedAddress;

            if (place.viewport) {
                map.fitBounds(place.viewport);
            } else {
                map.setCenter(place.location);
                map.setZoom(17);
            }

            let content = '<div id="infowindow-content">' +
                '<span id="place-displayname" class="title">' + place.displayName + '</span><br />' +
                '<span id="place-address">' + place.formattedAddress + '</span>' +
                '</div>';
            updateInfoWindow(content, place.location);
            marker.position = place.location;

            $('#latitude').val(marker.position.lat);
            $('#longitude').val(marker.position.lng);
            $('#location').val(address);
        });
    }

    function updateInfoWindow(content, position) {
        infoWindow.setContent(content);
        infoWindow.setPosition(position);
        infoWindow.open({
            map,
            anchor: marker,
            shouldFocus: false,
        });
    }

    function handleLocationError(browserHasGeolocation, infoWindow, pos) {
        infoWindow.setPosition(pos);
        infoWindow.setContent(
            browserHasGeolocation ?
            "Error: Layanan geolokasi gagal atau tidak diizinkan." :
            "Error: Browser tidak mendukung geolokasi.",
        );
        infoWindow.open(map);
    }

    function formatDate(datetime) {
        if (!datetime) return '-';
        var parts = datetime.split(' ');
        var dateParts = parts[0].split('-');
        var monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        return `${dateParts[0]} ${monthNames[parseInt(dateParts[1], 10) - 1]} ${dateParts[2]}`;
    }

    function formatDateTime(datetime) {
        if (!datetime) return '-';
        var parts = datetime.split(' ');
        var dateParts = parts[0].split('-');
        var timeParts = parts[1] ? parts[1].split(':') : ['00', '00', '00'];

        var monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        var tahun = dateParts[0];
        var bulan = monthNames[parseInt(dateParts[1], 10) - 1];
        var tanggal = dateParts[2];
        var jam = timeParts[0];
        var menit = timeParts[1];

        return `${tahun} ${bulan} ${tanggal} ${jam}:${menit}`;
    }

    function parseYMD(dateStr) {
        if (!dateStr) return null;
        const [day, month, year] = dateStr.split('-');
        return new Date(`${year}-${month}-${day}`);
    }

    function getTimeFromDateTime(dateTime) {
        if (!dateTime) return 'N/A'; // Jika dateTime kosong, kembalikan 'N/A'
        const parts = dateTime.split(' '); // Pisahkan tanggal dan waktu
        return parts[1] || 'N/A'; // Ambil bagian waktu (index ke-1)
    }

    function colorStatus(status) {
        switch (status.toLowerCase()) {
            case 'selesai':
                return '#28a745'; // hijau
            case 'belum ditanggapi':
                return '#dc3545'; // merah
            case 'sudah ditindaklanjuti':
                return '#FF8C00'; // orange
            case 'sedang ditindaklanjuti':
                return '#e7dd10'; // kuning
            default:
                return '#6c757d'; // abu
        }
    }

    let allPengaduanData = []; // Semua data hasil fetch
    let currentPagePengaduan = 1;
    const perPagePengaduan = 5; // Sesuaikan jumlah per halaman

    function listTabPengaduan() {
        const container = $('.pengaduan-container');
        $(".flatpickrPengaduan").prop('disabled', true);
        $("#pengaduan select.form-select, #pengaduan input.form-control").prop('disabled', true);

        container.html(
            '<div class="text-center py-5"><div class="spinner-border text-danger" role="status"></div><p class="mt-3">Memuat data...</p></div>'
        );
        $('#pagination_pengaduan').html('');

        const status = $('#status_pengaduan').val();
        const kategori = $('#kategori_pengaduan').val();
        const topik = $('#topik_pengaduan').val();
        const tanggalMulai = $('#tanggal_mulai').val();
        const tanggalSelesai = $('#tanggal_selesai').val();
        const search = $('#keyword_pengaduan').val()?.trim().toLowerCase();
        const name = $('#no_tiket_pengaduan').val();
        const kelurahan_id = $('#kelurahan_pengaduan').val();
        const kecamatan_id = $('#kecamatan_pengaduan').val();

        $.ajax({
            type: "POST",
            url: "{{ route('pengaduan.listTabPengaduan') }}",
            data: {
                status: status,
                kategori_id: kategori,
                topik_id: topik,
                tanggal_start: tanggalMulai,
                tanggal_end: tanggalSelesai,
                name: name,
                kelurahan_id: kelurahan_id,
                kecamatan_id: kecamatan_id
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "json",
            success: function(response) {
                if (response.result && response.result.length > 0) {
                    let filtered = response.result;

                    if (search) {
                        filtered = filtered.filter(pengaduan => {
                            return (
                                /* (pengaduan.topik || '').toLowerCase().includes(search) ||
                                (pengaduan.kategori || '').toLowerCase().includes(search) ||
                                (pengaduan.status || '').toLowerCase().includes(search) || */
                                (pengaduan.keluhan || '').toLowerCase().includes(search)
                                /* ||
                                                               (pengaduan.name || '').toLowerCase().includes(search) ||
                                                               (pengaduan.nama_warga || '').toLowerCase().includes(search) ||
                                                               (pengaduan.instansi || '').toLowerCase().includes(search) */
                            );
                        });
                    }

                    allPengaduanData = filtered;
                    if (minDatePengaduan == null || maxDatePengaduan == null) {
                        const minMaxDatePengaduan = getMinMaxDateFromData(allPengaduanData);
                        minDatePengaduan = minMaxDatePengaduan.min;
                        maxDatePengaduan = minMaxDatePengaduan.max;

                        $(".flatpickrPengaduan").flatpickr({
                            dateFormat: 'd-m-Y',
                            allowInput: true,
                            minDate: minDatePengaduan,
                            maxDate: maxDatePengaduan
                        });
                    }

                    $(".flatpickrPengaduan").prop('disabled', false);
                    $("#pengaduan select.form-select, #pengaduan input.form-control").prop('disabled',
                        false);
                    currentPagePengaduan = 1;

                    if (allPengaduanData.length === 0) {
                        container.html(`
                        <div class="text-center py-5">
                            <i class="fas fa-info-circle fa-3x text-muted"></i>
                            <p class="mt-3">Tidak ada data pengaduan yang sesuai filter pencarian.</p>
                            <p class="text-muted">Coba ubah kata kunci pencarian Anda.</p>
                        </div>
                    `);
                        $('#pagination_pengaduan').html('');
                    } else {
                        renderPaginatedDataPengaduan();
                    }

                } else {
                    allPengaduanData = [];
                    container.html(`
                    <div class="text-center py-5">
                        <i class="fas fa-info-circle fa-3x text-muted"></i>
                        <p class="mt-3">Tidak ada data pengaduan.</p>
                    </div>
                `);
                    $('#pagination_pengaduan').html('');
                }
            },
            error: function(xhr) {
                console.error('Error fetching pengaduan:', xhr.responseText);
                container.html(
                    '<div class="text-center py-5"><i class="fas fa-exclamation-circle fa-3x text-danger"></i><p class="mt-3">Terjadi kesalahan saat memuat data.</p></div>'
                );
                $('#pagination_pengaduan').html('');
            }
        });
    }

    function getMinMaxDateFromData(data, field = 'tanggal_keluhan') {
        const parseDate = (str) => {
            const [datePart] = str.split(' ');
            const [d, m, y] = datePart.split('-').map(Number);
            return new Date(y, m - 1, d);
        };

        const formatDate = (date) => {
            const dd = String(date.getDate()).padStart(2, '0');
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const yyyy = date.getFullYear();
            return `${dd}-${mm}-${yyyy}`;
        };

        const dateObjects = data
            .map(item => parseDate(item[field]))
            .filter(d => !isNaN(d));

        if (dateObjects.length > 0) {
            const minDate = new Date(Math.min(...dateObjects));
            const maxDate = new Date(Math.max(...dateObjects));
            return {
                min: formatDate(minDate),
                max: formatDate(maxDate)
            };
        }

        return {
            min: null,
            max: null
        };
    }


    function applyFiltersPengaduan() {
        currentPagePengaduan = 1;
        listTabPengaduan();
    }

    function renderPengaduan(data) {
        const renderedData = data;

        let renderCards = "";
        renderedData.forEach((pengaduan) => {
            let btn_delete = '';
            // if (pengaduan.status == 'BELUM DITANGGAPI') {
            //     btn_delete =  `<button type="button" class="btn btn-outline-danger w-100 py-2 shadow-sm btn-delete-pengaduan " id="btn_delete" data-id="${pengaduan.id}" data-name="${pengaduan.name}" data-status="${pengaduan.status}" >
            //                             <i class="fa fa-trash me-2"></i>Hapus Pengaduan
            //                         </button>`;
            // }
            renderCards += `
        <div class="complaint-card card mb-4 shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-white py-3 px-4 border-bottom border-light">
                <div class="row align-items-center">
                    <div class="col-12 col-lg-8">
                        <div class="d-flex align-items-center">
                            <div class="status-indicator me-3" style="width: 12px; height: 12px; border-radius: 50%; background-color: ${colorStatus(pengaduan.status)};"></div>
                            <h5 class="mb-0 fw-bold">${pengaduan.topik}</h5>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 text-lg-end mt-2 mt-lg-0">
                        <span class="badge rounded-pill px-3 py-2" style="background-color: ${colorStatus(pengaduan.status)};">
                            <i class="fas fa-clock me-1"></i>${pengaduan.status.toUpperCase()}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                <!-- Meta Information Row -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-3">
                        <div class="d-flex align-items-center">
                            <span class="ticket-icon bg-light p-2 rounded-circle me-2">
                                <i class="fas fa-ticket-alt text-danger"></i>
                            </span>
                            <div>
                                <small class="text-muted d-block">Nomor Tiket</small>
                                <strong>${pengaduan.name || "N/A"}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 d-flex justify-content-start">
                        <div class="d-flex align-items-center">
                            <span class="ticket-icon bg-light p-2 rounded-circle me-2">
                                <i class="fas fa-user text-danger"></i>
                            </span>
                            <div>
                                <small class="text-muted d-block">Pelapor</small>
                                <strong>${pengaduan.nama_author || "N/A"}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 d-flex justify-content-end">
                        <div class="d-flex align-items-center">
                            <span class="ticket-icon bg-light p-2 rounded-circle me-2">
                                <i class="far fa-clock text-danger"></i>
                            </span>
                            <div>
                                <small class="text-muted d-block">Dilaporkan pada</small>
                                <strong>${formatDate(pengaduan.tanggal_keluhan)}</strong>
                                <small class="text-muted d-block">${getTimeFromDateTime(pengaduan.tanggal_keluhan) || "N/A"}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category and Institution Row -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <div class="complaint-category p-3 bg-light rounded-3 h-100">
                            <h6 class="mb-2 text-muted">
                                <i class="fas fa-tag me-2 text-danger"></i>Kategori
                            </h6>
                            <div class="fw-semibold">${pengaduan.kategori || "Tidak Ada Kategori"}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="complaint-category p-3 bg-light rounded-3 h-100">
                            <h6 class="mb-2 text-muted">
                                <i class="fas fa-building me-2 text-danger"></i>OPD Tujuan
                            </h6>
                            <div class="fw-semibold">${pengaduan.instansi || "Tidak Ada Instansi"}</div>
                        </div>
                    </div>
                </div>

                <!-- Complaint Content Row -->
                <div class="row g-3">
                    <div class="col-12">
                        <h6 class="mb-3 text-muted">
                            <i class="fas fa-comment-alt me-2 text-danger"></i>Pengaduan
                        </h6>
                        <div class="row g-5">
                            <div class="col-12 col-md-9">
                                <div class="p-4 bg-light rounded-3 complaint-text" style="min-height: 100px;">
                                    ${pengaduan.keluhan || "Tidak Ada Keluhan"}
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="d-flex flex-column justify-content-center h-100">
                                    <button type="button" class="btn btn-danger w-100 py-2 shadow-sm btn-detail mb-2" data-bs-toggle="modal" data-bs-target="#detailPengaduanModal" data-id="${pengaduan.id}" data-name="${pengaduan.name}" data-status="${pengaduan.status}" data-email="${pengaduan.email}"  >
                                        <i class="far fa-eye me-2"></i>Lihat Detail
                                    </button>
                                    ${btn_delete}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;
        });

        $(".pengaduan-container").html(
            renderCards ||
            '<div class="text-center py-5"><div class="empty-state"><i class="fas fa-search fa-3x text-muted mb-3"></i><p class="fs-5 fw-light">Tidak ada data pengaduan yang sesuai filter.</p><p class="text-muted">Coba ubah filter pencarian Anda</p></div></div>'
        );

        // Terapkan animasi setelah rendering
        applyCardAnimations();
    }

    function renderPaginatedDataPengaduan() {
        const start = (currentPagePengaduan - 1) * perPagePengaduan;
        const end = start + perPagePengaduan;
        const paginatedData = allPengaduanData.slice(start, end);

        renderPengaduan(paginatedData);
        renderPaginationPengaduan(allPengaduanData.length, perPagePengaduan, currentPagePengaduan);
    }

    function renderPaginationPengaduan(totalItems, itemsPerPage, current) {
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        if (totalPages <= 1) {
            $('#pagination_pengaduan').html('');
            return;
        }

        let html = '';

        // Tombol prev
        if (current > 1) {
            html +=
                `<button class="btn btn-outline-danger mx-1" onclick="goToPage(${current - 1})">&laquo; Prev</button>`;
        }

        const maxPagesToShow = 5;
        const half = Math.floor(maxPagesToShow / 2);
        let startPage = Math.max(1, current - half);
        let endPage = Math.min(totalPages, current + half);

        if (current <= half) {
            endPage = Math.min(totalPages, maxPagesToShow);
        } else if (current + half >= totalPages) {
            startPage = Math.max(1, totalPages - maxPagesToShow + 1);
        }

        // Tombol halaman pertama
        if (startPage > 1) {
            html += `<button class="btn btn-outline-danger mx-1" onclick="goToPage(1)">1</button>`;
            if (startPage > 2) {
                html += `<span class="mx-1">...</span>`;
            }
        }

        // Tombol tengah
        for (let i = startPage; i <= endPage; i++) {
            html +=
                `<button class="btn ${i === current ? 'btn-danger' : 'btn-outline-danger'} mx-1" onclick="goToPage(${i})">${i}</button>`;
        }

        // Tombol halaman terakhir
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                html += `<span class="mx-1">...</span>`;
            }
            html +=
                `<button class="btn btn-outline-danger mx-1" onclick="goToPage(${totalPages})">${totalPages}</button>`;
        }

        // Tombol next
        if (current < totalPages) {
            html +=
                `<button class="btn btn-outline-danger mx-1" onclick="goToPage(${current + 1})">Next &raquo;</button>`;
        }

        $('#pagination_pengaduan').html(html);
    }


    function goToPage(page) {
        currentPagePengaduan = page;
        renderPaginatedDataPengaduan();
        const container = document.querySelector('#pengaduan');
        container.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }


    let allTanggapanData = []; // Semua data hasil fetch
    let currentPageTanggapan = 1;
    const perPageTanggapan = 5; // Sesuaikan jumlah per halaman

    function listTabTanggapan() {

        $(".flatpickrTanggapan").prop('disabled', true);
        $("#tanggapan select.form-select, #tanggapan input.form-control").prop('disabled', true);

        const container = $('.tanggapan-container');
        container.html(
            '<div class="text-center py-5"><div class="spinner-border text-danger" role="status"></div><p class="mt-3">Memuat data...</p></div>'
        );
        $('#pagination_tanggapan').html('');

        const search = $('#keyword_tanggapan').val()?.trim().toLowerCase();
        const name = $('#cari_nomor_tiket').val();
        const nama_warga = $('#cari_nama_warga').val();
        const kelurahan_id = $('#filter_kelurahan_tanggapan').val();
        const kecamatan_id = $('#filter_kecamatan_tanggapan').val();
        const status = $('#status_tanggapan').val();
        const kategori = $('#kategori_tanggapan').val();
        const topik = $('#topik_tanggapan').val();
        const tanggalMulai = $('#tanggal_mulai_tanggapan').val();
        const tanggalSelesai = $('#tanggal_selesai_tanggapan').val();

        $.ajax({
            type: "POST",
            url: "{{ route('pengaduan.listTabTanggapan') }}",
            data: {
                status: status,
                kategori_id: kategori,
                topik_id: topik,
                tanggal_start: tanggalMulai,
                tanggal_end: tanggalSelesai,
                name: name,
                nama_warga: nama_warga,
                kelurahan_id: kelurahan_id,
                kecamatan_id: kecamatan_id
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: "json",
            success: function(response) {
                if (response.result && response.result.length > 0) {
                    let filtered = response.result;

                    if (search) {
                        filtered = filtered.filter(tanggapan => {
                            return (
                                /* (tanggapan.topik || '').toLowerCase().includes(search) ||
                                (tanggapan.kategori || '').toLowerCase().includes(search) ||
                                (tanggapan.status || '').toLowerCase().includes(search) || */
                                (tanggapan.keluhan || '').toLowerCase().includes(search)
                                /* ||
                                                               (tanggapan.name || '').toLowerCase().includes(search) ||
                                                               (tanggapan.nama_warga || '').toLowerCase().includes(search) ||
                                                               (tanggapan.instansi || '').toLowerCase().includes(search) */
                            );
                        });
                    }

                    allTanggapanData = filtered;
                    currentPageTanggapan = 1;

                    if (minDateTanggapan == null || maxDateTanggapan == null) {
                        const minMaxDateTanggapan = getMinMaxDateFromData(allTanggapanData);
                        minDateTanggapan = minMaxDateTanggapan.min;
                        maxDateTanggapan = minMaxDateTanggapan.max;
                        console.log(minDateTanggapan, maxDateTanggapan);

                        $(".flatpickrTanggapan").flatpickr({
                            dateFormat: 'd-m-Y',
                            allowInput: true,
                            minDate: minDateTanggapan,
                            maxDate: maxDateTanggapan
                        });
                    }

                    $(".flatpickrTanggapan").prop('disabled', false);
                    $("#tanggapan select.form-select:not(#filter_kelurahan_tanggapan), #tanggapan input.form-control")
                        .prop('disabled',
                            false);

                    if (allTanggapanData.length === 0) {
                        container.html(`
                        <div class="text-center py-5">
                            <i class="fas fa-info-circle fa-3x text-muted"></i>
                            <p class="mt-3">Tidak ada data tanggapan yang sesuai filter pencarian.</p>
                            <p class="text-muted">Coba ubah kata kunci pencarian Anda.</p>
                        </div>
                    `);
                        $('#pagination_tanggapan').html('');
                    } else {
                        renderPaginatedDataTanggapan();
                    }

                } else {
                    allTanggapanData = [];
                    container.html(`
                    <div class="text-center py-5">
                        <i class="fas fa-info-circle fa-3x text-muted"></i>
                        <p class="mt-3">Tidak ada data tanggapan.</p>
                    </div>
                `);
                    $('#pagination_tanggapan').html('');
                }
            },
            error: function(xhr) {
                console.error('Error fetching tanggapan:', xhr.responseText);
                container.html(
                    '<div class="text-center py-5"><i class="fas fa-exclamation-circle fa-3x text-danger"></i><p class="mt-3">Terjadi kesalahan saat memuat data.</p></div>'
                );
                $('#pagination_tanggapan').html('');
            }
        });
    }

    function applyFiltersTanggapan() {
        currentPageTanggapan = 1;
        listTabTanggapan();
    }

    function renderTanggapan(data) {
        const renderedData = data;

        let renderCards = "";
        renderedData.forEach((tanggapan) => {
            renderCards += `
        <div class="complaint-card card mb-4 shadow-sm border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-white py-3 px-4 border-bottom border-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="status-indicator me-3" style="width: 12px; height: 12px; border-radius: 50%; background-color: ${colorStatus(
                            tanggapan.status
                        )};"></div>
                        <h5 class="mb-0 fw-bold">${tanggapan.topik}</h5>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="background-color: ${colorStatus(
                        tanggapan.status
                    )};">
                        <i class="fas fa-clock me-1"></i>${tanggapan.status.toUpperCase()}
                    </span>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="complaint-meta d-flex justify-content-between align-items-center mb-3">
                    <span class="ticket-number d-flex align-items-center">
                        <span class="ticket-icon bg-light p-2 rounded-circle me-2">
                            <i class="fas fa-ticket-alt text-danger"></i>
                        </span>
                        <span>
                            <small class="text-muted d-block">Nomor Tiket</small>
                            <strong>${tanggapan.name || "N/A"}</strong>
                        </span>
                    </span>
                    <span class="complaint-date text-end">
                        <small class="text-muted d-block">Dilaporkan pada</small>
                        <strong>${formatDate(
                            tanggapan.tanggal_keluhan
                        )}</strong> <i class="far fa-clock mx-1 text-muted"></i> <strong>${
        getTimeFromDateTime(tanggapan.tanggal_keluhan) || "N/A"
        }</strong>
                    </span>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-3">
                        <div class="complaint-category p-3 bg-light rounded-3 h-100">
                            <h6 class="mb-2 text-muted">
                                <i class="fas fa-tag me-2 text-danger"></i>Kategori
                            </h6>
                            <div class="fw-semibold">${tanggapan.kategori || "Tidak Ada Kategori"}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-9">
                        <div class="complaint-category p-3 bg-light rounded-3 h-100">
                            <h6 class="mb-2 text-muted">
                                <i class="fas fa-user me-2 text-danger"></i>Nama Warga
                            </h6>
                            <div class="fw-semibold">
                                ${tanggapan.nama_warga || tanggapan.nama_nik || tanggapan.nama_author || "Tidak Ada Nama Warga"}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="complaint-content">
                    <div class="row g-3">
                        <div class="col-12 col-md-9">
                            <h6 class="mb-3 text-muted">
                                <i class="fas fa-comment-alt me-2 text-danger"></i>Tanggapan
                            </h6>
                            <div class="p-4 bg-light rounded-3 complaint-text" style="min-height: 100px;">
                                ${tanggapan.keluhan || "Tidak Ada Keluhan"}
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-flex flex-column justify-content-center">
                            <button type="button" class="btn btn-danger w-100 py-2 shadow-sm btn-detail" data-bs-toggle="modal" data-bs-target="#detailPengaduanModal"
                                data-id="${tanggapan.id}" data-name="${tanggapan.name}" data-status="${tanggapan.status}"  data-nik="${tanggapan.nik}" data-instansi_id="${tanggapan.instansi_id}">
                                <i class="far fa-eye me-2"></i>Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
        });

        $(".tanggapan-container").html(
            renderCards ||
            '<div class="text-center py-5"><div class="empty-state"><i class="fas fa-search fa-3x text-muted mb-3"></i><p class="fs-5 fw-light">Tidak ada data tanggapan yang sesuai filter.</p><p class="text-muted">Coba ubah filter pencarian Anda</p></div></div>'
        );

        // Terapkan animasi setelah rendering
        applyCardAnimations();
    }

    function renderPaginatedDataTanggapan() {
        const start = (currentPageTanggapan - 1) * perPageTanggapan;
        const end = start + perPageTanggapan;
        const paginatedData = allTanggapanData.slice(start, end);

        renderTanggapan(paginatedData);
        renderPaginationTanggapan(allTanggapanData.length, perPageTanggapan, currentPageTanggapan);
    }

    function renderPaginationTanggapan(totalItems, itemsPerPage, current) {
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        if (totalPages <= 1) {
            $('#pagination_tanggapan').html('');
            return;
        }

        let html = '';

        // Tombol prev
        if (current > 1) {
            html +=
                `<button class="btn btn-outline-danger mx-1" onclick="goToPageTanggapan(${current - 1})">&laquo; Prev</button>`;
        }

        const maxPagesToShow = 5;
        const half = Math.floor(maxPagesToShow / 2);
        let startPage = Math.max(1, current - half);
        let endPage = Math.min(totalPages, current + half);

        if (current <= half) {
            endPage = Math.min(totalPages, maxPagesToShow);
        } else if (current + half >= totalPages) {
            startPage = Math.max(1, totalPages - maxPagesToShow + 1);
        }

        // Tombol halaman pertama
        if (startPage > 1) {
            html += `<button class="btn btn-outline-danger mx-1" onclick="goToPageTanggapan(1)">1</button>`;
            if (startPage > 2) {
                html += `<span class="mx-1">...</span>`;
            }
        }

        // Tombol tengah
        for (let i = startPage; i <= endPage; i++) {
            html +=
                `<button class="btn ${i === current ? 'btn-danger' : 'btn-outline-danger'} mx-1" onclick="goToPageTanggapan(${i})">${i}</button>`;
        }

        // Tombol halaman terakhir
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                html += `<span class="mx-1">...</span>`;
            }
            html +=
                `<button class="btn btn-outline-danger mx-1" onclick="goToPageTanggapan(${totalPages})">${totalPages}</button>`;
        }

        // Tombol next
        if (current < totalPages) {
            html +=
                `<button class="btn btn-outline-danger mx-1" onclick="goToPageTanggapan(${current + 1})">Next &raquo;</button>`;
        }

        $('#pagination_tanggapan').html(html);
    }


    function goToPageTanggapan(page) {
        currentPageTanggapan = page;
        renderPaginatedDataTanggapan();
        const container = document.querySelector('#tanggapan');
        container.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function applyCardAnimations() {
        // Tambahkan CSS untuk animasi jika belum ada
        if (!$("#card-animation-styles").length) {
            $("head").append(`
            <style id="card-animation-styles">
                /* Existing hover styles dipertahankan */
                .complaint-card {
                    transition: all 0.3s ease;
                    opacity: 0;
                    transform: translateY(20px);
                }
                .complaint-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
                }
                .ticket-icon {
                    transition: all 0.3s ease;
                }
                .complaint-card:hover .ticket-icon {
                    background-color: #e8f3ff !important;
                }
                .btn-detail {
                    transition: all 0.3s ease;
                }
                .btn-detail:hover {
                    transform: translateY(-2px);
                }

                /* Animation styles */
                @keyframes fadeInUp {
                    from {
                        opacity: 0;
                        transform: translateY(20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                .animate-card {
                    animation: fadeInUp 0.5s ease forwards;
                }
            </style>
        `);
        }

        // Tambahkan class animate-card ke setiap card dan atur delay
        $(".complaint-card").each(function(index) {
            $(this).addClass("animate-card");
            $(this).css("animation-delay", index * 0.1 + "s");
        });

        // Optional: Tambahkan Intersection Observer untuk animasi saat scroll
        if (typeof IntersectionObserver !== "undefined") {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.style.animationPlayState = "running";
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1,
                }
            );

            document.querySelectorAll(".animate-card").forEach((card) => {
                card.style.animationPlayState = "paused";
                observer.observe(card);
            });
        }
    }


    let pengaduanRefreshInterval = null;

    $('.pengaduan-container, .tanggapan-container').on('click', '.btn-detail', function() {

        resetChatForm();
        const pengaduanId = $(this).data('id');
        const noTiket = $(this).data('name');
        const nik = $(this).data('nik');
        $('#keluhan_id').val(pengaduanId);
        $('#no_tiket').val(noTiket);
        $('#nik').val(nik);
        const statusPengaduan = $(this).data('status');
        const instansiId = $(this).data('instansi_id') ?? null;
        const namePengaduan = $(this).data('name');
        const loadingHtml = `
                            <div class="card-body">
                                <div class="information-spinner text-center">
                                    <div class="spinner-border text-danger" role="status"></div>
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>`;

        if (!pengaduanId) {
            console.error('Pengaduan ID tidak ditemukan.');
            return;
        }


        if (pengaduanRefreshInterval) {
            clearInterval(pengaduanRefreshInterval);
            pengaduanRefreshInterval = null;
        }

        $('#detailPengaduanModalLabel').text(`Detail Pengaduan #${namePengaduan}`);
        $('#pengaduan-status').html(
            `<span class="badge text-white" style="background-color: ${colorStatus(statusPengaduan)};">${statusPengaduan}</span>`
        );
        $('#btn_selesaikan').hide();
        $('#btn_delete').hide();

        const modalBody = $('#detailPengaduanModal .card-body-information');
        modalBody.html('');

        const modalBodyChat = $('#detailPengaduanModal .chat-history-content');
        modalBodyChat.html(loadingHtml);
        $('.loading').show();
        $('#send-message-btn').prop('disabled', true);
        $('#attach-image-btn').prop('disabled', true);
        const url = "{{ route('pengaduan.detailPengaduan', ':id') }}".replace(':id', pengaduanId);

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(response) {

                let html = response.content;
                let data = response.data;
                let keluhanId = data.id;
                let keluhanName = data.name;
                // console.log('datanya', data);

                $('#detailPengaduanModal .card-body-information').html(html);
                listTanggapan(keluhanId, keluhanName);

                var surabaya = {
                    lat: -7.2575,
                    lng: 112.7521
                };
                var map = new google.maps.Map(document.getElementById('mapDetail'), {
                    zoom: 13,
                    center: surabaya
                });

                // Ensure that the latitude and longitude values are numbers
                var latitude = parseFloat(data.latitude);
                var longitude = parseFloat(data.longitude);

                if (!isNaN(latitude) && !isNaN(longitude)) {
                    var marker = new google.maps.Marker({
                        position: {
                            lat: latitude,
                            lng: longitude
                        },
                        map: map,
                        draggable: false
                    });
                } else {
                    console.error('Latitude or longitude is not a valid number:', data.latitude,
                        data.longitude);
                }

                if (data.status_chat && statusPengaduan != 'SELESAI') {
                    $('#detailPengaduanModal .chat-input-area').show();
                    if (instansiId) {
                        $('.tgl_tindak_lanjut').show();
                    }else{
                        $('.tgl_tindak_lanjut').hide();
                    }
                }else{
                    $('#detailPengaduanModal .chat-input-area').hide();
                }

                if (data.id_role == 9 && statusPengaduan == 'SUDAH DITINDAKLANJUTI' && data.status_chat) {
                    $('#btn_selesaikan').show();
                }

                if (data.btn_delete) {
                    $('#btn_delete').show();
                }

                $('.loading').hide();

                pengaduanRefreshInterval = setInterval(function() {
                    listTanggapan(keluhanId, keluhanName);
                }, 10000);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching pengaduan details:', xhr.responseText || error);
                alert('Terjadi kesalahan saat memuat detail pengaduan. Silakan coba lagi.');
            }
        });
    });

    $('#detailPengaduanModal').on('hidden.bs.modal', function() {
        if (pengaduanRefreshInterval) {
            clearInterval(pengaduanRefreshInterval);
            pengaduanRefreshInterval = null;
        }
    });


    $('.pengaduan-container').on('click', '.btn-delete', function() {
        let pengaduanId = $(this).data('id');
        let url = "{{ route('pengaduan.destroy', ':id') }}".replace(':id', pengaduanId);

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Pengaduan ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire(
                            'Terhapus!',
                            response.message,
                            'success'
                        );
                        // Refresh tabel pengaduan
                        listTabPengaduan();
                    },
                    error: function(xhr) {
                        Swal.fire(
                            'Gagal!',
                            xhr.responseJSON?.message ||
                            'Terjadi kesalahan saat menghapus pengaduan.',
                            'error'
                        );
                    }
                });
            }
        });
    });

    let dataTopik = [];

    function getMasterTopik() {
        $.ajax({
            url: '{{ route('pengaduan.masterTopik') }}',
            type: 'GET',
            success: function(response) {
                dataTopik = response.result;
                let renderOption = '';
                $.each(dataTopik, function(key, value) {
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#topik').append(renderOption);
            },
            error: function(xhr) {
                console.error('Error Master Topik:', xhr.responseText);
            }
        });
    }
    $("#topik").change(function(e) {
        e.preventDefault();

        let topikId = $(this).val();
        let renderOption = '';
        $.each(dataTopik, function(key, value) {
            if (value.id == topikId) {
                renderOption +=
                    `<option value="${value.id} selected disabled">${value.jenis_topik}</option>`;
            }
        });
        $('#jenis_topik').html(renderOption);

        let renderInstansi = '';
        $.each(dataTopik, function(key, value) {
            if (value.id == topikId) {
                let overrideInstansi = value.instansi;
                $.each(overrideInstansi, function(key, value) {
                    renderInstansi += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#instansi').html(renderInstansi);
            }
        });
    });

    function getMasterKategori() {
        $.ajax({
            url: '{{ route('pengaduan.masterKategori') }}',
            type: 'GET',
            success: function(response) {
                let data = response.result;
                let renderOption = '';
                $.each(data, function(key, value) {
                    if (value.id == 0) {
                        return;
                    }
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#kategori').append(renderOption);

            },
            error: function(xhr) {
                console.error('Error Master Kategori:', xhr.responseText);
            }
        });
    }

    function getFilterKategori() {
        $.ajax({
            url: '{{ route('pengaduan.masterKategori') }}',
            type: 'GET',
            success: function(response) {
                let data = response.result;
                let renderOption = '';
                $.each(data, function(key, value) {
                    if (value.id == 0) {
                        return;
                    }
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#kategori_pengaduan').append(renderOption);
                $('#kategori_tanggapan').append(renderOption);

            },
            error: function(xhr) {
                console.error('Error Master Kategori:', xhr.responseText);
            }
        });
    }

    function formatStatusName(name) {
        return name.replace(/_/g, ' ').toUpperCase();
    }

    function getFilterStatus() {
        $.ajax({
            url: '{{ route('pengaduan.masterStatus') }}',
            type: 'GET',
            success: function(response) {
                let data = response.result;
                let renderOption = '';

                $.each(data, function(key, value) {
                    const formattedName = formatStatusName(value.name);
                    renderOption += `<option value="${value.name}">${formattedName}</option>`;
                });
                $('#status_pengaduan').append(renderOption);
                $('#status_tanggapan').append(renderOption);
            },
            error: function(xhr) {
                console.error('Error fetching status list:', xhr);
            }
        });
    }


    function getFilterTopik() {
        $.ajax({
            url: '{{ route('pengaduan.masterTopik') }}',
            type: 'GET',
            success: function(response) {
                dataTopik = response.result;
                let renderOption = '';
                $.each(dataTopik, function(key, value) {
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#topik_pengaduan').append(renderOption);
                $('#topik_tanggapan').append(renderOption);
            },
            error: function(xhr) {
                console.error('Error Master Topik:', xhr.responseText);
            }
        });
    }

    function getMasterInstansi() {
        $.ajax({
            url: '{{ route('pengaduan.masterInstansi') }}',
            type: 'GET',
            success: function(response) {
                let data = response.result;
                let renderOption = '';
                $.each(data, function(key, value) {
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#instansi').append(renderOption);
            },
            error: function(xhr) {
                console.error('Error Master Instansi:', xhr.responseText);
            }
        });
    }

    function getMasterChannel() {
        $.ajax({
            url: '{{ route('pengaduan.masterChannel') }}',
            type: 'GET',
            success: function(response) {
                let data = response.result;
                let renderOption = '';
                $.each(data, function(key, value) {
                    if (value.id == 0) {
                        return;
                    }
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#channel').append(renderOption);
            },
            error: function(xhr) {
                console.error('Error Master Channel:', xhr.responseText);
            }
        });
    }
    $("#kecamatan").change(function(e) {
        e.preventDefault();
        let idKecamatan = $(this).val();
        getMasterKelurahan(idKecamatan);
    });

    function getMasterKecamatan() {
        $.ajax({
            url: '{{ route('pengaduan.masterKecamatan') }}',
            type: 'GET',
            success: function(response) {
                let data = response.result;
                let renderOption = '';

                $.each(data, function(key, value) {
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#kecamatan').html(renderOption);
            },
            error: function(xhr) {
                console.error('Error Master Kecamatan:', xhr.responseText);
            }
        });
    }

    function getMasterKelurahan(idKecamatan) {
        if (!idKecamatan) {
            return;
        }
        $.ajax({
            url: '{{ route('pengaduan.masterKelurahan') }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                idKecamatan: idKecamatan
            },
            success: function(response) {
                let data = response.result;
                let renderOption = '';
                $.each(data, function(key, value) {
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#kelurahan').html(renderOption);
                $("#kelurahan").removeAttr("disabled");
            },
            error: function(xhr) {
                console.error('Error Master Kelurahan:', xhr.responseText);
            }
        });
    }

    // $("#filter_kecamatan, #filter_kecamatan_tanggapan, #kecamatan_pengaduan").change(function(e) {
    //     e.preventDefault();
    //     $('#filter_kelurahan_tanggapan, #kelurahan_pengaduan').prop('disabled', true);
    //     let idKecamatan = $(this).val();
    //     filterKelurahan(idKecamatan);
    // });

    $('#filter_kecamatan').change(function(e) {
        e.preventDefault();
        $('#filter_kelurahan').prop('disabled', true);
        let idKecamatan = $(this).val();
        filterKelurahan(idKecamatan);
    });

    $('#filter_kecamatan_tanggapan').change(function(e) {
        e.preventDefault();
        $('#filter_kelurahan_tanggapan').prop('disabled', true);
        let idKecamatan = $(this).val();
        filterKelurahan(idKecamatan);
    });

    $('#kecamatan_pengaduan').change(function(e) {
        e.preventDefault();
        $('#kelurahan_pengaduan').prop('disabled', true);
        let idKecamatan = $(this).val();
        filterKelurahan(idKecamatan);
    });

    function filterKecamatan() {
        $.ajax({
            url: '{{ route('pengaduan.masterKecamatan') }}',
            type: 'GET',
            success: function(response) {
                let data = response.result;
                let renderOption = '';

                $.each(data, function(key, value) {
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#filter_kecamatan').html(renderOption);
                $('#filter_kecamatan_tanggapan').html(renderOption);
                $('#kecamatan_pengaduan').html(renderOption);
            },
            error: function(xhr) {
                console.error('Error Master Kecamatan:', xhr.responseText);
            }
        });
    }

    function filterKelurahan(idKecamatan) {
        if (!idKecamatan) {
            return;
        }
        $.ajax({
            url: '{{ route('pengaduan.masterKelurahan') }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                idKecamatan: idKecamatan
            },
            success: function(response) {
                let data = response.result;
                let renderOption = '';
                $.each(data, function(key, value) {
                    renderOption += `<option value="${value.id}">${value.name}</option>`;
                });
                $('#filter_kelurahan').html(renderOption);
                $("#filter_kelurahan").removeAttr("disabled");

                $('#filter_kelurahan_tanggapan').html(renderOption);
                $("#filter_kelurahan_tanggapan").removeAttr("disabled");

                $('#kelurahan_pengaduan').html(renderOption);
                $("#kelurahan_pengaduan").removeAttr("disabled");
            },
            error: function(xhr) {
                console.error('Error Master Kelurahan:', xhr.responseText);
            }
        });
    }

    $('#btn_selesaikan').click(function(){
        let pengaduanId = $('#keluhan_id').val();
        const url = "{{ route('pengaduan.selesaikanPengaduan', ':id') }}".replace(':id', pengaduanId);

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log(response)
                let icon = 'error';
                let title = 'Gagal';
                if (response.status) {
                   icon = 'success';
                   title = 'Berhasil';
                }
                Swal.fire({
                    icon: icon,
                    title: title,
                    text: response.message,
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            },
            error: function(xhr, status, error) {
                console.error('Error fetching pengaduan details:', xhr.responseText || error);
                alert('Terjadi kesalahan saat memuat selesaikan pengaduan. Silakan coba lagi.');
            }
        });
    });

    $('#btn_delete').click(function(){
        let pengaduanId = $('#keluhan_id').val();
        const url = "{{ route('pengaduan.deletePengaduan') }}";

        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Pengaduan akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Aksi jika dikonfirmasi
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: { pengaduanId : pengaduanId},
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log(response)
                        let icon = 'error';
                        let title = 'Gagal';
                        if (response.status) {
                        icon = 'success';
                        title = 'Berhasil';
                        }
                        Swal.fire({
                            icon: icon,
                            title: title,
                            text: response.message,
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });

                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching pengaduan details:', xhr.responseText || error);
                        alert('Terjadi kesalahan saat memuat selesaikan pengaduan. Silakan coba lagi.');
                    }
                });
            }
        });

    })
</script>
