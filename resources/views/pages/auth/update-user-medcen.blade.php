@extends('layouts.auth', ['title' => 'Update-User-Media-Center'])

@push('styles')
<style>
    .input-field-register[readonly],
    .input-field-register[disabled],
    .select-field-register[readonly],
    .select-field-register[disabled] {
        background-color: #e9ecef;
        opacity: 1;
        border-color: #ced4da;
        cursor: not-allowed;
        color: #6c757d;
    }

    .input-field-register[readonly]::placeholder,
    .input-field-register[disabled]::placeholder,
    .select-field-register[readonly]::placeholder,
    .select-field-register[disabled]::placeholder {
        color: #6c757d;
    }

    /* Tampilan abu-abu seperti disabled tapi tetap bisa submit */
    .readonly-style {
        background-color: #f3f4f6 !important;
        /* abu-abu muda */
        color: #6b7280 !important;
        /* teks abu-abu */
        cursor: not-allowed;
        border-color: #d1d5db;
    }

    .readonly-style-select {
        background-color: #f3f4f6 !important;
        color: #6b7280 !important;
        cursor: not-allowed;
        pointer-events: none;
        border-color: #d1d5db;
    }

</style>
@endpush

@section('content')
<div class="bg-coverregis">
    <div class="main-container-regis">
        <img class="img-sby-regis mt-3" src="{{ url('images/illustration/logo-wargaku.png') }}" alt="sby" />
        <div class="registration-container mb-4">
            <h1 class="regis-title mt-4">UPDATE USER MEDIA CENTER</h1>
            <form action="{{ route('update.user.media-center.store') }}" method="POST">
                @csrf
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>

                        @endforeach
                    </ul>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @elseif(session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif
                <div class="reg-container">
                    <div class="reg-left">
                        <div class="input-container-register">
                            <p>Email</p>
                            <input class="input-field-register" name="email" type="text" value="{{ $profileMedcen['email'] }}"
                                placeholder="Email atau Username Anda..." readonly>
                        </div>
                        <div class="input-container-register">
                            <p>NIK</p>
                            <input class="input-field-register" name="nik" id="nik" value="{{ $profileMedcen['nik'] }}"
                                type="text" placeholder="NIK Anda..."
                                {{ $editable ? '' : 'readonly' }}>
                        </div>
                        <div class="input-container-register">
                            <p>Nama</p>
                            <input class="input-field-register" name="name" id="name_masking" type="text" value="{{ $profileMedcen['name'] ?? ''}}"
                                placeholder="Nama Anda..." readonly>
                            <input type="hidden" name="name" id="name" value="{{ $profileMedcen['name'] ?? '' }}">
                        </div>
                        <div class="input-container-register">
                            <p>Nomor Telepon</p>
                            <input class="input-field-register" name="phone" type="text" value="{{ old('phone', '') }}"
                                placeholder="Nomor Telepon Anda...">
                        </div>
                        <div class="input-container-register d-none">
                            <p>Tanggal Lahir</p>
                            <input class="input-field-register" name="date_of_birth" id="date_of_birth" type="date" value="{{ old('date_of_birth', '') }}"
                                placeholder="Tanggal Lahir Anda...">
                        </div>
                        <div class="input-container-register d-none">
                            <p>Jenis Kelamin {{ $profileMedcen['jenis_kelamin'] }}</p>
                            <select class="select-field-register" name="jenis_kelamin" id="jenisKelamin">
                                <option value="" disabled>Pilih Jenis Kelamin</option>
                                <option value="laki-laki" {{ $profileMedcen['jenis_kelamin'] == 'laki-laki' ? 'selected' : 'disabled' }}>Laki-laki</option>
                                <option value="perempuan" {{ $profileMedcen['jenis_kelamin'] == 'perempuan' ? 'selected' : 'disabled' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Alamat</p>
                            <textarea class="input-field-register readonly-style" name="address_masking" id="address_masking" cols="30" rows="10" style="height:115px"
                                placeholder="Alamat Anda..." style="height: 100px"></textarea>
                            <input type="hidden" name="address" id="address">
                        </div>
                    </div>

                    <div class="reg-right">
                        <div class="input-container-register">
                            <p>Provinsi</p>
                            <select class="select-field-register readonly-style-select" name="provinsi" id="provinsi">
                                <option value="" disabled selected>Pilih Provinsi</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Kota/Kabupaten</p>
                            <select class="select-field-register readonly-style-select" name="kota_kabupaten" id="kota_kabupaten">
                                <option value="" disabled selected>Pilih Kota / Kabupaten</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Kecamatan</p>
                            <select class="select-field-register readonly-style-select" class="select-field" name="kecamatan" id="kecamatan">
                                <option value="" disabled selected>Pilih Kecamatan</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Kelurahan</p>
                            <select class="select-field-register readonly-style-select" name="kelurahan" id="kelurahan">
                                <option value="" disabled selected>Pilih Kelurahan</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Password</p>
                            <div class="input-group mb-3 mt-2">
                                {{-- <input class="input-field-register" name="password" type="password" value="{{ $userPassword }}" placeholder="Password Anda..." readonly> --}}
                                <input class="form-control input-field-register mb-0" name="password" id="password" type="password" placeholder="Password Anda...">
                                <button class="btn btn-secondary togglePassword" type="button"
                                    onclick="togglePassword()">
                                    <i class="fas fa-eye-slash" style="font-size: 13px !important;" id="eye-icon-password"></i>
                                </button>
                            </div>
                        </div>
                        <div class="input-container-register">
                            <p>Konfirmasi Password</p>
                            <div class="input-group">
                                {{-- <input class="input-field-register" name="password_confirmation" type="password" value="{{ $userPassword }}" placeholder="Konfirmasi Password Anda..." readonly> --}}
                                <input class="form-control input-field-register mb-0" name="password_confirmation" id="konfirmasi_password" type="password" placeholder="Konfirmasi Password Anda...">
                                <button class="btn btn-secondary toggleKonfirmasiPassword" type="button"
                                    onclick="toggleKonfirmasiPassword()">
                                    <i class="fas fa-eye-slash" style="font-size: 13px !important;"
                                        id="eye-icon-konfirmasi-password"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border border-danger">
                    <div class="card-body">
                        <div class="text-danger" style="font-size: 10px">Password harus terdiri dari minimal 12 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol khusus (misalnya: !@#$%^&*()_+-=[]{}|;:,.<>?).</div>
                    </div>
                </div>
                {{-- <div class="reg-container">
                    <div class="reg-center" style="padding-left: 17px; padding-right: 17px">
                        <div class="input-container-register">
                            <p>Alamat</p>
                            <input class="input-field-register" name="address" value="{{ old('address', '') }}"
                                type="text" placeholder="Alamat Anda...">
                        </div>
                    </div>
                </div> --}}

                <p class="agreement-text">Dengan Klik Tombol "REGISTER", Anda Setuju Dengan Kebijakan Privasi Tentang
                    Penggunaan WargaKu</p>
                <button class="regis-button">Update</button>
                <!-- <a class="alr-have">Sudah punya akun?</a> -->
                <!-- <a class="login-link" href={{route('login')}}>Login Disini</a> -->
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // parse profileMedcen php to json
        const profileMedcen = @json($profileMedcen);

        // Load data provinsi pada #provinsi dari url source/data-provinsi otomatis
        dataProvinsi();

        var _nik = $('#nik').val();

        cekNIK(_nik);

        $('#provinsi').change(function() {
            let provinsiId = $(this).find(':selected').attr('data-provinsiId');
            let url = "{{ route('source.kota-kabupaten', ':provinsiId') }}";
            url = url.replace(':provinsiId', provinsiId);
            if (provinsiId) {
                $.ajax({
                    url,
                    success: function(res) {
                        if (res.status == 200) {

                            $("#kota_kabupaten").empty();
                            $("#kota_kabupaten").append(
                                `<option value="" disabled>Pilih Kota / Kabupaten</option>`
                            );
                            $.each(res.data, function(key, value) {
                                $("#kota_kabupaten").append(
                                    `<option value="${value['nm_kota_kabupaten']}" data-provinsiId="${value['m_provinsi_id']}" data-kotakabupatenId="${value['m_kota_kabupaten_id']}" selected>${value['nm_kota_kabupaten']}</option>`
                                );
                            });

                            $('#kota_kabupaten').trigger('change');
                        } else {
                            $("#kota_kabupaten").empty();
                        }
                    }
                });
            } else {
                $("#kota_kabupaten").empty();
            }
        });

        $('#kota_kabupaten').change(function() {
            let provinsiId = $(this).find(':selected').attr('data-provinsiId');
            let kotaKabupatenId = $(this).find(':selected').attr('data-kotakabupatenId');
            let url = "{{ route('source.kecamatan', [':provinsiId', ':kotaKabupatenId']) }}";
            url = url.replace(':provinsiId', provinsiId);
            url = url.replace(':kotaKabupatenId', kotaKabupatenId);
            if (kotaKabupatenId) {
                $.ajax({
                    url,
                    success: function(res) {
                        if (res.status == 200) {
                            $("#kecamatan").empty();
                            $("#kecamatan").append(
                                `<option value="" disabled selected>Pilih Kecamatan</option>`
                            );
                            $.each(res.data, function(key, value) {
                                if (value['kecamatan_medcen_id'] == profileMedcen.kecamatan_id.id) {
                                    $("#kecamatan").append(
                                        `<option value="${value['nm_kecamatan']}" data-kecamatanId="${value['m_kecamatan_id']}" data-kotaKabupatenId="${value['m_kota_kabupaten_id']}" data-provinsiId="${value['m_provinsi_id']}" ${value['kecamatan_medcen_id'] == profileMedcen.kecamatan_id.id ? 'selected' : ''}>${value['nm_kecamatan']}</option>`
                                    );
                                }
                            });

                            $('#kecamatan').trigger('change');
                        } else {
                            $("#kecamatan").empty();
                        }
                    }
                });
            } else {
                $("#kecamatan").empty();
            }
        });

        $('#kecamatan').change(function() {
            let provinsiId = $(this).find(':selected').attr('data-provinsiId');
            let kotaKabupatenId = $(this).find(':selected').attr('data-kotakabupatenId');
            let kecamatanId = $(this).find(':selected').attr('data-kecamatanId');
            let url = "{{ route('source.kelurahan', [':provinsiId', ':kotaKabupatenId', ':kecamatanId']) }}";
            url = url.replace(':provinsiId', provinsiId);
            url = url.replace(':kotaKabupatenId', kotaKabupatenId);
            url = url.replace(':kecamatanId', kecamatanId);
            if (kecamatanId) {
                $.ajax({
                    url,
                    success: function(res) {
                        if (res.status == 200) {
                            $("#kelurahan").empty();
                            $("#kelurahan").append(
                                `<option value="" disabled selected>Pilih Kelurahan</option>`
                            );
                            $.each(res.data, function(key, value) {
                                if (value['kelurahan_medcen_id'] == profileMedcen.kelurahan_id.id) {
                                    $("#kelurahan").append(
                                        `<option value="${value['nm_kelurahan']}" ${value['kelurahan_medcen_id'] == profileMedcen.kelurahan_id.id ? 'selected' : ''}>${value['nm_kelurahan']}</option>`
                                    );
                                }
                            });
                        } else {
                            $("#kelurahan").empty();
                        }
                    }
                });
            } else {
                $("#kelurahan").empty();
            }
        });
    });

    const dataProvinsi = () => {
        $.ajax({
            type: "GET",
            url: "{{ route('source.provinsi') }}",
            success: function(res) {
                if (res.status == 200) {
                    $("#provinsi").empty();
                    $("#provinsi").append(
                        `<option value="" disabled>Pilih Provinsi</option>`
                    );
                    $.each(res.data, function(key, value) {
                        $("#provinsi").append(
                            `<option value="${value['nm_provinsi']}" data-provinsiId="${value['m_provinsi_id']}" selected>${value['nm_provinsi']}</option>`
                        );

                        $("#provinsi").trigger("change");

                    });
                } else {
                    $("#provinsi").empty();
                }
            }
        });
    }

    $('#nik').on('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length === 16) {
            cekNIK(this.value);
        }
    });

    function cekNIK(nik) {
        // Validasi panjang NIK
        // if (!nik || nik.length !== 16) {
        //     return;
        // }

        $.ajax({
            url: "{{ route('encryptNIK') }}",
            method: 'POST',
            data: {
                nik: nik,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                    $.ajax({
                        type: "GET",
                        url: "{{ url('cek-nik-enc') }}",
                        data: {
                            nik: res.encrypted,
                            is_update_medcen : true
                        },
                        success: function(hasil) {
                            if (hasil.status === true) {
                                let data = hasil.result;

                                // Tetap memungkinkan pengiriman nilai gender & alamat via form,
                                // tapi disabled secara visual dengan styling
                                $('#jenisKelamin').val(data['jenis_kelamin'].toLowerCase());
                                    // .prop('disabled', false)
                                    // .addClass('select-field-register')
                                    // .val(data['jenis_kelamin'].toLowerCase());

                                // $('#provinsi, #kota_kabupaten, #kecamatan, #kelurahan')
                                //     .prop('disabled', false)
                                //     .addClass('select-field-register')
                                //     .css('pointer-events', 'none');

                                // Isi field
                                $('#name_masking').val(maskWords(data['nama_lengkap'], 1));
                                $('#address_masking').val(maskWords(data['alamat'], 2));

                                $('#name').val(data['nama_lengkap']);
                                $('#address').val(data['alamat']);
                                $('#date_of_birth').val(data['tgl_lahir']);

                                // Set dropdown alamat
                                setAddressDropdowns(
                                    data['id_provinsi'],
                                    data['id_kabupaten'],
                                    data['id_kecamatan'],
                                    data['id_kelurahan']
                                );
                            } else {
                                resetForm();

                                Swal.fire({
                                    icon: 'error',
                                    title: 'NIK Tidak Ditemukan',
                                    text: res.message || 'NIK yang Anda masukkan tidak terdaftar.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            resetForm();

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan saat memproses NIK.',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                // contoh: kirim encrypted ke proses selanjutnya
            }
        });

        
    }


    function setAddressDropdowns(provinsiId, kabupatenId, kecamatanId, kelurahanId) {
        // First, ensure provinsi is loaded and select it
        $.ajax({
            url: "{{ route('source.provinsi') }}",
            success: function(res) {
                if (res.status == 200) {
                    $("#provinsi").empty();
                    $("#provinsi").append(`<option value="" disabled selected>Pilih Provinsi</option>`);

                    $.each(res.data, function(key, value) {
                        let selected = value['m_provinsi_id'] == provinsiId;
                        $("#provinsi").append(
                            `<option value="${value['nm_provinsi']}"
                                data-provinsiId="${value['m_provinsi_id']}"
                                ${selected ? 'selected' : ''}>
                                ${value['nm_provinsi']}
                            </option>`
                        );
                    });

                    if (provinsiId) {
                        // After selecting province, load and select kabupaten
                        loadAndSelectKabupaten(provinsiId, kabupatenId, function() {
                            // After selecting kabupaten, load and select kecamatan
                            loadAndSelectKecamatan(provinsiId, kabupatenId, kecamatanId,
                                function() {
                                    // After selecting kecamatan, load and select kelurahan
                                    loadAndSelectKelurahan(provinsiId, kabupatenId, kecamatanId,
                                        kelurahanId);
                                });
                        });
                    }
                }
            }
        });
    }

    function loadAndSelectKabupaten(provinsiId, kabupatenId, callback) {
        let url = "{{ route('source.kota-kabupaten', ':provinsiId') }}";
        url = url.replace(':provinsiId', provinsiId);

        $.ajax({
            url: url,
            success: function(res) {
                if (res.status == 200) {
                    $("#kota_kabupaten").empty();
                    $("#kota_kabupaten").append(
                        `<option value="" disabled selected>Pilih Kota / Kabupaten</option>`);

                    $.each(res.data, function(key, value) {
                        let selected = value['m_kota_kabupaten_id'] == kabupatenId;
                        $("#kota_kabupaten").append(
                            `<option value="${value['nm_kota_kabupaten']}"
                                data-provinsiId="${value['m_provinsi_id']}"
                                data-kotakabupatenId="${value['m_kota_kabupaten_id']}"
                                ${selected ? 'selected' : ''}>
                                ${value['nm_kota_kabupaten']}
                            </option>`
                        );
                    });

                    if (callback) callback();
                }
            }
        });
    }

    function loadAndSelectKecamatan(provinsiId, kabupatenId, kecamatanId, callback) {
        let url = "{{ route('source.kecamatan', [':provinsiId', ':kotaKabupatenId']) }}";
        url = url.replace(':provinsiId', provinsiId);
        url = url.replace(':kotaKabupatenId', kabupatenId);

        $.ajax({
            url: url,
            success: function(res) {
                if (res.status == 200) {
                    $("#kecamatan").empty();
                    $("#kecamatan").append(`<option value="" disabled selected>Pilih Kecamatan</option>`);

                    $.each(res.data, function(key, value) {
                        let selected = value['m_kecamatan_id'] == kecamatanId;
                        $("#kecamatan").append(
                            `<option value="${value['nm_kecamatan']}"
                                data-kecamatanId="${value['m_kecamatan_id']}"
                                data-kotaKabupatenId="${value['m_kota_kabupaten_id']}"
                                data-provinsiId="${value['m_provinsi_id']}"
                                ${selected ? 'selected' : ''}>
                                ${value['nm_kecamatan']}
                            </option>`
                        );
                    });

                    if (callback) callback();
                }
            }
        });
    }

    function loadAndSelectKelurahan(provinsiId, kabupatenId, kecamatanId, kelurahanId) {
        let url = "{{ route('source.kelurahan', [':provinsiId', ':kotaKabupatenId', ':kecamatanId']) }}";
        url = url.replace(':provinsiId', provinsiId);
        url = url.replace(':kotaKabupatenId', kabupatenId);
        url = url.replace(':kecamatanId', kecamatanId);

        $.ajax({
            url: url,
            success: function(res) {
                if (res.status == 200) {
                    $("#kelurahan").empty();
                    $("#kelurahan").append(`<option value="" disabled selected>Pilih Kelurahan</option>`);

                    $.each(res.data, function(key, value) {
                        let selected = value['m_kelurahan_id'] == kelurahanId;
                        $("#kelurahan").append(
                            `<option value="${value['nm_kelurahan']}"
                                ${selected ? 'selected' : ''}>
                                ${value['nm_kelurahan']}
                            </option>`
                        );
                    });
                }
            }
        });
    }

    function maskWords(str, visibleWords = 1) {
        if (!str) return '';

        const words = str.trim().split(/\s+/);

        if (words.length <= visibleWords) {
            return str; // Tidak perlu masking jika jumlah kata <= visibleWords
        }

        const firstWords = words.slice(0, visibleWords);
        const maskedWords = words.slice(visibleWords).map(word => '*'.repeat(word.length));

        return [...firstWords, ...maskedWords].join(' ');
    }

    function resetForm() {
         // Reset input teks
        $('#name_masking, #address_masking, #date_of_birth')
            .val('')
            // .removeAttr('readonly')
            // .removeClass('input-field-register');

        // Reset select
        $('#jenisKelamin')
            .val('')
            // .prop('disabled', false)
            // .removeClass('select-field-register');

        // Reset alamat
        $('#provinsi, #kota_kabupaten, #kecamatan, #kelurahan')
            .val('')
            // .prop('disabled', false)
            // .css('pointer-events', 'auto')
            // .removeClass('select-field-register');

        $('#provinsi').trigger('change');

        $('#kota_kabupaten').empty().append('<option value="" disabled selected>Pilih Kota/Kabupaten</option>');
        $('#kecamatan').empty().append('<option value="" disabled selected>Pilih Kecamatan</option>');
        $('#kelurahan').empty().append('<option value="" disabled selected>Pilih Kelurahan</option>');

        $('#nik').removeAttr('readonly');
    }

    // Fungsi untuk toggle password menjadi text
    function togglePassword() {
        var passwordField = document.getElementById("password");
        var eyeIcon = document.getElementById("eye-icon-password");

        if (passwordField.type === "password") {
            passwordField.type = "text";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        } else {
            passwordField.type = "password";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        }
    }

    // Fungsi untuk toggle konfirmasi password menjadi text
    function toggleKonfirmasiPassword() {
        var konfirmasipasswordField = document.getElementById("konfirmasi_password");
        var eyeIcon = document.getElementById("eye-icon-konfirmasi-password");

        if (konfirmasipasswordField.type === "password") {
            konfirmasipasswordField.type = "text";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        } else {
            konfirmasipasswordField.type = "password";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        }
    }

</script>
@endpush
