<x-app-layout page="Change-Password">
    <div>
        <div class="mb-6 flex flex-row gap-3 items-center justify-between">
            <h2 class="text-xl font-bold text-graytitle dark:text-white">GANTI PASSWORD</h2>

            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium" href="index.html">Others / Akun / </a>
                    </li>
                    <li class="font-medium text-primary">Ganti Password</li>
                </ol>
            </nav>
        </div>

        <div class="col-span-5 xl:col-span-3">
            <div class="w-1/2 rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark">
                <h3 class="font-normal pt-5 pl-5 pr-5 text-lg text-graytitle dark:text-white">Masukkan password Anda
                    saat ini dan pastikan password baru serta konfirmasi password baru sama.</h3>
                <div class="p-5">
                    <form action="#">
                        <div class="mb-5.5 mt-5">
                            <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                for="Username">Password</label>
                            <input class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                type="text" name="password" id="password" placeholder="Password anda..." value="" />
                        </div>
                        <div class="mb-5.5">
                            <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                for="Username">Password Baru</label>
                            <input class="w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                type="text" name="password-baru" id="password-baru" placeholder="Password baru anda..."
                                value="" />
                        </div>
                        <div class="mb-5.5">
                            <label class="mb-3 block text-sm font-medium text-labelform dark:text-white"
                                for="Username">Konfirmasi Password Baru</label>
                            <input class=" w-full rounded-md bg-gray-200 px-4.5 py-3 font-medium text-graytitle"
                                type="text" name="konfirmasi-pwbaru" id="konfirmasi-pwbaru"
                                placeholder="Konfirmasi password baru anda..." value="" />
                        </div>

                        <div class="flex justify-center items-center">
                            <button
                                class="w-full rounded-md bg-primaryRed px-6 py-2 mt-5 font-medium text-gray hover:bg-opacity-90"
                                type="submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</x-app-layout>
