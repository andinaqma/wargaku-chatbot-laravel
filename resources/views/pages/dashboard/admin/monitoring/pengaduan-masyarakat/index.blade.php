<x-app-layout page="Monitoring Respon">
    <!-- Header Section dengan Shadow dan Alignment yang Lebih Baik -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-600" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Monitoring Pengaduan Masyarakat
            </h2>

            <nav class="bg-gray-100 dark:bg-gray-700 px-4 py-2 rounded-md">
                <ol class="flex items-center gap-2 text-sm">
                    <li>
                        <a class="font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors"
                            href="{{ route('dashboard.index') }}">Dashboard</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </li>
                    <li class="font-medium text-blue-600 dark:text-blue-400">Monitoring Pengaduan</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Filter Section dengan Design yang Lebih Modern -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="col-span-1">
                <label for="year-select" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Pilih
                    Tahun</label>
                <div class="relative">
                    <select id="year-select" name="year-select"
                        class="w-full bg-white dark:bg-gray-700 text-gray-800 dark:text-white text-sm border border-gray-300 dark:border-gray-600 rounded-lg pl-4 pr-10 py-3 transition duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-blue-400 shadow-sm appearance-none cursor-pointer">
                    </select>
                    <div
                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 dark:text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Cards dengan Design yang Konsisten dan Shadow -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-6">
        <!-- Card 1: Pengaduan Masuk -->
        <div class="rounded-lg shadow-md overflow-hidden transition-transform hover:scale-[1.02] duration-300">
            <div class="bg-gradient-to-r from-sky-500 to-sky-700 p-6 h-full">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-white/20 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <div class="count text-center text-white font-bold text-4xl" id="total-pengaduan">
                        <div class="w-8 h-8 border-4 border-t-transparent border-white rounded-full animate-spin"></div>
                    </div>
                </div>
                <h3 class="text-white text-center font-semibold text-lg">Total Pengaduan Masuk</h3>
            </div>
        </div>

        <!-- Card 2: Belum Direspon -->
        <div class="rounded-lg shadow-md overflow-hidden transition-transform hover:scale-[1.02] duration-300">
            <div class="bg-gradient-to-r from-blue-500 to-blue-700 p-6 h-full">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-white/20 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="count text-center text-white font-bold text-4xl" id="belum-direspon">
                        <div class="w-8 h-8 border-4 border-t-transparent border-white rounded-full animate-spin"></div>
                    </div>
                </div>
                <h3 class="text-white text-center font-semibold text-lg">Pengaduan Belum Direspon</h3>
            </div>
        </div>

        <!-- Card 3: Data Dukung Belum Lengkap -->
        <div class="rounded-lg shadow-md overflow-hidden transition-transform hover:scale-[1.02] duration-300">
            <div class="bg-gradient-to-r from-red-500 to-red-700 p-6 h-full">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-white/20 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="count text-center text-white font-bold text-4xl" id="data-belum-lengkap">
                        <div class="w-8 h-8 border-4 border-t-transparent border-white rounded-full animate-spin">
                        </div>
                    </div>
                </div>
                <h3 class="text-white text-center font-semibold text-lg">Data Dukung Belum Lengkap</h3>
            </div>
        </div>

        <!-- Card 4: Sedang Ditindaklanjuti -->
        <div class="rounded-lg shadow-md overflow-hidden transition-transform hover:scale-[1.02] duration-300">
            <div class="bg-gradient-to-r from-indigo-500 to-indigo-700 p-6 h-full">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-white/20 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="count text-center text-white font-bold text-4xl" id="sedang-ditindaklanjuti">
                        <div class="w-8 h-8 border-4 border-t-transparent border-white rounded-full animate-spin">
                        </div>
                    </div>
                </div>
                <h3 class="text-white text-center font-semibold text-lg">Sedang Ditindaklanjuti</h3>
            </div>
        </div>

        <!-- Card 5: Sudah Ditindaklanjuti -->
        <div class="rounded-lg shadow-md overflow-hidden transition-transform hover:scale-[1.02] duration-300">
            <div class="bg-gradient-to-r from-emerald-500 to-emerald-700 p-6 h-full">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-white/20 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="count text-center text-white font-bold text-4xl" id="sudah-ditindaklanjuti">
                        <div class="w-8 h-8 border-4 border-t-transparent border-white rounded-full animate-spin">
                        </div>
                    </div>
                </div>
                <h3 class="text-white text-center font-semibold text-lg">Sudah Ditindaklanjuti</h3>
            </div>
        </div>

        <!-- Card 6: Pengaduan Selesai -->
        <div class="rounded-lg shadow-md overflow-hidden transition-transform hover:scale-[1.02] duration-300">
            <div class="bg-gradient-to-r from-teal-500 to-teal-700 p-6 h-full">
                <div class="flex justify-between items-center mb-4">
                    <div class="p-3 bg-white/20 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="count text-center text-white font-bold text-4xl" id="pengaduan-selesai">
                        <div class="w-8 h-8 border-4 border-t-transparent border-white rounded-full animate-spin">
                        </div>
                    </div>
                </div>
                <h3 class="text-white text-center font-semibold text-lg">Pengaduan yang Selesai</h3>
            </div>
        </div>
    </div>

    <!-- Bottom Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Card: Pengaduan Lebih 24 Jam -->
        <div class="rounded-lg shadow-md overflow-hidden transition-transform hover:scale-[1.02] duration-300">
            <div class="bg-gradient-to-r from-red-500 to-red-700 p-6 h-full h-full">
                <h3 class="text-white text-center font-semibold text-lg mb-4">Pengaduan Direspon Lebih dari 24 Jam</h3>
                <div class="flex justify-center items-center">
                    <div class="count text-center text-white font-bold text-5xl mb-2" id="direspon-lebih-24jam">
                        <div
                            class="w-10 h-10 border-4 border-t-transparent border-white rounded-full animate-spin mx-auto">
                        </div>
                    </div>
                </div>
                <div class="text-white/70 text-center text-sm mt-2">* Melebihi standar waktu respon</div>
            </div>
        </div>

        <!-- Card: Pengaduan Selesai Berdasarkan Hari -->
        <div class="rounded-lg shadow-md overflow-hidden transition-transform hover:scale-[1.02] duration-300">
            <div class="bg-gradient-to-r from-green-500 to-green-700 p-6 h-full">
                <h3 class="text-white text-center font-semibold text-lg mb-4">Pengaduan Selesai Berdasarkan Hari</h3>

                <!-- Force horizontal layout with flex-row and prevent wrapping -->
                <div class="flex flex-row justify-center items-stretch gap-3 mt-4" id="selesai-berdasarkan-hari">
                    <div
                        class="w-6 h-6 md:w-8 md:h-8 border-4 border-t-transparent border-white rounded-full animate-spin mx-auto">
                    </div>
                    <!-- Equal width distribution with flex-1 instead of fixed widths -->
                    {{-- <div class="flex-1 bg-white/10 rounded-lg p-3 md:p-4">
                        <div class="count text-center text-white font-bold text-2xl md:text-3xl mb-1"
                            id="selesai-1-3-hari">
                            <div
                                class="w-6 h-6 md:w-8 md:h-8 border-4 border-t-transparent border-white rounded-full animate-spin mx-auto">
                            </div>
                        </div>
                        <div class="text-center text-white font-medium text-xs md:text-sm">1-3 Hari</div>
                    </div>

                    <div class="flex-1 bg-white/10 rounded-lg p-3 md:p-4">
                        <div class="count text-center text-white font-bold text-2xl md:text-3xl mb-1"
                            id="selesai-4-7-hari">
                            <div
                                class="w-6 h-6 md:w-8 md:h-8 border-4 border-t-transparent border-white rounded-full animate-spin mx-auto">
                            </div>
                        </div>
                        <div class="text-center text-white font-medium text-xs md:text-sm">4-7 Hari</div>
                    </div>

                    <div class="flex-1 bg-white/10 rounded-lg p-3 md:p-4">
                        <div class="count text-center text-white font-bold text-2xl md:text-3xl mb-1"
                            id="selesai-lebih-7-hari">
                            <div
                                class="w-6 h-6 md:w-8 md:h-8 border-4 border-t-transparent border-white rounded-full animate-spin mx-auto">
                            </div>
                        </div>
                        <div class="text-center text-white font-medium text-xs md:text-sm">Lebih 7 Hari</div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-white dark:bg-gray-800 border-t-4 border-blue-600 p-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 flex items-center" >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-600" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                </svg>
                <div id="title-grafik">
                    Grafik Pengaduan Tahun {{ \Illuminate\Support\Carbon::now()->year }}
                </div>
            </h3>
            <div
                class="bg-sky-50 dark:bg-gray-700 border border-solid border-sky-200 dark:border-gray-600 rounded-lg p-4 h-full" id="chart-container">
                <div id="myChart"></div>
            </div>
        </div>
    </div>

    <!-- Footer Info -->
    <div
        class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 text-center text-sm text-gray-600 dark:text-gray-400">
        <p>Data terakhir diperbarui: <span class="font-medium">{{ $formattedDate }} </span></p>
    </div>

    @vite('resources/js/monitoring/pengaduan-masyarakat.js')

</x-app-layout>
