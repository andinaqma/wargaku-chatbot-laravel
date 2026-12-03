@extends('layouts.auth', ['title' => 'Verifikasi Email'])

<style>
    /* Contoh: Style khusus untuk layar kecil (mobile) */
    @media (max-width: 576px) {
        .img-sm {
            width: 200px ;
            height: auto;
        }
        }

    /* Contoh: Style untuk tablet ke atas */
    @media (min-width: 768px) {
        .img-md {
            height: 250px;
            width: auto;
        }
    }

    .text-justify {
        text-align: justify;
    }
</style>

@section('content')

<div class="bg-coverlogin">
    <div class="main-container-login">
        <img class="img-sm img-md" src="{{ url('images/illustration/logo-wargaku.png') }}" alt="sby" />
        <div class="registration-container">
            <h1 class="login-title mb-4 mt-3">Verifikasi Email</h1>
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                @if (count($errors) > 1)
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                @else
                {{ $errors->first() }}
                @endif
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

            <p class="label-login text-center">Masukkan email untuk mengirim kode verifikasi</p>

            <form method="POST" action="{{ route('verification.send-input') }}" class="mb-0">
                @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="input-container-register mb-0 mt-0">
                                <input class="input-field-register mb-0" name="email" type="text" value=""
                                    placeholder="Email atau Username Anda..." required>
                                <small id="emailError" class="text-danger d-none">Alamat email harus diisi.</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <button id="resendButton" class="login-button w-100 h-100"><i class="fa-solid fa-paper-plane me-1"></i> Kirim</button>
                        </div>
                    </div>
            </form>
            <div class="d-flex justify-content-center align-items-center">
                <a class="registration-link w-50 mb-3" style="padding-top: 15px; text-decoration: none; color: rgb(0, 69, 218);" href="{{ route('logout') }}"><i class="fa-solid fa-house me-1"></i>Halaman Utama</a>
                <a class="registration-link w-50 mb-3" style="padding-top: 15px; text-decoration: none; color: rgb(4, 115, 13);" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i>Halaman Login</a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.getElementById('emailInput');
        const errorText = document.getElementById('emailError');

        if (emailInput.value.trim() === '') {
            e.preventDefault(); // menghentikan submit
            errorText.classList.remove('d-none');
        } else {
            errorText.classList.add('d-none');
        }

        const resendButton = document.getElementById('resendButton');
        let countdownTime = localStorage.getItem('countdownTime');

        // Fungsi untuk memulai countdown
        function disableButtonWithTimer(seconds) {
            resendButton.disabled = true; // Nonaktifkan tombol
            let interval = setInterval(function() {
                if (seconds <= 0) {
                    clearInterval(interval);
                    resendButton.disabled = false; // Aktifkan tombol setelah countdown selesai
                    resendButton.innerHTML = '<i class="fa-solid fa-paper-plane me-1"></i> Kirim Ulang';
                    localStorage.removeItem('countdownTime'); // Hapus countdown dari localStorage
                } else {
                    resendButton.innerHTML = '<i class="far fa-clock me-1"></i> Tunggu ' + seconds + ' detik';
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
                resendButton.disabled = false; // Aktifkan tombol jika countdown selesai
            }
        } else {
            resendButton.disabled = false; // Aktifkan tombol jika tidak ada countdown
        }

        // Event listener saat tombol diklik
        resendButton.addEventListener('click', function(event) {
            event.preventDefault();
            resendButton.disabled = true; // Nonaktifkan tombol setelah diklik

            // Set countdown selama 1 menit (300 detik)
            let countdown = 60;
            localStorage.setItem('countdownTime', new Date(new Date().getTime() + countdown * 1000));
            disableButtonWithTimer(countdown);

            // Submit form setelah men-disable tombol
            setTimeout(function() {
                resendButton.closest('form').submit();
            }, 100);
        });
    });
</script>
@endpush
