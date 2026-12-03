@extends('layouts.auth', ['title' => 'Login-Page'])

@section('content')
<div class="bg-coverlogin">
    <div class="main-container-login">
        <img class="img-sby-login" src="{{ url('images/illustration/logo-wargaku.png') }}" alt="sby" />
        <div class="login-container">
            <h1 class="login-title">LOGIN</h1>
            <form action={{ route('login') }} method="POST">
                @csrf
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
                <input type="hidden" name="admin" value="{{$admin}}">
                <p class="label-login">Email</p>
                <input class="input-field" name="email" type="text" value="{{ old('email', '') }}"
                    placeholder="Masukkan email anda...">
                <p class="label-login">Password</p>
                <input class="input-field" name="password" type="password" placeholder="Masukkan password anda...">

                <p class="label-login">Captcha</p>
                <div id="captcha-container">
                    {!! captcha_img() !!}
                </div>
                <input class="input-field mt-3" name="captcha" type="text" placeholder="Masukkan Captcha" style="margin-top: 16px;" value="">

                <a class="forgot-password-link" href="{{ route('password.request') }}">Lupa Password?</a>
                <button class="login-button">Masuk</button>
                <a class="dont-have">Belum punya akun?</a>
                <a class="registration-link" href={{route('register')}}>Register Disini</a>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ? fungsi untuk merefresh captcha
    function refreshCaptcha() {
        fetch('/captcha-refresh')
            .then(response => response.json())
            .then(data => {
                document.getElementById('captcha-container').innerHTML = data.captcha;
            });
    }

    // ? refresh captcha setiap 60 detik (60000 ms)
    setInterval(refreshCaptcha, 60000);

    // ? muat captcha saat pertama kali halaman dibuka
    document.addEventListener('DOMContentLoaded', function() {
        refreshCaptcha();
        console.log('Captcha refreshed');
        console.log(refreshCaptcha());
    });
</script>
@endpush
