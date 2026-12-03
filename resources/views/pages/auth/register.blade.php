@extends('layouts.auth', ['title' => 'Register-Page'])
@push('styles')
    <style>
        /* Pastiin teks yang diketik di semua input/textarea/select selalu hitam,
           jaga-jaga ada CSS lama yang bentrok nimpa warna teksnya. */
        #register-form-wrapper input[type="text"]:not(.readonly-style),
        #register-form-wrapper input[type="password"],
        #register-form-wrapper input[type="date"],
        #register-form-wrapper input:-webkit-autofill,
        #register-form-wrapper select:not(.readonly-style-select) {
            color: #010101 !important;
            -webkit-text-fill-color: #010101 !important;
        }

        /* Placeholder-nya (teks contoh/perintah di dalam input) tetep abu-abu,
           dipisah dari aturan di atas biar nggak ikut kehitaman */
        #register-form-wrapper input::placeholder,
        #register-form-wrapper textarea::placeholder {
            color: #64748B !important;
            -webkit-text-fill-color: #64748B !important;
            opacity: 1;
        }

        /* Icon centang/silang kecil di sebelah field (NIK, Tanggal Lahir, Captcha) */
        .nik-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%) scale(0.5);
            font-size: 16px;
            opacity: 0;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .nik-icon.show {
            opacity: 1;
            transform: translateY(-50%) scale(1);
        }

        .text-success { color: #50cd89 !important; }
        .text-danger { color: #f1416c !important; }

        #captcha-container img {
            width: 100% !important;
        }

        /* Tampilan abu-abu buat field yang keisi otomatis dari hasil validasi NIK,
           tetap bisa ke-submit walau keliatan kayak disabled */
        .readonly-style {
            background-color: #f3f4f6 !important;
            color: #6b7280 !important;
            cursor: not-allowed;
        }

        .readonly-style-select {
            background-color: #f3f4f6 !important;
            color: #6b7280 !important;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* Bentuk panel merah: sudut kiri membulat, DAN 2 titik ketemu garis
           diagonal (atas & bawah) juga dibulatin dikit -- pakai SVG clipPath
           (objectBoundingBox) biar proporsional di ukuran layar berapapun. */
        .login-panel-shape {
            clip-path: url(#loginPanelClip);
        }
    </style>
@endpush

@section('content')

<svg width="0" height="0" class="absolute">
    <defs>
        <clipPath id="loginPanelClip" clipPathUnits="objectBoundingBox">
            <path d="M 0.05,0
                     L 0.92,0
                     Q 0.95,0 0.9467,0.03
                     L 0.8433,0.97
                     Q 0.84,1 0.81,1
                     L 0.05,1
                     Q 0,1 0,0.95
                     L 0,0.05
                     Q 0,0 0.05,0
                     Z" />
        </clipPath>
    </defs>
</svg>

<div class="grid h-screen grid-cols-1 overflow-y-auto bg-white lg:grid-cols-[1.1fr_1fr] lg:overflow-hidden">

    {{-- ===== Panel ilustrasi ===== --}}
    <div class="login-panel-shape hidden bg-gradient-to-br from-[#B60101] via-[#B60101] via-20% to-[#6E0103] my-4 ml-4 lg:my-6 lg:ml-6 lg:mr-0 lg:flex">
        <div class="relative z-10 flex h-full w-full items-center justify-center pl-4 pr-24 py-10 xl:pl-6 xl:pr-32 xl:py-16">
            <img src="{{ asset('images/illustration/logo-wargaku.png') }}" alt="WargaKu Surabaya"
                class="max-h-full max-w-full object-contain"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        </div>
    </div>

    {{-- ===== Form (2 step) ===== --}}
    <div class="flex min-w-0 items-start justify-center overflow-y-auto p-6 lg:px-16 lg:py-16" id="register-form-wrapper">
        <div class="my-auto w-full max-w-2xl min-w-0 py-2">

            <form action="{{ route('register') }}" method="POST" id="registerForm">
                @csrf

                <div style="position:absolute; left:-9999px; top:-9999px; opacity:0; height:0; overflow:hidden;" aria-hidden="true">
                    <input type="text" name="fake_username" autocomplete="username" tabindex="-1">
                    <input type="password" name="fake_password" autocomplete="new-password" tabindex="-1">
                </div>

                @if ($errors->any())
                    <div class="relative mb-5 min-w-0 break-words rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-primaryRed" role="alert">
                        @if (count($errors) > 1)
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @else
                            {{ $errors->first() }}
                        @endif
                    </div>
                @elseif(session()->has('success'))
                    <div class="relative mb-5 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- STEP 1 -- Validasi NIK: mx-auto + max-w-md, SAMA PERSIS struktur kayak Login --}}
                <div id="step1" class="{{ $errors->any() ? 'hidden' : '' }} mx-auto max-w-md">
                    <h1 class="text-center text-3xl font-extrabold text-black-2 sm:text-4xl">Validasi NIK</h1>

                    <div class="mt-8 space-y-5">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-black-2">NIK</label>
                            <div class="relative">
                                <input type="text" id="nik" name="nik" maxlength="16" onkeyup="cekNikCheck()" autocomplete="off" data-lpignore="true" data-1p-ignore data-bwignore data-form-type="other"
                                    class="w-full rounded-2xl border border-stroke bg-whiten px-4 py-3 pr-10 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                                    placeholder="Masukan 16 Digit NIK">
                                <span id="icon-valid" class="nik-icon text-success">✔</span>
                                <span id="icon-invalid" class="nik-icon text-danger">✖</span>
                            </div>
                            <div id="nik-error" class="mt-1 text-xs text-danger"></div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-black-2">Tanggal Lahir</label>
                            <div class="relative">
                                <input type="date" id="tgl_lahir" onchange="cekTanggal()" autocomplete="off"
                                    class="w-full rounded-2xl border border-stroke bg-whiten px-4 py-3 pr-16 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed [&::-webkit-calendar-picker-indicator]:opacity-0">
                                <button type="button" onclick="openDatePicker()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-body hover:text-primaryRed">
                                    <i class="fa-solid fa-calendar-days"></i>
                                </button>
                                <span id="tgl-valid" class="nik-icon text-success" style="right: 42px;">✔</span>
                                <span id="tgl-invalid" class="nik-icon text-danger" style="right: 42px;">✖</span>
                            </div>
                            <div id="tgl_lahir-error" class="mt-1 text-xs text-danger"></div>
                        </div>

                        <div>
                            <div class="overflow-hidden rounded-2xl border border-stroke bg-whiten p-2" id="captcha-container">
                                {!! captcha_img() !!}
                            </div>
                        </div>
                        <div>
                            <input type="text" name="captcha" id="captcha" autocomplete="one-time-code" data-lpignore="true" data-1p-ignore
                                class="w-full rounded-2xl border border-stroke bg-whiten px-4 py-3 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                                placeholder="Jawaban captcha">
                            <div id="captcha-error" class="mt-1 text-xs text-danger"></div>
                        </div>

                        <button type="button" onclick="validasi()"
                            class="w-full rounded-full bg-primaryRed py-3.5 text-sm font-bold text-white transition hover:bg-red-800">
                            Lanjut
                        </button>
                        <span id="loader" style="display: none;" class="flex items-center justify-center gap-2 text-sm text-body">
                            <span class="spinner-border spinner-border-sm text-primaryRed"></span>
                            Loading...
                        </span>

                        <p class="text-center text-sm text-body">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Login Disini</a>
                        </p>
                    </div>
                </div>

                {{-- STEP 2 -- Registrasi: mr-auto + max-w-xl, digeser ke KIRI di dalam kotaknya --}}
                <div id="step2" class="{{ $errors->any() ? '' : 'hidden' }} mr-auto max-w-lg">
                    <h1 class="text-center text-2xl font-extrabold uppercase text-black-2 sm:text-3xl">Registrasi</h1>

                    <div class="mt-8 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">

                        <div class="space-y-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Email</label>
                                <input name="email" type="text" value="{{ old('email', '') }}"
                                    class="w-full rounded-xl border border-stroke bg-whiten px-4 py-2.5 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                                    placeholder="Email atau Username anda">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Nama</label>
                                <input class="w-full rounded-xl border border-stroke px-4 py-2.5 text-sm outline-none placeholder:text-body readonly-style"
                                    name="name_masking" type="text" id="name_masking"
                                    value="{{ old('name', '') }}" placeholder="Nama Anda...">
                                <input type="hidden" name="name" id="name">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Nomor Telepon</label>
                                <input name="phone" type="text" value="{{ old('phone', '') }}"
                                    class="w-full rounded-xl border border-stroke bg-whiten px-4 py-2.5 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                                    placeholder="Nomor Telepon Anda...">
                            </div>

                            <div class="hidden">
                                <input name="date_of_birth" id="date_of_birth" type="date" value="{{ old('date_of_birth', '') }}">
                                <select name="jenis_kelamin" id="jenisKelamin">
                                    <option value="" disabled>Pilih Jenis Kelamin</option>
                                    <option value="laki-laki" {{ 'laki-laki' === old('jenis_kelamin') ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="perempuan" {{ 'perempuan' === old('jenis_kelamin') ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Alamat</label>
                                <textarea class="w-full rounded-xl border border-stroke px-4 py-2.5 text-sm outline-none placeholder:text-body readonly-style"
                                    name="address_masking" id="address_masking" rows="4"
                                    placeholder="Alamat Anda..."></textarea>
                                <input type="hidden" name="address" id="address">
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Provinsi</label>
                                <select name="provinsi" id="provinsi"
                                    class="w-full rounded-xl border border-stroke px-4 py-2.5 text-sm outline-none readonly-style-select">
                                    <option value="" disabled selected>Pilih Provinsi</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Kota/Kabupaten</label>
                                <select name="kota_kabupaten" id="kota_kabupaten"
                                    class="w-full rounded-xl border border-stroke px-4 py-2.5 text-sm outline-none readonly-style-select">
                                    <option value="" disabled selected>Pilih Kota / Kabupaten</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Kecamatan</label>
                                <select name="kecamatan" id="kecamatan"
                                    class="w-full rounded-xl border border-stroke px-4 py-2.5 text-sm outline-none readonly-style-select">
                                    <option value="" disabled selected>Pilih Kecamatan</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Kelurahan</label>
                                <select name="kelurahan" id="kelurahan"
                                    class="w-full rounded-xl border border-stroke px-4 py-2.5 text-sm outline-none readonly-style-select">
                                    <option value="" disabled selected>Pilih Kelurahan</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Password</label>
                                <div class="flex items-center gap-2 rounded-xl border border-stroke bg-whiten px-4 py-2.5">
                                    <input name="password" type="password" id="password"
                                        class="w-full border-0 bg-transparent text-sm text-black-2 outline-none placeholder:text-body"
                                        placeholder="Password Anda...">
                                    <button type="button" onclick="togglePassword()" class="shrink-0 text-body hover:text-black-2">
                                        <i class="fa-solid fa-eye-slash" id="eye-icon-password"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-black-2">Konfirmasi Password</label>
                                <div class="flex items-center gap-2 rounded-xl border border-stroke bg-whiten px-4 py-2.5">
                                    <input name="password_confirmation" type="password" id="konfirmasi_password"
                                        class="w-full border-0 bg-transparent text-sm text-black-2 outline-none placeholder:text-body"
                                        placeholder="Konfirmasi Password Anda...">
                                    <button type="button" onclick="toggleKonfirmasiPassword()" class="shrink-0 text-body hover:text-black-2">
                                        <i class="fa-solid fa-eye-slash" id="eye-icon-konfirmasi-password"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-primaryRed">
                        Password harus terdiri dari minimal 12 karakter dengan kombinasi huruf besar, huruf kecil,
                        angka, dan simbol khusus (misalnya: !@#$%^&amp;*()_+-=[]{}|;:,.&lt;&gt;?).
                    </div>

                    <p class="mt-4 text-center text-xs text-body">
                        Dengan Klik Tombol "REGISTER", Anda Setuju Dengan Kebijakan Privasi Tentang Penggunaan WargaKu
                    </p>

                    <button type="submit"
                        class="mt-4 w-full rounded-full bg-primaryRed py-3.5 text-sm font-bold text-white transition hover:bg-red-800">
                        Register
                    </button>

                    <p class="mt-4 text-center text-sm text-body">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Login Disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script>
        function refreshCaptcha() {
            fetch('/captcha-refresh')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('captcha-container').innerHTML = data.captcha;
                });
        }

        setInterval(refreshCaptcha, 30000);

        document.addEventListener('DOMContentLoaded', function() {
            refreshCaptcha();
        });

        function goToStep2() {
            document.getElementById('step1').classList.add('hidden');
            document.getElementById('step2').classList.remove('hidden');
        }

        function goToStep1() {
            document.getElementById('step2').classList.add('hidden');
            document.getElementById('step1').classList.remove('hidden');
        }

        $(document).ready(function() {
            dataProvinsi();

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
                                    `<option value="" disabled selected>Pilih Kota / Kabupaten</option>`
                                );
                                $.each(res.data, function(key, value) {
                                    $("#kota_kabupaten").append(
                                        `<option value="${value['nm_kota_kabupaten']}" data-provinsiId="${value['m_provinsi_id']}" data-kotakabupatenId="${value['m_kota_kabupaten_id']}">${value['nm_kota_kabupaten']}</option>`
                                    );
                                });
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
                                    $("#kecamatan").append(
                                        `<option value="${value['nm_kecamatan']}" data-kecamatanId="${value['m_kecamatan_id']}" data-kotaKabupatenId="${value['m_kota_kabupaten_id']}" data-provinsiId="${value['m_provinsi_id']}">${value['nm_kecamatan']}</option>`
                                    );
                                });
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
                let url =
                    "{{ route('source.kelurahan', [':provinsiId', ':kotaKabupatenId', ':kecamatanId']) }}";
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
                                    $("#kelurahan").append(
                                        `<option value="${value['nm_kelurahan']}">${value['nm_kelurahan']}</option>`
                                    );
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

        $('#nik').on('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        function maskString(str, visibleChars = 15) {
            if (!str) return '';
            const maskedLength = Math.max(0, str.length - visibleChars);
            return str.substring(0, visibleChars) + '*'.repeat(maskedLength);
        }

        function maskWords(str, visibleWords = 1) {
            if (!str) return '';
            const words = str.trim().split(/\s+/);
            if (words.length <= visibleWords) {
                return str;
            }
            const firstWords = words.slice(0, visibleWords);
            const maskedWords = words.slice(visibleWords).map(word => '*'.repeat(word.length));
            return [...firstWords, ...maskedWords].join(' ');
        }

        function validasi()
        {
            let nik = $('#nik').val();
            $.ajax({
                    url: "{{ route('encryptNIK') }}",
                    method: 'POST',
                    data: {
                        nik: nik,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        cekNIK(res.encrypted);
                    }
                });
        }

        function cekNIK(nik) {
            showLoader();

            $.ajax({
                type: "GET",
                url: "{{ url('cek-nik-enc') }}",
                data: {
                    nik: nik,
                    tgl_lahir : $('#tgl_lahir').val(),
                    captcha : $('#captcha').val()
                },
                success: function(res) {
                    hideLoader();
                    $("#captcha-error").text("");
                    $("#tgl_lahir-error").text("");
                    $("#nik-error").text("");

                    $("#cap-invalid").removeClass("show");
                    $("#cap-valid").addClass("show");
                
                    $("#tgl-invalid").removeClass("show");
                    $("#tgl-valid").addClass("show");

                    $("#icon-invalid").removeClass("show");
                    $("#icon-valid").addClass("show");
                    if (res.status === true) {

                        let data = res.result;
                        Swal.fire({
                            icon: 'success',
                            title: 'NIK Ditemukan',
                            text: data.message,
                            confirmButtonText: 'OK'
                        });

                        $('#jenisKelamin').val(data['jenis_kelamin'].toLowerCase());
                        $('#name_masking').val(maskWords(data['nama_lengkap'], 1));
                        $('#address_masking').val(maskWords(data['alamat'], 2));

                        $('#name').val(data['nama_lengkap']);
                        $('#address').val(data['alamat']);
                        $('#date_of_birth').val(data['tgl_lahir']);

                        setAddressDropdowns(
                            data['id_provinsi'],
                            data['id_kabupaten'],
                            data['id_kecamatan'],
                            data['id_kelurahan']
                        );

                        goToStep2();
                    } else {
                        $("#captcha").val("");
                        $("#tgl_lahir").val("");
                        $("#nik").val("");
                        $("#cap-valid").removeClass("show");
                        $("#tgl-valid").removeClass("show");
                        $("#icon-valid").removeClass("show");
                        hideLoader();
                        resetForm();

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal memuat data',
                            text: res.message || 'NIK yang Anda masukkan tidak terdaftar.',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    hideLoader();

                    let errors = xhr.responseJSON.errors;

                    $("#captcha-error").text("");
                    $("#tgl_lahir-error").text("");
                    $("#nik-error").text("");

                    if (errors.captcha) {
                        $("#cap-valid").removeClass("show");
                        $("#captcha-error").text(errors.captcha[0]);
                        $("#cap-invalid").addClass("show");
                    }

                    if (errors.tgl_lahir) {
                        $("#tgl-valid").removeClass("show");
                        $("#tgl_lahir-error").text(errors.tgl_lahir[0]);
                        $("#tgl-invalid").addClass("show");
                    }

                    if (errors.nik) {
                        $("#icon-valid").removeClass("show");
                        $("#nik-error").text(errors.nik[0]);
                        $("#icon-invalid").addClass("show");
                    }
                }
            });
        }

        function resetForm() {
            $('#name_masking, #address_masking, #date_of_birth').val('');
            $('#jenisKelamin').val('');
            $('#provinsi, #kota_kabupaten, #kecamatan, #kelurahan').val('');
            $('#provinsi').trigger('change');

            $('#kota_kabupaten').empty().append('<option value="" disabled selected>Pilih Kota/Kabupaten</option>');
            $('#kecamatan').empty().append('<option value="" disabled selected>Pilih Kecamatan</option>');
            $('#kelurahan').empty().append('<option value="" disabled selected>Pilih Kelurahan</option>');

            $('#nik').removeAttr('readonly');
        }

        function setAddressDropdowns(provinsiId, kabupatenId, kecamatanId, kelurahanId) {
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
                            loadAndSelectKabupaten(provinsiId, kabupatenId, function() {
                                loadAndSelectKecamatan(provinsiId, kabupatenId, kecamatanId,
                                    function() {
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

        const dataProvinsi = () => {
            $.ajax({
                type: "GET",
                url: "{{ route('source.provinsi') }}",
                success: function(res) {
                    if (res.status == 200) {
                        $("#provinsi").empty();
                        $("#provinsi").append(
                            `<option value="" disabled selected>Pilih Provinsi</option>`
                        );
                        $.each(res.data, function(key, value) {
                            $("#provinsi").append(
                                `<option value="${value['nm_provinsi']}" data-provinsiId="${value['m_provinsi_id']}">${value['nm_provinsi']}</option>`
                            );
                        });
                    } else {
                        $("#provinsi").empty();
                    }
                }
            });
        }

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

        function cekNikCheck() {
            let nik = document.getElementById("nik").value;
            let validIcon = document.getElementById("icon-valid");
            let invalidIcon = document.getElementById("icon-invalid");

            validIcon.classList.remove("show");
            invalidIcon.classList.remove("show");

            if (nik.length === 0) return;

            if (/^\d{16}$/.test(nik)) {
                validIcon.classList.add("show");
            } else {
                invalidIcon.classList.add("show");
            }
        }

        function getTanggalDariNik(nik) {
            if (!/^\d{16}$/.test(nik)) return null;

            let tglNik = nik.substring(6, 12);

            let hari = parseInt(tglNik.substring(0, 2));
            let bulan = tglNik.substring(2, 4);
            let tahun = tglNik.substring(4, 6);

            if (hari > 40) {
                hari -= 40;
            }

            let tahunFull = (tahun < 30) ? "20" + tahun : "19" + tahun;

            return `${tahunFull}-${bulan}-${String(hari).padStart(2,'0')}`;
        }

        function cekTanggal() {
            let nik = document.getElementById("nik").value;
            let tglInput = document.getElementById("tgl_lahir").value;

            let validIcon = document.getElementById("tgl-valid");
            let invalidIcon = document.getElementById("tgl-invalid");

            validIcon.classList.remove("show");
            invalidIcon.classList.remove("show");

            if (!nik || !tglInput) return;

            let tglNik = getTanggalDariNik(nik);

            if (!tglNik) {
                invalidIcon.classList.add("show");
                return;
            }

            validIcon.classList.add("show");
        }

        function openDatePicker() {
            const input = document.getElementById('tgl_lahir');
            if (input.showPicker) {
                input.showPicker();
            } else {
                input.focus();
            }
        }

        function showLoader() {
            $('#loader').show();
        }

        function hideLoader() {
            $('#loader').hide();
        }
    </script>
@endpush