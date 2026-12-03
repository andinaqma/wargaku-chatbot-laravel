<div>
    <!-- Button Detail -->
    <button class="bg-secondary cursor-pointer text-white px-3 py-2 m-1 rounded text-sm"
        onclick="document.getElementById('{{ $modalId }}').classList.remove('hidden')">
        Detail
    </button>

    {{-- Modal Detail --}}
    <div id="{{ $modalId }}" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-[10000] overflow-auto flex items-center justify-center p-4 bg-black bg-opacity-50">
        <div class="relative p-4 w-full max-w-3xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-lg dark:bg-gray-800">
                <!-- Modal header -->
                <div
                    class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-700 border-gray-200 bg-red-100 dark:bg-red-800">
                    <h3 class="text-xl font-semibold text-red-800 dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-circle-info"></i>
                        Detail Data Kuesioner
                    </h3>
                    <button type="button"
                        class="text-gray-500 bg-transparent hover:bg-red-200 hover:text-red-800 rounded-lg text-sm p-2 inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white"
                        onclick="document.getElementById('{{ $modalId }}').classList.add('hidden')">
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Tutup modal</span>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-5 space-y-5 overflow-auto max-h-[70vh] text-wrap">
                    <!-- Pertanyaan Kuesioner -->
                    <div
                        class="p-4 bg-red-50 rounded-lg border-l-4 border-red-500 dark:bg-red-900/30 dark:border-red-700">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 dark:text-red-400"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Pertanyaan Kuesioner:
                        </h4>
                        <p class="text-base text-gray-800 dark:text-gray-200 mt-2 pl-7">
                            {{-- Apakah warna, ikon, dan font dalam aplikasi ini nyaman untuk dibaca dan digunakan? --}}
                            {{ $rowData->pertanyaan ?? 'Pertanyaan tidak tersedia' }}
                        </p>
                    </div>

                    <!-- Ringkasan Hasil -->
                    <div
                        class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500 dark:bg-blue-900/30 dark:border-blue-700">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600 dark:text-blue-400"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Ringkasan Hasil:
                        </h4>

                        <!-- Hasil dalam bentuk chart -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">

                            @foreach ($dataDetail['rata_rata_skor'] as $item)
                                @if ($item->nilai_pilihan_jawaban == 1)
                                    <div
                                        class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 dark:bg-gray-700 dark:border-gray-600">
                                        <div class="flex justify-between">
                                            <div class="flex items-center gap-2">
                                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                                <span
                                                    class="text-gray-700 dark:text-gray-300">{{ $item->pilihan_jawaban }}</span>
                                            </div>
                                            {{-- <span class="font-bold text-gray-800 dark:text-white">1 (25%)</span> --}}
                                            <span
                                                class="font-bold text-gray-800 dark:text-white">{{ $item->jum_jawaban }}
                                                ({{ (float) $item->presentase }}%)
                                            </span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 mt-2 dark:bg-gray-600">
                                            <div class="bg-green-500 h-2.5 rounded-full"
                                                style="width: {{ $item->presentase ?? 0 }}%"></div>
                                        </div>
                                    </div>
                                @else
                                    <div
                                        class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 dark:bg-gray-700 dark:border-gray-600">
                                        <div class="flex justify-between">
                                            <div class="flex items-center gap-2">
                                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                                <span
                                                    class="text-gray-700 dark:text-gray-300">{{ $item->pilihan_jawaban }}</span>
                                            </div>
                                            <span
                                                class="font-bold text-gray-800 dark:text-white">{{ $item->jum_jawaban }}
                                                ({{ (float) $item->presentase }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 mt-2 dark:bg-gray-600">
                                            <div class="bg-red-500 h-2.5 rounded-full"
                                                style="width: {{ $item->presentase }}%"></div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Expandable sections -->
                    <div class="space-y-3">
                        @php
                            // Urutkan array berdasarkan nilai_pilihan_jawaban secara descending (1 di atas 0)
                            $sortedJawaban = collect($dataDetail['detail_jawaban'])->sortByDesc(function($item) {
                                return $item['jawaban']->nilai_pilihan_jawaban;
                            })->all();
                        @endphp

                        @foreach ($sortedJawaban as $index => $respondenList)
                            @if (!empty($respondenList) && is_array($respondenList))
                                @php
                                    $responPertama = $respondenList['jawaban'];
                                    $idPertanyaan = $responPertama->id_m_pertanyaan;
                                    $nilai = $responPertama->nilai_pilihan_jawaban;
                                    $accordionId = "accordion-{$idPertanyaan}-{$nilai}-{$index}";
                                    $warna = $nilai == 1 ? 'green' : 'red';
                                    $statusText = $nilai == 1 ? 'Baik' : 'Tidak Baik';
                                    $icon = $nilai == 1 ? 'check' : 'xmark';
                                    $detail = $respondenList['detail'];
                                @endphp

                                <div class="bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                                    <button type="button"
                                        class="flex items-center justify-between w-full p-4 font-medium text-left text-gray-900 dark:text-white rounded-t-lg bg-gray-50 dark:bg-gray-800/50 hover:bg-gray-100 dark:hover:bg-gray-700/50"
                                        data-accordion-target="#{{ $accordionId }}" aria-expanded="false"
                                        aria-controls="{{ $accordionId }}">
                                        <span class="flex items-center gap-2">
                                            <span
                                                class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-{{ $warna }}-100 text-{{ $warna }}-800 dark:bg-{{ $warna }}-900 dark:text-{{ $warna }}-300">
                                                <i class="fa-solid fa-{{ $icon }}"></i>
                                            </span>
                                            Pilihan Jawaban: {{ $responPertama->pilihan_jawaban }}
                                            ({{ count($detail) }} responden)
                                        </span>
                                        <svg class="w-4 h-4 shrink-0 transition-transform" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                    <div id="{{ $accordionId }}" class="hidden">
                                        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                                            @foreach ($detail as $respon)
                                                <div
                                                    class="bg-white rounded-lg shadow-sm border border-gray-200 dark:bg-gray-700 dark:border-gray-600 overflow-hidden mb-3">
                                                    <div
                                                        class="bg-{{ $warna }}-50 dark:bg-{{ $warna }}-900/20 px-4 py-2 border-l-4 border-{{ $warna }}-500 dark:border-{{ $warna }}-700">
                                                        <div class="flex justify-between items-center">
                                                            <p class="font-medium text-gray-900 dark:text-white">
                                                                {{ $respon['nama_warga'] }}</p>
                                                            <span
                                                                class="text-sm text-gray-500 dark:text-gray-400">{{ $respon['tanggal_survei'] }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="p-4">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-3 text-sm">
                                                            <div class="flex items-center gap-2">
                                                                <span
                                                                    class="text-gray-500 dark:text-gray-400">NIK:</span>
                                                                <span
                                                                    class="font-medium text-gray-900 dark:text-white">{{ substr($respon['nik_warga'], 0, 4) . str_repeat('X', 12) }}</span>
                                                            </div>
                                                            <div class="flex items-center gap-2">
                                                                <span
                                                                    class="text-gray-500 dark:text-gray-400">Nilai:</span>
                                                                <span
                                                                    class="font-medium text-{{ $warna }}-600 dark:text-{{ $warna }}-400">{{ $statusText }}</span>
                                                            </div>
                                                        </div>
                                                        <div class="mt-3">
                                                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-1">
                                                                Uraian Jawaban:</p>
                                                            <p
                                                                class="text-gray-800 dark:text-white bg-gray-50 dark:bg-gray-800/50 p-3 rounded-lg border border-gray-200 dark:border-gray-700">
                                                                {{ $respon['uraian'] ?? 'Tidak ada keterangan tambahan.' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                </div>

                <!-- Modal footer -->
                <div
                    class="flex items-center justify-end p-4 border-t border-gray-200 rounded-b dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                    <button onclick="document.getElementById('{{ $modalId }}').classList.add('hidden')"
                        type="button"
                        class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-700 dark:hover:bg-red-800 dark:focus:ring-red-800">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-xmark"></i>
                            Tutup
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
