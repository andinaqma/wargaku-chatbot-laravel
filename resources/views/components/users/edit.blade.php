<x-edit-button modalId="{{$modalId}}" />

<x-modal-component title={{$title}} modalId={{$modalId}}>
     <form action="{{route('dashboard.admin.users.update', ['user' => $user->id])}}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-3"> <!-- Tambahkan grid di sini -->
            <!-- Kolom Kiri -->
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Email<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="email" value="{{$user->email}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    NIK<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="nik" value="{{$user->nik}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Nama<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="name" value="{{$user->name}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Nomor Telepon<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="phone" value="{{$user->phone}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            <!-- Kolom Kanan -->
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Tanggal Lahir<span class="text-meta-1">*</span>
                </label>
                <input type="date" name="date_of_birth" value="{{$user->date_of_birth}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Jenis Kelamin<span class="text-meta-1">*</span>
                </label>
                <select id="jenisKelamin" name="jenis_kelamin"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                    <option value="" disabled>- Pilih -</option>
                    <option value="laki-laki" {{ $user->sex === 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="perempuan" {{ $user->sex === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Status<span class="text-meta-1">*</span>
                </label>
                <select id="status" name="status"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                    <option value="" disabled>- Pilih -</option>
                    <option value="Active" {{ $user->status === 'Active' ? 'selected' : '' }}>Aktif</option>
                    <option value="Inactive" {{ $user->status === 'Inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="Suspended" {{ $user->status === 'Suspended' ? 'selected' : '' }}>Ditangguhkan</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Status Warga<span class="text-meta-1">*</span>
                </label>
                <select id="is_surabaya" name="is_surabaya"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                    <option value="" disabled>- Pilih -</option>
                    <option value="1" {{ $user->address->is_surabaya  ? 'selected' : '' }}>Surabaya</option>
                    <option value="0" {{ $user->address->is_surabaya === false ? 'selected' : '' }}>Luar Surabaya</option>
                </select>
            </div>

            <!-- <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Provinsi
                </label>
                <input type="text" name="provinsi" value="{{$user->address->provinsi}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" readonly />
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Kota/Kabupaten
                </label>
                <input type="text" name="kota_kabupaten" value="{{$user->address->kota_kabupaten}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" readonly />
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Kecamatan
                </label>
                <input type="text" name="kecamatan" value="{{$user->address->kecamatan}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" readonly />
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Kelurahan
                </label>
                <input type="text" name="kelurahan" value="{{$user->address->kelurahan}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" readonly />
            </div> -->

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white" for="provinsi">Provinsi</label>
                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle" name="provinsi" id="provinsi-{{$user->id}}">
                    <option value="" disabled>- Pilih -</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white" for="kota_kabupaten">Kota/Kabupaten</label>
                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle" name="kota_kabupaten" id="kota_kabupaten-{{$user->id}}">
                    <option value="" disabled>- Pilih -</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white" for="kecamatan">Kecamatan</label>
                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle" name="kecamatan" id="kecamatan-{{$user->id}}">
                    <option value="" disabled>- Pilih -</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white" for="kelurahan">Kelurahan</label>
                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle" name="kelurahan" id="kelurahan-{{$user->id}}">
                    <option value="" disabled>- Pilih -</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Alamat
                </label>
                <input type="text" name="address" value="{{$user->address->address}}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white" for="roles">Roles</label>
                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle" name="roles" id="roles-{{$user->id}}">
                    <option value="" disabled>- Pilih -</option>
                </select>
            </div>

            <!-- Tambahkan tombol di bagian bawah -->
            <div class="col-span-2">
                <button type="submit"
                    class="flex w-full justify-center rounded bg-primary p-3 font-medium text-gray hover:bg-opacity-90">
                    Perbarui
                </button>
            </div>
        </div>
    </form>


</x-modal-component>

@push('js')
<script>
    $(document).ready(function() {
        // parse dataUser php to json
        const dataUser = @json($user);
        const userId = dataUser.id; // gunakan userId dari dataUser

        // Load data provinsi pada #provinsi dari url source/data-provinsi otomatis
        dataProvinsi(userId);

        loadRoles(dataUser, userId);

        // Event listener untuk provinsi
        $('#provinsi-' + userId).change(function() {
            let provinsiId = $(this).find(':selected').attr('data-provinsiId');
            let url = "{{ route('source.kota-kabupaten', ':provinsiId') }}";
            url = url.replace(':provinsiId', provinsiId);
            if (provinsiId) {
                $.ajax({
                    url,
                    success: function(res) {
                        if (res.status == 200) {
                            $("#kota_kabupaten-" + userId).empty();
                            $("#kota_kabupaten-" + userId).append(
                                `<option value="" disabled>Pilih Kota / Kabupaten</option>`
                            );
                            $.each(res.data, function(key, value) {
                                $("#kota_kabupaten-" + userId).append(
                                    `<option value="${value['nm_kota_kabupaten']}" data-provinsiId="${value['m_provinsi_id']}" data-kotakabupatenId="${value['m_kota_kabupaten_id']}">${value['nm_kota_kabupaten']}</option>`
                                );
                            });
                            $('#kota_kabupaten-' + userId).trigger('change');
                        } else {
                            $("#kota_kabupaten-" + userId).empty();
                        }
                    }
                });
            } else {
                $("#kota_kabupaten-" + userId).empty();
            }
        });

        // Event listener untuk kota/kabupaten
        $('#kota_kabupaten-' + userId).change(function() {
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

                            $("#kecamatan-" + userId).empty();
                            $("#kecamatan-" + userId).append(
                                `<option value="" disabled selected>Pilih Kecamatan</option>`
                            );
                            $.each(res.data, function(key, value) {
                                $("#kecamatan-" + userId).append(
                                    `<option value="${value['nm_kecamatan']}" data-kecamatanId="${value['m_kecamatan_id']}" data-kotaKabupatenId="${value['m_kota_kabupaten_id']}" data-provinsiId="${value['m_provinsi_id']}" ${value['nm_kecamatan'] == dataUser.address.kecamatan ? 'selected' : ''}>${value['nm_kecamatan']}</option>`
                                );
                            });
                            $('#kecamatan-' + userId).trigger('change');
                        } else {
                            $("#kecamatan-" + userId).empty();
                        }
                    }
                });
            } else {
                $("#kecamatan-" + userId).empty();
            }
        });

        // Event listener untuk kecamatan
        $('#kecamatan-' + userId).change(function() {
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
                            $("#kelurahan-" + userId).empty();
                            $("#kelurahan-" + userId).append(
                                `<option value="" disabled selected>Pilih Kelurahan</option>`
                            );
                            $.each(res.data, function(key, value) {
                                $("#kelurahan-" + userId).append(
                                    `<option value="${value['nm_kelurahan']}" ${value['nm_kelurahan'] == dataUser.address.kelurahan ? 'selected' : ''}>${value['nm_kelurahan']}</option>`
                                );
                            });
                        } else {
                            $("#kelurahan-" + userId).empty();
                        }
                    }
                });
            } else {
                $("#kelurahan-" + userId).empty();
            }
        });
    });
</script>
@endpush
