<x-app-layout page="Akun Saya">
    @if ($errors->any())
        <x-alert type="error" :messages="$errors->all()" bgColor="red" title="Gagal!" />
    @elseif(session()->has('success'))
        <x-alert type="success" :messages="session('success')" bgColor="green" title="Berhasil!" />
    @endif

    <div>
        <div class="mb-6 flex flex-row gap-3 items-center justify-between">
            <h2 class="text-xl font-bold text-graytitle dark:text-white">AKUN SAYA</h2>

            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium" href="{{ route('dashboard.index') }}">Beranda /</a>
                    </li>
                    <li class="font-medium text-primary">Akun Saya</li>
                </ol>
            </nav>
        </div>

        <div class="rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark">
            <div class="p-5">
                <form action="{{ route('dashboard.account-update') }}" method="post">
                    @csrf
                    @method('PUT')
                    <!-- Container Grid untuk membagi form menjadi dua sisi -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Kolom kiri -->
                        <div>
                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="email">Email</label>
                                <div class="relative">
                                    <span class="absolute left-4.5 top-4">
                                        <!-- Icon Email -->
                                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g opacity="0.8">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M3.33301 4.16667C2.87658 4.16667 2.49967 4.54357 2.49967 5V15C2.49967 15.4564 2.87658 15.8333 3.33301 15.8333H16.6663C17.1228 15.8333 17.4997 15.4564 17.4997 15V5C17.4997 4.54357 17.1228 4.16667 16.6663 4.16667H3.33301ZM0.833008 5C0.833008 3.6231 1.9561 2.5 3.33301 2.5H16.6663C18.0432 2.5 19.1663 3.6231 19.1663 5V15C19.1663 16.3769 18.0432 17.5 16.6663 17.5H3.33301C1.9561 17.5 0.833008 16.3769 0.833008 15V5Z"
                                                    fill="" />
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M0.983719 4.52215C1.24765 4.1451 1.76726 4.05341 2.1443 4.31734L9.99975 9.81615L17.8552 4.31734C18.2322 4.05341 18.7518 4.1451 19.0158 4.52215C19.2797 4.89919 19.188 5.4188 18.811 5.68272L10.4776 11.5161C10.1907 11.7169 9.80879 11.7169 9.52186 11.5161L1.18853 5.68272C0.811486 5.4188 0.719791 4.89919 0.983719 4.52215Z"
                                                    fill="" />
                                            </g>
                                        </svg>
                                    </span>
                                    <input
                                        class="w-full rounded-md bg-gray-200 px-4.5 py-3 text-graytitle font-medium pl-11.5 pr-4.5"
                                        type="email" name="email" id="email" value="{{ $user->email ?? '' }}"
                                        disabled />
                                </div>
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="nik">NIK</label>
                                <input class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    type="text" name="nik" id="nik" value="{{ $user->nik ?? '' }}"
                                    disabled />
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="suffix">Suffix</label>
                                <input class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    type="number" name="suffix" id="suffix" min="0" max="999"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                    maxlength="3" value="{{ str_replace($user->nik, '', $user->username) }}" />
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-fortext dark:text-white"
                                    for="name">Nama Lengkap</label>
                                <div class="relative">
                                    <span class="absolute left-4.5 top-4">
                                        <!-- Icon Nama Lengkap -->
                                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g opacity="0.8">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M3.72039 12.887C4.50179 12.1056 5.5616 11.6666 6.66667 11.6666H13.3333C14.4384 11.6666 15.4982 12.1056 16.2796 12.887C17.061 13.6684 17.5 14.7282 17.5 15.8333V17.5C17.5 17.9602 17.1269 18.3333 16.6667 18.3333C16.2064 18.3333 15.8333 17.9602 15.8333 17.5V15.8333C15.8333 15.1703 15.5699 14.5344 15.1011 14.0655C14.6323 13.5967 13.9964 13.3333 13.3333 13.3333H6.66667C6.00363 13.3333 5.36774 13.5967 4.8989 14.0655C4.43006 14.5344 4.16667 15.1703 4.16667 15.8333V17.5C4.16667 17.9602 3.79357 18.3333 3.33333 18.3333C2.8731 18.3333 2.5 17.9602 2.5 17.5V15.8333C2.5 14.7282 2.93899 13.6684 3.72039 12.887Z"
                                                    fill="" />
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M9.99967 3.33329C8.61896 3.33329 7.49967 4.45258 7.49967 5.83329C7.49967 7.214 8.61896 8.33329 9.99967 8.33329C11.3804 8.33329 12.4997 7.214 12.4997 5.83329C12.4997 4.45258 11.3804 3.33329 9.99967 3.33329ZM5.83301 5.83329C5.83301 3.53211 7.69849 1.66663 9.99967 1.66663C12.3009 1.66663 14.1663 3.53211 14.1663 5.83329C14.1663 8.13448 12.3009 9.99996 9.99967 9.99996C7.69849 9.99996 5.83301 8.13448 5.83301 5.83329Z"
                                                    fill="" />
                                            </g>
                                        </svg>
                                    </span>
                                    <input
                                        class="w-full rounded-md bg-gray-200 px-4.5 py-3 text-graytitle font-medium pl-11.5 pr-4.5"
                                        type="text" name="name" id="name" value="{{ $user->name ?? '' }}" />
                                </div>
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="phone">Nomor Telepon</label>
                                <input class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    type="text" name="phone" id="phone" value="{{ $user->phone ?? '' }}" />
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="date_of_birth">Tanggal Lahir</label>
                                <input class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    type="date" name="date_of_birth" id="date_of_birth"
                                    value="{{ $user->date_of_birth ?? '' }}" />
                            </div>
                        </div>

                        <!-- Kolom kanan -->
                        <div>
                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="provinsi">Provinsi</label>
                                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    name="provinsi" id="provinsi">
                                    <option value="" disabled>- Pilih -</option>
                                </select>
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="kota_kabupaten">Kota/Kabupaten</label>
                                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    name="kota_kabupaten" id="kota_kabupaten">
                                    <option value="" disabled>- Pilih -</option>
                                </select>
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="kecamatan">Kecamatan</label>
                                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    name="kecamatan" id="kecamatan">
                                    <option value="" disabled>- Pilih -</option>
                                </select>
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="kelurahan">Kelurahan</label>
                                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    name="kelurahan" id="kelurahan">
                                    <option value="" disabled>- Pilih -</option>
                                </select>
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="address">Alamat</label>
                                <input class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    type="text" name="address" id="address"
                                    value="{{ $user->address->address ?? '' }}" />
                            </div>

                            <div class="mb-5.5">
                                <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                    for="sex">Jenis Kelamin</label>
                                <select class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                    name="sex" id="sex">
                                    <option value="" disabled>- Pilih -</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                            class="px-6 py-2.5 bg-primary text-white font-medium rounded-md shadow-md hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- UBAH PASSWORD --}}
        <div class="rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark mt-5">
            <div class="p-5">
                {{-- Informasi ubah password --}}
                <h3 class="text-lg font-semibold text-graytitle dark:text-white">Ubah Password</h3>
                <p class="text-sm text-graytitle dark:text-white">Jika anda ingin mengubah password anda, silahkan
                    masukkan
                    password lama dan password baru. </p>

                <form action="{{ route('dashboard.account.change-password') }}" method="POST">
                    @csrf
                    @method('POST')
                    <div class="mt-5">
                        <!-- Password Lama -->
                        <div class="mb-5.5" x-data="{ show: false }">
                            <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                for="old-password">Password Lama</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'"
                                    class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle pr-10"
                                    name="old_password" id="old-password" />
                                <button type="button" @click="show = !show"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600">
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.978 9.978 0 013.26-4.568M6.23 6.23l11.54 11.54M9.88 9.88a3 3 0 004.24 4.24" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Password Baru -->
                        <div class="mb-5.5" x-data="{ show: false }">
                            <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                for="new-password">Password Baru</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'"
                                    class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle pr-10"
                                    name="password" id="new-password" />
                                <button type="button" @click="show = !show"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600">
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.978 9.978 0 013.26-4.568M6.23 6.23l11.54 11.54M9.88 9.88a3 3 0 004.24 4.24" />
                                    </svg>
                                </button>
                            </div>
                            <small class="text-danger">Gunakan 12 karakter atau lebih dengan kombinasi huruf besar, huruf kecil, angka & simbol khusus (misal: !@#$%^&*()_+-=[]{}|;':",.<>?)</small>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="mb-5.5" x-data="{ show: false }">
                            <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                for="password-confirmation">Konfirmasi Password Baru</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'"
                                    class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle pr-10"
                                    name="password_confirmation" id="password-confirmation" />
                                <button type="button" @click="show = !show"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-600">
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.978 9.978 0 013.26-4.568M6.23 6.23l11.54 11.54M9.88 9.88a3 3 0 004.24 4.24" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                            class="px-6 py-2.5 bg-primary text-white font-medium rounded-md shadow-md hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50">
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- DELETE ACCOUNT --}}
        <div class="rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark mt-5">
            <div class="p-5">
                {{-- Informasi penghapusan akun --}}
                <h3 class="text-lg font-semibold text-graytitle dark:text-white">Hapus Akun</h3>
                <p class="text-sm text-graytitle dark:text-white">Jika anda ingin menghapus akun anda, silahkan klik
                    tombol Hapus Akun di bawah ini. ( Data akun akan dihapus secara permanen )</p>
                <div class="mt-6 flex justify-end"></div>
                <!-- Modal toggle -->
                <button data-modal-target="default-modal" data-modal-toggle="default-modal"
                    class="block text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"
                    type="button">
                    Hapus Akun
                </button>
            </div>
        </div>
    </div>




    <!-- Main modal -->
    <div id="default-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Hapus Akun
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="default-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4">
                    <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400">
                        "Anda yakin ingin menghapus akun <b>{{ $user->name }}</b>? Semua data yang terkait dengan
                        akun
                        ini akan dihapus secara permanen."
                    </p>
                    {{-- input password --}}
                    <div class="mb-5.5"></div>
                    <label class="mb-3 block text-sm font-medium text-labelform dark:text-white" for="password">
                        Masukkan kata sandi Anda untuk konfirmasi:</label>
                    <input class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                        type="password" name="password-reset" id="password-reset" />
                </div>
                <!-- Modal footer -->
                <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                    <button data-modal-hide="default-modal" type="button"
                        class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"
                        id="deleteAccountButton">Hapus</button>
                    <button data-modal-hide="default-modal" type="button"
                        class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Batal</button>
                </div>
            </div>
        </div>
    </div>


    @push('js')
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
            document.querySelector('#deleteAccountButton').addEventListener('click', async () => {
                const password = document.querySelector('#password-reset').value;
                let url = "{{ route('dashboard.account.delete-account') }}";
                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            password
                        }),
                    });

                    const data = await response.json();

                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message,
                            timer: 2000, // Auto close after 2 seconds
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '/'; // Redirect ke halaman utama
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                            timer: 2000, // Auto close after 2 seconds
                            showConfirmButton: false
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan. Silakan coba lagi.',
                        timer: 2000, // Auto close after 2 seconds
                        showConfirmButton: false
                    });
                }
            });

            // Toggle visibility for the password
            /* document.getElementById('toggle-password').addEventListener('click', function () {
                var passwordField = document.getElementById('password');
                var passwordIcon = this.querySelector('i');

                // Toggle the input type between password and text
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    passwordIcon.classList.remove('fa-eye');
                    passwordIcon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    passwordIcon.classList.remove('fa-eye-slash');
                    passwordIcon.classList.add('fa-eye');
                }
            }); */

            // Toggle visibility for the password confirmation
            /* document.getElementById('toggle-password-confirmation').addEventListener('click', function () {
                var passwordConfirmationField = document.getElementById('password_confirmation');
                var confirmationIcon = this.querySelector('i');

                // Toggle the input type between password and text
                if (passwordConfirmationField.type === 'password') {
                    passwordConfirmationField.type = 'text';
                    confirmationIcon.classList.remove('fa-eye');
                    confirmationIcon.classList.add('fa-eye-slash');
                } else {
                    passwordConfirmationField.type = 'password';
                    confirmationIcon.classList.remove('fa-eye-slash');
                    confirmationIcon.classList.add('fa-eye');
                }
            }); */
        </script>
    @endpush
</x-app-layout>
