@extends('layouts.auth', ['title' => 'Login-Page'])

@section('content')
<style>
    /* Pastiin teks yang diketik di input selalu hitam, jaga-jaga ada CSS lama
       (dari css/app.css lama / Bootstrap) yang bentrok nimpa warna teksnya. */
    #login-form-wrapper input[type="text"],
    #login-form-wrapper input[type="password"],
    #login-form-wrapper input:-webkit-autofill {
        color: #010101 !important;
        -webkit-text-fill-color: #010101 !important;
    }

    /* Placeholder-nya (teks contoh/perintah di dalam input) tetep abu-abu,
       dipisah dari aturan di atas biar nggak ikut kehitaman */
    #login-form-wrapper input::placeholder {
        color: #64748B !important;
        -webkit-text-fill-color: #64748B !important;
        opacity: 1;
    }

    .custom-modal-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        background: rgba(0, 0, 0, 0.6);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .custom-modal {
        background: #fff;
        border-radius: 20px;
        width: 90%;
        max-width: 400px;
        padding: 24px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .custom-modal .modal-icon {
        font-size: 32px;
        color: #d33;
        margin-bottom: 12px;
    }

    .custom-modal h5 {
        font-weight: 600;
        margin-bottom: 8px;
    }

    .custom-modal p {
        font-size: 14px;
        color: #555;
        margin-bottom: 24px;
    }

    .custom-modal .modal-buttons {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .custom-modal .btn-custom {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        border: none;
        font-size: 14px;
    }

    .btn-later {
        background: #eee;
        color: #333;
    }

    .btn-verify {
        background: #d33;
        color: white;
    }

    /* Bentuk panel merah: sudut kiri membulat, DAN 2 titik ketemu garis
       diagonal (atas & bawah) juga dibulatin dikit -- pakai SVG clipPath
       (objectBoundingBox) biar proporsional di ukuran layar berapapun,
       dan mendukung kurva (bukan cuma garis lurus kayak clip-path polygon). */
    .login-panel-shape {
        clip-path: url(#loginPanelClip);
    }
</style>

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

    {{-- ===== Form login ===== --}}
    <div class="flex min-w-0 items-start justify-center overflow-y-auto p-6 lg:px-16 lg:py-16" id="login-form-wrapper">
        <div class="my-auto w-full max-w-2xl min-w-0 py-2">
        <div class="mx-auto max-w-md">
            <h1 class="text-center text-3xl font-extrabold text-black-2 sm:text-4xl">Masuk</h1>

            <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-5">
                @csrf

                @if($errors->any())
                    <div class="relative min-w-0 break-words rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-primaryRed" role="alert">
                        @if (count($errors) > 1)
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @else
                            {!! $errors->first() !!}
                        @endif
                    </div>
                @elseif(session()->has('success'))
                    <div class="relative rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <input type="hidden" name="admin" value="{{ $admin }}">

                {{-- Username --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-black-2">Username</label>
                    <div class="flex items-center gap-3 rounded-2xl border border-stroke bg-whiten px-4 py-3">
                        <i class="fa-solid fa-user text-body"></i>
                        <input name="username" type="text" value=""
                            class="w-full border-0 bg-transparent text-sm text-black-2 outline-none placeholder:text-body"
                            placeholder="Masukkan Email atau NIK anda...">
                    </div>
                </div>

                {{-- Kata Sandi --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-black-2">Kata Sandi</label>
                    <div class="flex items-center gap-3 rounded-2xl border border-stroke bg-whiten px-4 py-3">
                        <i class="fa-solid fa-key text-body"></i>
                        <input id="password" name="password" type="password"
                            class="w-full border-0 bg-transparent text-sm text-black-2 outline-none placeholder:text-body"
                            placeholder="Masukkan kata sandi anda...">
                        <button type="button" onclick="togglePassword()" class="shrink-0 text-body hover:text-black-2">
                            <i class="fa-solid fa-eye-slash" id="eye-icon"></i>
                        </button>
                    </div>
                    <div class="mt-2 text-right">
                        <a href="{{ route('password.request') }}" class="text-sm text-body hover:text-primaryRed">Lupa Kata Sandi?</a>
                    </div>
                </div>

                {{-- Captcha --}}
                <div>
                    <div class="overflow-hidden rounded-2xl border border-stroke bg-whiten p-2" id="captcha-container">
                        {!! captcha_img() !!}
                    </div>
                    <input name="captcha" type="text" value="{{ old('captcha', '') }}"
                        class="mt-3 w-full rounded-2xl border border-stroke bg-whiten px-4 py-3 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                        placeholder="Masukkan Hasil Penjumlahan Captcha">
                </div>

                <button type="submit"
                    class="w-full rounded-full bg-primaryRed py-3.5 text-sm font-bold text-white transition hover:bg-red-800">
                    Masuk
                </button>

                <p class="text-center text-sm text-body">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar Di sini</a>
                </p>
            </form>
        </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="unverifiedModal" tabindex="-1" aria-labelledby="unverifiedModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="margin-top: 35vh;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="unverifiedModalLabel">Email Belum Diverifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{ session('unverified_email') }}
            </div>
            <div class="modal-footer">
                <form method="GET" action="{{ route('verification.verify-input') }}">
                    @csrf
                    <button id="resendButton" class="btn btn-danger">Kirim Ulang Verifikasi</button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
    <style>
        #captcha-container img {
            width: 100% !important;
        }
    </style>
@endpush

@push('scripts')

@if(session('unverified_email'))
<script>
    var myModal = new bootstrap.Modal(document.getElementById('unverifiedModal'));
    document.addEventListener("DOMContentLoaded", function () {
        myModal.show();
    });
</script>
@endif

<script>
    // ? fungsi untuk merefresh captcha
    function refreshCaptcha() {
        fetch('/captcha-refresh')
            .then(response => response.json())
            .then(data => {
                document.getElementById('captcha-container').innerHTML = data.captcha;
            });
    }

    // ? refresh captcha setiap 60 detik (60000 ms) diubah menjadi 15 detik 6/8/2025 diubah menjadi 30 detik 10/9/2025
    setInterval(refreshCaptcha, 30000);

    // ? muat captcha saat pertama kali halaman dibuka
    document.addEventListener('DOMContentLoaded', function() {
        refreshCaptcha();
    });

    // Fungsi untuk toggle password menjadi text
    function togglePassword() {
        var passwordField = document.getElementById("password");
        var eyeIcon = document.getElementById("eye-icon");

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
</script>
@endpush