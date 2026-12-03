@extends('layouts.auth', ['title' => 'Status Verifikasi Email'])

@section('content')

<div class="bg-coverlogin">
    <div class="main-container-login">
        <img class="img-sby-login" src="{{ url('images/illustration/logo-wargaku.png') }}" alt="sby" />
        <div class="login-container">
            <h1 class="login-title">Status Verifikasi Email</h1>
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

            {{-- <p class="label-login">Email {{ auth()->user()->email }} telah berhasil di verifikasi.</p> --}}
            <p class="label-login">Email {!! '<strong>'.$user->email.'</strong>' !!} telah berhasil di verifikasi.</p>

            <button id="resendButton" class="login-button" style="margin-top: 15px" onclick="redirectToDashboard()">
                Kembali ke Beranda
            </button>

            <a class="registration-link" style="padding-top: 15px" href="{{ route('logout') }}">Keluar</a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function redirectToDashboard() {
        window.location.href = "{{ route('landing.index') }}";
    }
</script>
@endpush