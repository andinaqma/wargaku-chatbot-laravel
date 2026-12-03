<button
    onclick="{{ $modalId }}.showModal()"
    class="bg-success cursor-pointer text-white px-3 py-2 m-1 rounded text-sm"
    title="Lihat Detail Pengguna"
    data-bs-toggle="tooltip">
    <i class="fa-solid fa-eye"></i>
</button>

<x-modal-component title={{$title}} modalId={{$modalId}}>
    <!-- User Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Kolom Kiri -->
        <div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Email</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->email}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">NIK</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->nik}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Nama</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->name}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Nomor Telepon</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->phone}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Tanggal Lahir</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->date_of_birth}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Jenis Kelamin</label>
                <p class="text-gray-600 dark:text-gray-400">{{ $user->sex === 'laki-laki' ? 'Laki-laki' : 'Perempuan' }}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Status</label>
                <p class="text-gray-600 dark:text-gray-400">{{ $user->status }}</p>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div>
        <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Status Warga</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->address->is_surabaya ? 'Surabaya' : 'Luar Surabaya'}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Provinsi</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->address->provinsi}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Kota/Kabupaten</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->address->kota_kabupaten}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Kecamatan</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->address->kecamatan}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Kelurahan</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->address->kelurahan}}</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-black dark:text-white">Alamat Lengkap</label>
                <p class="text-gray-600 dark:text-gray-400">{{$user->address->address}}</p>
            </div>
        </div>
    </div>


</x-modal-component>
