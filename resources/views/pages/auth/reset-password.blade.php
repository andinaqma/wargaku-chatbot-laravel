@extends('layouts.auth', ['title' => 'Reset Password'])

@section('content')

<div class="bg-coverlogin">
    <div class="main-container-login">
        <img class="img-sby-login" src="{{ url('images/illustration/logo-wargaku.png') }}" alt="sby" />
        <div class="login-container">
            <h1 class="login-title">Reset Password</h1>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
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

                <div class="reg-container">
                    <div class="reg-center" style="padding-left: 17px; padding-right: 17px">
                        <div class="input-container-register">
                            <p>Email </p>
                            <input class="input-field-register" name="email" value="{{ $email ?? old('email') }}"
                                type="text" placeholder="Email Anda..." required readonly>
                        </div>
                    </div>
                </div>

                <div class="reg-container">
                    <div class="reg-center" style="padding-left: 17px; padding-right: 17px">
                        <div class="input-container-register">
                            <p>Password</p>
                            <input class="input-field-register mb-0" name="password" id="password" value=""
                                type="password" placeholder="Password Anda..." required>
                            <i class="fa-solid fa-eye toggle-password" toggle="#password" style="position: relative; left: 245px; bottom: 32px; cursor: pointer;"></i>
                            <small class="text-danger" style="font-size: 8px; margin-top: -15px">Gunakan 12 karakter atau lebih dengan kombinasi huruf besar, huruf kecil, angka & simbol khusus (misal: !@#$%^&*()_+-=[]{}|;':",.<>?)</small>
                        </div>
                    </div>
                </div>

                <div class="reg-container" style="margin-top: 13px !important">
                    <div class="reg-center" style="padding-left: 17px; padding-right: 17px">
                        <div class="input-container-register">
                            <p>Konfirmasi Password</p>
                            <input class="input-field-register" name="password_confirmation" id="password_confirmation" value=""
                                type="password" placeholder="Konfirmasi Password Anda..." required>
                            <i class="fa-solid fa-eye toggle-password" toggle="#password_confirmation" style="position: relative; left: 245px; bottom: 45px; cursor: pointer;"></i>
                        </div>
                    </div>
                </div>

                <button class="login-button" style="margin-top: 15px">Simpan</button>
                <a class="registration-link" style="padding-top: 15px" href="{{route('login')}}">Kembali ke Login</a>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        document.querySelectorAll('.toggle-password').forEach(item => {
            item.addEventListener('click', function () {
                const input = document.querySelector(this.getAttribute('toggle'));
                if (input.type === "password") {
                    input.type = "text";
                    this.classList.remove("fa-eye");
                    this.classList.add("fa-eye-slash");
                } else {
                    input.type = "password";
                    this.classList.remove("fa-eye-slash");
                    this.classList.add("fa-eye");
                }
            });
        });
    </script>
@endpush

