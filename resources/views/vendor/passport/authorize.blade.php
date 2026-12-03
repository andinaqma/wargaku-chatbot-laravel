@extends('layouts.auth', ['title' => 'Authorize'])

@section('content')

<div class="bg-coverlogin">
    <div class="main-container-login">
        <img class="img-sby-login" src="{{ url('images/illustration/logo-wargaku.png') }}" alt="sby" />
        <div class="login-container">
            <h3 class="login-title">PERMINTAAN OTORISASI</h3>
            <h2 style="text-align: center">{{ $client->name }}</h2>
            <div style="text-align: center">Meminta izin untuk mengakses akun Anda.</div>
            <div style="display: flex; align-items:center; justify-content:center; margin-top: 32px; gap: 16px;">
                <!-- Authorize Button -->
                <form method="post" action="{{ route('passport.authorizations.approve') }}">
                    @csrf

                    <input type="hidden" name="state" value="{{ $request->state }}">
                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <button type="submit" class="authorise-button-yes" style="margin-right: 24px">Iya</button>
                </form>

                <!-- Cancel Button -->
                <form method="post" action="{{ route('passport.authorizations.deny') }}">
                    @csrf
                    @method('DELETE')

                    <input type="hidden" name="state" value="{{ $request->state }}">
                    <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                    <input type="hidden" name="auth_token" value="{{ $authToken }}">
                    <button class="authorise-button-no">Tidak</button>
                </form>
            </div>
        </div>
    </div>
</div>