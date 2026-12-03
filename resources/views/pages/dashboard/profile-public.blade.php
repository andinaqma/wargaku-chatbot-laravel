@extends('layouts.auth', ['title' => 'Profile-Page'])

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primaryRed to-red-900 px-4 py-6 lg:py-8">
    <div class="mx-auto max-w-4xl">

        {{-- Logo kecil di atas, biar tetep senada sama identitas situs --}}
        <a href="{{ route('landing.index') }}" class="mb-4 flex items-center justify-center gap-2 no-underline">
            <img src="{{ asset('images/illustration/logo-wargaku.png') }}" alt="WargaKu" class="h-14 w-14 object-contain">
            <span class="text-2xl font-extrabold text-white">WargaKu</span>
        </a>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-stroke sm:p-8 lg:p-10" id="profile-wrapper">
            <form id="profileForm">
                @php
                    $parts = explode(' ', trim($user->name));
                    $firstName = array_shift($parts);
                    $maskedName = $firstName;

                    if (!empty($parts)) {
                        $maskedName .= ' ' . str_repeat('*', strlen(implode(' ', $parts)));
                    }
                @endphp

                {{-- ===== Header ===== --}}
                <div class="flex flex-col items-center justify-between gap-6 border-b border-stroke pb-6 sm:flex-row">
                    <div class="flex items-center gap-4">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-primaryRed">
                            <i class="fa-solid fa-user text-3xl text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-extrabold text-black-2">{{ $maskedName }}</h1>
                            <p class="mt-0.5 text-sm text-body">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="flex w-full items-center gap-3 sm:w-auto">
                        <a href="{{ route('landing.index') }}"
                            class="flex flex-1 items-center justify-center gap-2 rounded-full border border-stroke px-5 py-2.5 text-sm font-semibold text-black-2 no-underline transition hover:bg-whiten sm:flex-none">
                            <i class="fa-solid fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit"
                            class="flex flex-1 items-center justify-center gap-2 rounded-full bg-primaryRed px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-800 sm:flex-none">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan
                        </button>
                    </div>
                </div>

                {{-- ===== Form ===== --}}
                <div class="mt-6 grid grid-cols-1 gap-x-8 gap-y-4 sm:grid-cols-2">

                    {{-- ===== Kolom kiri ===== --}}
                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-black-2">Email</label>
                            <div class="relative">
                                <input class="w-full rounded-xl border border-stroke bg-whiten px-4 py-2.5 pr-10 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                                    name="email" type="text" value="{{ $user->email }}" placeholder="Email atau Username Anda...">
                                <i class="fa-solid fa-pen-to-square absolute right-4 top-1/2 -translate-y-1/2 text-body"></i>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-black-2">NIK</label>
                            <div class="relative">
                                <input class="w-full rounded-xl border border-stroke bg-whiten px-4 py-2.5 pr-10 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                                    name="nik" type="text" autocomplete="off"
                                    value="{{ substr($user->nik, 0, 4) . str_repeat('*', strlen($user->nik) - 4) }}"
                                    placeholder="NIK Anda...">
                                <i class="fa-solid fa-pen-to-square absolute right-4 top-1/2 -translate-y-1/2 text-body"></i>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-black-2">Nama</label>
                            <div class="relative">
                                <input class="w-full rounded-xl border border-stroke bg-whiten px-4 py-2.5 pr-10 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                                    type="text" value="{{ $maskedName }}" name="name" placeholder="Nama Anda...">
                                <i class="fa-solid fa-pen-to-square absolute right-4 top-1/2 -translate-y-1/2 text-body"></i>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-black-2">Nomor Telepon</label>
                            <div class="relative">
                                <input class="w-full rounded-xl border border-stroke bg-whiten px-4 py-2.5 pr-10 text-sm text-black-2 outline-none placeholder:text-body focus:border-primaryRed"
                                    name="phone" type="text"
                                    value="{{ substr($user->phone, 0, 4) . str_repeat('*', strlen($user->phone) - 4) }}"
                                    placeholder="Nomor Telepon Anda...">
                                <i class="fa-solid fa-pen-to-square absolute right-4 top-1/2 -translate-y-1/2 text-body"></i>
                            </div>
                        </div>
                        {{-- <div class="input-container-register" style="display: none">
                            <p>Tanggal Lahir</p>
                            <input class="input-field-register" name="date_of_birth" type="date"
                                value="{{ $user->date_of_birth ?? ''}}" placeholder="Tanggal Lahir Anda...">
                        </div> --}}
                    </div>

                    {{-- ===== Kolom kanan ===== --}}
                    <div class="space-y-4">
                        {{-- <div class="input-container-register"  style="display: none">
                            <p>Jenis Kelamin</p>
                            <select class="select-field-register" name="sex" id="sex">
                                <option value="" disabled>Pilih Jenis Kelamin</option>
                                <option value="laki-laki" {{ $user->sex === 'laki-laki' ? 'selected' : '' }}>
                                    Laki-laki</option>
                                <option value="perempuan" {{ $user->sex === 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                        </div> --}}
                        <input type="hidden" id="user_provinsi" value="{{ $user->address->provinsi ?? '' }}">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-black-2">Provinsi</label>
                            <div class="relative">
                                <select class="w-full appearance-none rounded-xl border border-stroke bg-whiten px-4 py-2.5 pr-10 text-sm text-black-2 outline-none focus:border-primaryRed"
                                    name="provinsi" id="provinsi">
                                    <option value="" disabled selected>Pilih Provinsi</option>
                                </select>
                                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-body"></i>
                            </div>
                        </div>
                        <input type="hidden" id="user_kota_kabupaten" value="{{ $user->address->kota_kabupaten ?? '' }}">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-black-2">Kota/Kabupaten</label>
                            <div class="relative">
                                <select class="w-full appearance-none rounded-xl border border-stroke bg-whiten px-4 py-2.5 pr-10 text-sm text-black-2 outline-none focus:border-primaryRed"
                                    name="kota_kabupaten" id="kota_kabupaten">
                                    <option value="" disabled selected>Pilih Kota / Kabupaten</option>
                                </select>
                                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-body"></i>
                            </div>
                        </div>
                        <input type="hidden" id="user_kecamatan" value="{{ $user->address->kecamatan ?? '' }}">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-black-2">Kecamatan</label>
                            <div class="relative">
                                <select class="w-full appearance-none rounded-xl border border-stroke bg-whiten px-4 py-2.5 pr-10 text-sm text-black-2 outline-none focus:border-primaryRed"
                                    name="kecamatan" id="kecamatan">
                                    <option value="" disabled selected>Pilih Kecamatan</option>
                                </select>
                                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-body"></i>
                            </div>
                        </div>
                        <input type="hidden" id="user_kelurahan" value="{{ $user->address->kelurahan ?? '' }}">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-black-2">Kelurahan</label>
                            <div class="relative">
                                <select class="w-full appearance-none rounded-xl border border-stroke bg-whiten px-4 py-2.5 pr-10 text-sm text-black-2 outline-none focus:border-primaryRed"
                                    name="kelurahan" id="kelurahan">
                                    <option value="" disabled selected>Pilih Kelurahan</option>
                                </select>
                                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-body"></i>
                            </div>
                        </div>
                        {{-- <div class="input-container-register">
                            <p>Password</p>
                            <input class="input-field-register" name="password" type="password"
                                placeholder="Password Anda...">
                        </div>
                        <div class="input-container-register">
                            <p>Konfirmasi Password</p>
                            <input class="input-field-register" name="password_confirmation" type="password"
                                placeholder="Konfirmasi Password Anda...">
                        </div> --}}
                    </div>
                </div>
                {{-- <div class="reg-container" style="display: none">
                    <div class="reg-center" style="padding-left: 17px; padding-right: 17px">
                        <div class="input-container-register">
                            <p>Alamat</p>
                            <input class="input-field-register" name="address" value="{{ $user->address->address ?? '' }}"
                                type="text" placeholder="Alamat Anda...">
                        </div>
                    </div>
                </div> --}}
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <style>
        /* Pastiin teks yang diketik selalu hitam & placeholder tetep abu-abu,
           jaga-jaga ada CSS lama yang bentrok (sama kayak login/register). */
        #profile-wrapper input,
        #profile-wrapper select {
            color: #010101 !important;
        }
        #profile-wrapper input::placeholder {
            color: #64748B !important;
            opacity: 1;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // parse dataUser php to json
            const dataUser = @json($user);

            // Load data provinsi pada #provinsi dari url source/data-provinsi otomatis
            dataProvinsi();

            $('#provinsi').change(function() {
                let provinsiId = $(this).find(':selected').attr('data-provinsiId');
                let url = "{{ route('source.kota-kabupaten', ':provinsiId') }}";
                url = url.replace(':provinsiId', provinsiId);
                if (provinsiId) {
                    $.ajax({
                        url,
                        success: function(res) {
                            if (res.status == 200) {

                                $("#kota_kabupaten").empty();
                                $("#kota_kabupaten").append(
                                    `<option value="" disabled>Pilih Kota / Kabupaten</option>`
                                );
                                $.each(res.data, function(key, value) {
                                    $("#kota_kabupaten").append(
                                        `<option value="${value['nm_kota_kabupaten']}" data-provinsiId="${value['m_provinsi_id']}" data-kotakabupatenId="${value['m_kota_kabupaten_id']}" selected>${value['nm_kota_kabupaten']}</option>`
                                    );
                                });

                                $('#kota_kabupaten').trigger('change');
                            } else {
                                $("#kota_kabupaten").empty();
                            }
                        }
                    });
                } else {
                    $("#kota_kabupaten").empty();
                }
            });

            $('#kota_kabupaten').change(function() {
                let provinsiId = $(this).find(':selected').attr('data-provinsiId');
                let kotaKabupatenId = $(this).find(':selected').attr('data-kotakabupatenId');
                let url = "{{ route('source.kecamatan', [':provinsiId', ':kotaKabupatenId']) }}";
                url = url.replace(':provinsiId', provinsiId);
                url = url.replace(':kotaKabupatenId', kotaKabupatenId);
                if (kotaKabupatenId) {
                    $.ajax({
                        url,
                        success: function(res) {
                            if (res.status == 200) {

                                $("#kecamatan").empty();
                                $("#kecamatan").append(
                                    `<option value="" disabled selected>Pilih Kecamatan</option>`
                                );

                                $.each(res.data, function(key, value) {
                                    $("#kecamatan").append(
                                        `<option value="${value['nm_kecamatan']}" data-kecamatanId="${value['m_kecamatan_id']}" data-kotaKabupatenId="${value['m_kota_kabupaten_id']}" data-provinsiId="${value['m_provinsi_id']}" ${value['nm_kecamatan'] == dataUser.address.kecamatan ? 'selected' : ''}>${value['nm_kecamatan']}</option>`
                                    );
                                });

                                $('#kecamatan').trigger('change');
                            } else {
                                $("#kecamatan").empty();
                            }
                        }
                    });
                } else {
                    $("#kecamatan").empty();
                }
            });

            $('#kecamatan').change(function() {
                let provinsiId = $(this).find(':selected').attr('data-provinsiId');
                let kotaKabupatenId = $(this).find(':selected').attr('data-kotakabupatenId');
                let kecamatanId = $(this).find(':selected').attr('data-kecamatanId');
                let url =
                    "{{ route('source.kelurahan', [':provinsiId', ':kotaKabupatenId', ':kecamatanId']) }}";
                url = url.replace(':provinsiId', provinsiId);
                url = url.replace(':kotaKabupatenId', kotaKabupatenId);
                url = url.replace(':kecamatanId', kecamatanId);
                if (kecamatanId) {
                    $.ajax({
                        url,
                        success: function(res) {
                            if (res.status == 200) {
                                $("#kelurahan").empty();
                                $("#kelurahan").append(
                                    `<option value="" disabled selected>Pilih Kelurahan</option>`
                                );
                                $.each(res.data, function(key, value) {
                                    $("#kelurahan").append(
                                        `<option value="${value['nm_kelurahan']}" ${value['nm_kelurahan'] == dataUser.address.kelurahan ? 'selected' : ''}>${value['nm_kelurahan']}</option>`
                                    );
                                });
                            } else {
                                $("#kelurahan").empty();
                            }
                        }
                    });
                } else {
                    $("#kelurahan").empty();
                }
            });
        });

        const dataProvinsi = () => {
            $.ajax({
                type: "GET",
                url: "{{ route('source.provinsi') }}",
                success: function(res) {
                    if (res.status == 200) {
                        $("#provinsi").empty();
                        $("#provinsi").append(
                            `<option value="" disabled>Pilih Provinsi</option>`
                        );
                        $.each(res.data, function(key, value) {
                            $("#provinsi").append(
                                `<option value="${value['nm_provinsi']}" data-provinsiId="${value['m_provinsi_id']}" selected>${value['nm_provinsi']}</option>`
                            );

                            $("#provinsi").trigger("change");

                        });
                    } else {
                        $("#provinsi").empty();
                    }
                }
            });
        }

        $('#profileForm').on('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);
            formData.append('_method', 'POST'); // Menambahkan _method untuk mendukung PUT atau PATCH
            let url = "{{ route('dashboard.account-update') }}";

            $.ajax({
                url: url,
                type: 'POST', // Tetap menggunakan POST karena _method akan mengubahnya menjadi PUT
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    Swal.fire({
                        title: 'Please wait...',
                        text: 'Updating your profile.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Profile Updated',
                        text: 'Your profile has been updated successfully!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Optional: Reload the page or redirect
                        location.reload();
                    });
                },
                error: function(xhr) {
                    let errorMessage = "Something went wrong. Please try again.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage
                    });
                }
            });
        });
    </script>
@endpush