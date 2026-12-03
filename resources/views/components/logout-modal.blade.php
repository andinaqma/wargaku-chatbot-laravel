<div id="logout-modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full inset-0 h-full bg-black bg-opacity-50 backdrop-blur-sm">
    <div class="relative p-4 w-full max-w-md">
        <form action="{{ route('logout') }}" method="GET" id="logout">
        </form>
        <div class="relative bg-white rounded-xl shadow-2xl dark:bg-gray-800 border border-gray-100 dark:border-gray-700 transform transition-all">
            <!-- Close button with improved styling -->
            <button type="button" class="absolute top-4 end-4 text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-full text-sm p-2 inline-flex justify-center items-center dark:hover:bg-gray-700 dark:hover:text-white transition-colors duration-200" data-modal-hide="logout-modal">
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>

            <div class="p-6 md:p-8 text-center">
                <!-- Animated logout icon -->
                <div class="mb-6 mx-auto w-20 h-20 flex items-center justify-center rounded-full bg-red-50 dark:bg-red-900/20">
                    <svg class="w-10 h-10 text-red-500 dark:text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                </div>

                <!-- Improved typography -->
                <h3 class="mb-3 text-xl font-semibold text-gray-800 dark:text-gray-200">Konfirmasi Keluar</h3>
                <p class="mb-6 text-gray-500 dark:text-gray-400">Apakah Anda yakin ingin keluar dari akun Anda? Anda akan perlu login kembali untuk mengakses layanan WargaKu.</p>

                <!-- Button container with improved layout -->
                <div class="flex flex-col-reverse sm:flex-row gap-3 justify-center">
                    <!-- Cancel button -->
                    <button data-modal-hide="logout-modal" type="button" class="w-full sm:w-auto py-2.5 px-5 text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-200 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200 transition-colors dark:text-gray-300 dark:bg-gray-800 dark:border-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-700">
                        Batal
                    </button>

                    <!-- Logout button with subtle hover animation -->
                    <button data-modal-hide="logout-modal" type="button" class="w-full sm:w-auto text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center justify-center transition-all dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-700" onclick="document.getElementById('logout').submit()">
                        <svg class="w-4 h-4 me-2 -ms-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        Ya, keluar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
