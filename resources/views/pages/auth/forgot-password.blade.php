@extends('layouts.auth', ['title' => 'Forgot-Password-Page'])
@push('styles')
    <style>
        #forgot-form-wrapper input[type="text"],
        #forgot-form-wrapper input:-webkit-autofill {
            color: #010101 !important;
            -webkit-text-fill-color: #010101 !important;
        }

        #forgot-form-wrapper input::placeholder {
            color: #64748B !important;
            -webkit-text-fill-color: #64748B !important;
            opacity: 1;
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

    {{-- ===== Panel ilustrasi (sama kayak Login & Register) ===== --}}
    <div class="login-panel-shape hidden bg-[#B60101] my-4 ml-4 lg:my-6 lg:ml-6 lg:mr-0 lg:flex">
        <div class="relative z-10 flex h-full w-full items-center justify-center pl-4 pr-24 py-10 xl:pl-6 xl:pr-32 xl:py-16">
            <img src="{{ asset('images/illustration/logo-wargaku.png') }}" alt="WargaKu Surabaya"
                class="max-h-full max-w-full object-contain"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        </div>
    </div>

    {{-- ===== Form ===== --}}
    <div class="flex min-w-0 items-start justify-center overflow-y-auto p-6 lg:px-16 lg:py-16" id="forgot-form-wrapper">
        <div class="my-auto w-full max-w-2xl min-w-0 py-2">
        <div class="mx-auto max-w-md">
            <h1 class="text-center text-3xl font-extrabold text-black-2 sm:text-4xl">Lupa Password</h1>
            <p class="mt-3 text-center text-sm text-body">
                Masukkan email yang terdaftar, akan dikirimkan link untuk reset password Anda. Jika tidak menerima email, periksa folder spam atau coba lagi.
            </p>

            <form action="{{ route('password.email') }}" method="POST" class="mt-8 space-y-5">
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
                            {{ $errors->first() }}
                        @endif
                    </div>
                @elseif(session()->has('success'))
                    <div class="relative min-w-0 break-words rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <input type="hidden" name="admin" value="">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-black-2">Email Anda</label>
                    <div class="flex items-center gap-3 rounded-2xl border border-stroke bg-whiten px-4 py-3">
                        <i class="fa-solid fa-envelope text-body"></i>
                        <input name="email" type="text" autocomplete="email"
                            class="w-full border-0 bg-transparent text-sm text-black-2 outline-none placeholder:text-body"
                            placeholder="Masukkan email anda...">
                    </div>
                </div>

                <button type="submit"
                    class="w-full rounded-full bg-primaryRed py-3.5 text-sm font-bold text-white transition hover:bg-red-800 disabled:cursor-not-allowed disabled:opacity-60">
                    Kirim Email
                </button>

                <p class="text-center text-sm text-body">
                    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Kembali ke Login</a>
                </p>
            </form>
        </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sendButton = document.querySelector('button[type="submit"]');
        let countdownTime = localStorage.getItem('countdownTime');

        // Fungsi untuk memulai countdown
        function disableButtonWithTimer(seconds) {
            sendButton.disabled = true; // Nonaktifkan tombol
            let interval = setInterval(function() {
                if (seconds <= 0) {
                    clearInterval(interval);
                    sendButton.disabled = false; // Aktifkan tombol setelah countdown selesai
                    sendButton.textContent = 'Kirim Email';
                    localStorage.removeItem('countdownTime'); // Hapus countdown dari localStorage
                } else {
                    sendButton.textContent = 'Tunggu ' + seconds + ' detik';
                    seconds--;
                }
            }, 1000);
        }

        // Cek jika ada countdown yang tersimpan di localStorage
        if (countdownTime) {
            let remainingTime = Math.floor((new Date(countdownTime) - new Date()) / 1000);
            if (remainingTime > 0) {
                disableButtonWithTimer(remainingTime); // Lanjutkan countdown jika ada
            } else {
                sendButton.disabled = false; // Aktifkan tombol jika countdown selesai
            }
        } else {
            sendButton.disabled = false; // Aktifkan tombol jika tidak ada countdown
        }

        // Event listener saat tombol diklik
        sendButton.addEventListener('click', function(event) {
            event.preventDefault();
            sendButton.disabled = true; // Nonaktifkan tombol setelah diklik

            // Set countdown selama 1 menit (60 detik)
            let countdown = 60;
            localStorage.setItem('countdownTime', new Date(new Date().getTime() + countdown * 1000));
            disableButtonWithTimer(countdown);

            // Submit form setelah men-disable tombol
            setTimeout(function() {
                sendButton.closest('form').submit();
            }, 100);
        });
    });
</script>
@endpush