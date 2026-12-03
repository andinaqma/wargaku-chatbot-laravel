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

            <p class="label-login text-justify">Saat ini akun anda sudah terdaftar namun belum terverifikasi. Silakan verifikasi akun anda dengan <strong>menekan tombol dibawah ini</strong>. Verifikasi akun anda akan dikirimkan melalui email yang anda daftarkan, maka dari itu pastikan email anda aktif.</p>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button id="resendButton" class="login-button" style="margin-top: 15px">Kirim</button>
            </form>

            <a class="registration-link mb-3" style="padding-top: 15px" href="{{ route('logout') }}">Keluar</a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const resendButton = document.getElementById('resendButton');
        let countdownTime = localStorage.getItem('countdownTime');

        // Fungsi untuk memulai countdown
        function disableButtonWithTimer(seconds) {
            resendButton.disabled = true; // Nonaktifkan tombol
            let interval = setInterval(function() {
                if (seconds <= 0) {
                    clearInterval(interval);
                    resendButton.disabled = false; // Aktifkan tombol setelah countdown selesai
                    resendButton.textContent = 'Kirim Ulang';
                    localStorage.removeItem('countdownTime'); // Hapus countdown dari localStorage
                } else {
                    resendButton.textContent = 'Tunggu ' + seconds + ' detik';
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