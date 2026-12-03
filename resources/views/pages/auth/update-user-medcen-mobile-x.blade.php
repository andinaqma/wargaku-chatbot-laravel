@extends('layouts.auth', ['title' => 'Update-User-Media-Center'])

@push('styles')
<style>
    .input-field-register[readonly],
    .input-field-register[disabled],
    .select-field-register[readonly],
    .select-field-register[disabled] {
        background-color: #e9ecef;
        opacity: 1;
        border-color: #ced4da;
        cursor: not-allowed;
        color: #6c757d;
    }

    .input-field-register[readonly]::placeholder,
    .input-field-register[disabled]::placeholder,
    .select-field-register[readonly]::placeholder,
    .select-field-register[disabled]::placeholder {
        color: #6c757d;
    }
</style>
@endpush

@section('content')
<div class="bg-coverregis">
    <div class="main-container-regis">
        <img class="img-sby-regis" src="{{ url('images/illustration/logo-wargaku.png') }}" alt="sby" />
        <div class="registration-container">
            <h3 class="mt-3 text-center">UPDATE USER MEDIA CENTER MOBILE</h3>
            <form action="{{ route('update.user.media-center-mobile.store') }}" method="POST">
                @csrf
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>

                        @endforeach
                    </ul>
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
                    <div class="reg-left  px-0 ps-md-3">
                        <div class="input-container-register">
                            <p>Email</p>
                            <input class="input-field-register" name="email" type="text" value="{{ $profileMedcen['email'] }}"
                                placeholder="Email atau Username Anda..." readonly>
                        </div>
                        <div class="input-container-register">
                            <p>NIK</p>
                            <input class="input-field-register" name="nik" value="{{ $profileMedcen['nik'] }}"
                                type="text" placeholder="NIK Anda..." readonly>
                        </div>
                        <div class="input-container-register">
                            <p>Nama</p>
                            <input class="input-field-register" name="name" type="text" value="{{ $profileMedcen['name'] }}"
                                placeholder="Nama Anda..." readonly>
                        </div>
                        <div class="input-container-register">
                            <p>Nomor Telepon</p>
                            <input class="input-field-register" name="phone" type="text" type="text" value="{{ old('phone', '') }}"
                                placeholder="Nomor Telepon Anda...">
                        </div>
                        <div class="input-container-register">
                            <p>Tanggal Lahir</p>
                            <input class="input-field-register" name="date_of_birth" type="date" value="{{ old('date_of_birth', '') }}"
                                placeholder="Tanggal Lahir Anda...">
                        </div>
                        <div class="input-container-register">
                            <p>Jenis Kelamin</p>
                            <select class="select-field-register" name="jenis_kelamin" id="jenisKelamin">
                                <option value="" disabled>Pilih Jenis Kelamin</option>
                                <option value="laki-laki" {{ $profileMedcen['jenis_kelamin'] === 'laki-laki' ? 'selected' : 'disabled' }}>Laki-laki</option>
                                <option value="perempuan" {{ $profileMedcen['jenis_kelamin'] === 'perempuan' ? 'selected' : 'disabled' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="reg-right  px-0 pe-md-3">
                        <div class="input-container-register">
                            <p>Provinsi</p>
                            <select class="select-field-register" name="provinsi" id="provinsi">
                                <option value="" disabled selected>Pilih Provinsi</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Kota/Kabupaten</p>
                            <select class="select-field-register" name="kota_kabupaten" id="kota_kabupaten">
                                <option value="" disabled selected>Pilih Kota / Kabupaten</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Kecamatan</p>
                            <select class="select-field-register" class="select-field" name="kecamatan" id="kecamatan">
                                <option value="" disabled selected>Pilih Kecamatan</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Kelurahan</p>
                            <select class="select-field-register" name="kelurahan" id="kelurahan">
                                <option value="" disabled selected>Pilih Kelurahan</option>
                            </select>
                        </div>
                        <div class="input-container-register">
                            <p>Password</p>
                            <input class="input-field-register" name="password" type="password" value="{{ $userPassword }}"
                                placeholder="Password Anda..." readonly>
                        </div>
                        <div class="input-container-register">
                            <p>Konfirmasi Password</p>
                            <input class="input-field-register" name="password_confirmation" type="password" value="{{ $userPassword }}"
                                placeholder="Konfirmasi Password Anda..." readonly>
                        </div>
                    </div>
                </div>
                <div class="reg-container">
                    <div class="reg-center px-0 px-md-3">
                        <div class="input-container-register">
                            <p>Alamat</p>
                            <input class="input-field-register" name="address" value="{{ old('address', '') }}"
                                type="text" placeholder="Alamat Anda...">
                        </div>
                    </div>
                </div>

                <p class="agreement-text">Dengan Klik Tombol "REGISTER", Anda Setuju Dengan Kebijakan Privasi Tentang
                    Penggunaan WargaKu</p>
                <button class="regis-button">Update</button>
                <!-- <a class="alr-have">Sudah punya akun?</a> -->
                <!-- <a class="login-link" href={{route('login')}}>Login Disini</a> -->
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // parse profileMedcen php to json
        const profileMedcen = @json($profileMedcen);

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
                                if (value['kecamatan_medcen_id'] == profileMedcen.kecamatan_id.id) {
                                    $("#kecamatan").append(
                                        `<option value="${value['nm_kecamatan']}" data-kecamatanId="${value['m_kecamatan_id']}" data-kotaKabupatenId="${value['m_kota_kabupaten_id']}" data-provinsiId="${value['m_provinsi_id']}" ${value['kecamatan_medcen_id'] == profileMedcen.kecamatan_id.id ? 'selected' : ''}>${value['nm_kecamatan']}</option>`
                                    );
                                }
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
            let url = "{{ route('source.kelurahan', [':provinsiId', ':kotaKabupatenId', ':kecamatanId']) }}";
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
                                if (value['kelurahan_medcen_id'] == profileMedcen.kelurahan_id.id) {
                                    $("#kelurahan").append(
                                        `<option value="${value['nm_kelurahan']}" ${value['kelurahan_medcen_id'] == profileMedcen.kelurahan_id.id ? 'selected' : ''}>${value['nm_kelurahan']}</option>`
                                    );
                                }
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
</script>
@endpush
