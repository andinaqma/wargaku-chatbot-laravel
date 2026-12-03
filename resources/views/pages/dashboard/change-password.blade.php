@extends('layouts.auth', ['title' => 'Change-Password-Page'])

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primaryRed to-red-900 px-4 py-6 lg:py-8">
    <div class="mx-auto max-w-4xl">

        {{-- Logo kecil di atas, senada sama halaman Profile & Lupa Password --}}
        <a href="{{ route('landing.index') }}" class="mb-4 flex items-center justify-center gap-2 no-underline">
            <img src="{{ asset('images/illustration/logo-wargaku.png') }}" alt="WargaKu" class="h-14 w-14 object-contain">
            <span class="text-2xl font-extrabold text-white">WargaKu</span>
        </a>

        <div class="mx-auto max-w-md rounded-3xl bg-white p-6 shadow-sm ring-1 ring-stroke sm:p-8 lg:p-10" id="change-pass-wrapper">
            <div class="mb-2 flex items-center gap-3">
                <a href="{{ route('landing.index') }}"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-black-2 no-underline transition hover:bg-whiten">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
                <h1 class="text-2xl font-extrabold text-black-2 sm:text-3xl">Ubah Password</h1>
            </div>

            {{-- ALERT ERROR / SUCCESS --}}
            <div id="formErrors" class="mt-4"></div>

            @if($errors->any())
                <div class="relative mt-4 min-w-0 break-words rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-primaryRed" role="alert">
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
                <div class="relative mt-4 min-w-0 break-words rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM --}}
            <form id="changePassForm" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-semibold text-black-2">Password Lama</label>
                    <div class="flex items-center gap-2 rounded-2xl border border-stroke bg-whiten px-4 py-3">
                        <input class="w-full border-0 bg-transparent text-sm text-black-2 outline-none placeholder:text-body"
                            id="old_password" name="old_password" type="password" placeholder="Password Lama Anda...">
                        <button type="button" class="toggle-password shrink-0 text-body hover:text-black-2" toggle="#old_password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-black-2">Password Baru</label>
                    <div class="flex items-center gap-2 rounded-2xl border border-stroke bg-whiten px-4 py-3">
                        <input class="w-full border-0 bg-transparent text-sm text-black-2 outline-none placeholder:text-body"
                            id="password" name="password" type="password" placeholder="Password Baru Anda...">
                        <button type="button" class="toggle-password shrink-0 text-body hover:text-black-2" toggle="#password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <p class="mt-1.5 text-xs text-primaryRed">
                        Gunakan 12 karakter atau lebih dengan kombinasi huruf besar, huruf kecil, angka &amp; simbol khusus (misal: !@#$%^&amp;*()_+-=[]{}|;':",.&lt;&gt;?)
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-black-2">Konfirmasi Password Baru</label>
                    <div class="flex items-center gap-2 rounded-2xl border border-stroke bg-whiten px-4 py-3">
                        <input class="w-full border-0 bg-transparent text-sm text-black-2 outline-none placeholder:text-body"
                            id="password_confirmation" name="password_confirmation" type="password" placeholder="Konfirmasi Password Baru Anda...">
                        <button type="button" class="toggle-password shrink-0 text-body hover:text-black-2" toggle="#password_confirmation">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full rounded-full bg-primaryRed py-3.5 text-sm font-bold text-white transition hover:bg-red-800">
                    Update
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <style>
        #change-pass-wrapper input[type="password"],
        #change-pass-wrapper input[type="text"] {
            color: #010101 !important;
        }
        #change-pass-wrapper input::placeholder {
            color: #64748B !important;
            opacity: 1;
        }
    </style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.toggle-password').forEach(item => {
        item.addEventListener('click', function () {
            const input = document.querySelector(this.getAttribute('toggle'));
            const icon = this.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        });
    });

    $('#changePassForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        let url = "{{ route('dashboard.account.change-password-user') }}";

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $('#formErrors').html('');
                Swal.fire({
                    title: 'Please wait...',
                    text: 'Updating your password...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function (response) {
                Swal.close();
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Password berhasil diubah. Anda akan logout dalam beberapa detik...',
                        timer: 2500,
                        showConfirmButton: false
                    });

                    setTimeout(() => {
                        window.location.href = "{{ route('logout') }}";
                    }, 2600); // kasih delay sedikit setelah Swal selesai
                } else {
                    $('#formErrors').html(`
                        <div class="relative min-w-0 break-words rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-primaryRed" role="alert">
                            ${response.message}
                        </div>
                    `);
                }
            },
            error: function (xhr) {
                Swal.close();
                $('#formErrors').html('');

                if (xhr.status === 422 && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;
                    let html = `
                        <div class="relative min-w-0 break-words rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-primaryRed" role="alert">
                            <ul class="list-disc space-y-1 pl-4">
                    `;

                    for (let field in errors) {
                        errors[field].forEach(msg => {
                            html += `<li>${msg}</li>`;
                        });
                    }

                    html += `
                            </ul>
                        </div>
                    `;

                    $('#formErrors').html(html);
                } else {
                    let message = xhr.responseJSON?.message || "Terjadi kesalahan. Coba lagi.";
                    let html = `
                        <div class="relative min-w-0 break-words rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-primaryRed" role="alert">
                            ${message}
                        </div>
                    `;
                    $('#formErrors').html(html);
                }
            }
        });
    });
</script>
@endpush