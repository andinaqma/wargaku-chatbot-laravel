<x-app-layout page="Panduan">
    <div>
        <div class="mb-6 flex flex-row gap-3 items-center justify-between">
            <h2 class="text-xl font-bold text-graytitle dark:text-white">PETUNJUK PENGGUNAAN</h2>

            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                    </li>
                    <li class="font-medium text-primary">Petunjuk Penggunaan</li>
                </ol>
            </nav>
        </div>

        {{-- <div class="col-span-5 xl:col-span-3">
            <div class="rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark">
                <div class="text-center pb-10">
                    <div class="flex items-center justify-center">
                        <img class="w-100" src="{{ url('images/illustration/guidance.png') }}" alt="Guidance" />
                    </div>
                    <a class="w-100" href="{{ route('download.guidebook') }}" target="_blank">
                        <button class="bg-primaryRed text-white rounded-md shadow-md w-90 h-10 hover:font-medium">Unduh
                            Panduan</button>
                    </a>
                </div>
            </div>
        </div> --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($panduans as $panduan)
                <div class="rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark text-center pb-10">
                    <div class="flex items-center justify-center">
                        <img class="w-100" src="{{ url('images/illustration/guidance.png') }}" alt="Guidance" />
                        {{-- <img class="w-100" src="{{ asset('storage/' . $panduan->lokasi_file) }}" alt="Panduan {{ $panduan->nama_panduan }}" /> --}}
                    </div>
                    <span>{{ $panduan->nama_panduan }}</span>
                    <a class="w-full inline-block mt-4" href="{{ route('download.guidebook', $panduan->id_m_panduan) }}" target="_blank">
                        <button class="bg-primaryRed text-white rounded-md shadow-md w-90 h-10 hover:font-medium">
                            Unduh Panduan
                        </button>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
</x-app-layout>

{{-- <x-app-layout page="Panduan">
    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="mb-8 flex flex-col md:flex-row gap-3 items-center justify-between">
            <h2 class="text-2xl font-bold text-graytitle dark:text-white">PETUNJUK PENGGUNAAN</h2>

            <nav aria-label="breadcrumb">
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium hover:text-primary transition-colors" href="{{ route('dashboard.index') }}">Dashboard /</a>
                    </li>
                    <li class="font-medium text-primary">Petunjuk Penggunaan</li>
                </ol>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Quick Guide Section -->
            <div class="lg:col-span-4">
                <div class="rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark p-6 h-full">
                    <h3 class="text-xl font-semibold mb-4 text-graytitle dark:text-white">Ringkasan Panduan</h3>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-start">
                            <div class="bg-primary/10 p-2 rounded-full mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span>Cara mengakses fitur-fitur utama pada dashboard</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-primary/10 p-2 rounded-full mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span>Pengaturan profil dan preferensi sistem</span>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-primary/10 p-2 rounded-full mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span>Pertanyaan yang sering diajukan (FAQ)</span>
                        </li>
                    </ul>
                    <div class="mb-4">
                        <h4 class="font-medium mb-2 text-graytitle dark:text-white">Butuh bantuan?</h4>
                        <a href="#" class="text-primary hover:underline flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            Hubungi Tim Support
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Guide and Download Section -->
            <div class="lg:col-span-8">
                <div class="rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark p-6">
                    <div class="flex flex-col md:flex-row items-center gap-6 mb-8">
                        <div class="md:w-1/2">
                            <img class="w-full rounded-lg" src="{{ url('images/illustration/guidance.png') }}" alt="Panduan Penggunaan" />
                        </div>
                        <div class="md:w-1/2">
                            <h3 class="text-xl font-semibold mb-3 text-graytitle dark:text-white">Panduan Lengkap Penggunaan</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">
                                Buku panduan ini berisi petunjuk detail tentang penggunaan seluruh fitur dan fungsi sistem. Termasuk tutorial step-by-step dan tips untuk memaksimalkan pengalaman pengguna.
                            </p>
                            <ul class="mb-6 space-y-2">
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Format PDF (5.2 MB)
                                </li>
                                <li class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    Terakhir diperbarui: April 2025
                                </li>
                            </ul>
                            <a href="{{ route('download.guidebook') }}" target="_blank" class="block">
                                <button class="bg-primaryRed hover:bg-red-700 text-white font-medium rounded-md shadow-md w-full py-3 px-6 transition-colors flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    Unduh Panduan Lengkap
                                </button>
                            </a>
                        </div>
                    </div>

                    <!-- Video Tutorial Section -->
                    <div class="border-t pt-6 dark:border-gray-700">
                        <h3 class="text-xl font-semibold mb-4 text-graytitle dark:text-white">Tutorial Video</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-lg overflow-hidden shadow-sm border dark:border-gray-700">
                                <div class="aspect-video bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="p-3">
                                    <h4 class="font-medium">Pengenalan Dashboard</h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Durasi: 5:30</p>
                                </div>
                            </div>
                            <div class="rounded-lg overflow-hidden shadow-sm border dark:border-gray-700">
                                <div class="aspect-video bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="p-3">
                                    <h4 class="font-medium">Cara Menggunakan Fitur Utama</h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Durasi: 7:15</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> --}}

