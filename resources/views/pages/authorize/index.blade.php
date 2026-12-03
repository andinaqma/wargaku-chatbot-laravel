@extends('layouts.auth', ['title' => 'Authorize'])

@section('content')

<div class="bg-coverlogin">
    <div class="main-container-login">
        <img class="img-sby-login" src="{{ url('images/illustration/sby.png') }}" alt="sby" />
        <div class="login-container">
            <h3 class="login-title">PERMINTAAN OTORISASI</h3>
            <h2 style="text-align: center">Nama Aplikasi</h2>
            <div style="text-align: center">meminta izin untuk mengakses akun Anda.</div>
            <div style="display: flex; align-items:center; justify-content:center; margin-top: 20px">
                <button class="authorise-button-yes" style="margin-right: 25px">Ya</button>
                <button class="authorise-button-no">Tidak</button>
            </div>
        </div>
    </div>
</div>