<x-app-layout page="Beranda">
    <div>
        <div class="mb-6 flex flex-row gap-3 items-center justify-between">
            <h2 class="text-xl font-bold text-graytitle dark:text-white">LAYANAN WARGAKU</h2>

            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                    </li>
                    <li class="font-medium text-primary">Layanan WargaKu</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="col-span-5 xl:col-span-3 mb-5">

        <div class="rounded-lg shadow-md bg-white dark:border-strokedark dark:bg-boxdark">

            {{-- SEARCH BAR --}}
            <div class="p-5">
                <div
                    class="flex px-4 py-3 rounded-md border-2 border-red-500 overflow-hidden max-w-md mx-auto font-[sans-serif]">
                    <input type="email" placeholder="Cari Layanan..." id="search-bar"
                        class="w-full outline-none bg-transparent text-gray-600 text-sm" />
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192.904 192.904" width="16px"
                        class="fill-gray-600">
                        <path
                            d="m190.707 180.101-47.078-47.077c11.702-14.072 18.752-32.142 18.752-51.831C162.381 36.423 125.959 0 81.191 0 36.422 0 0 36.423 0 81.193c0 44.767 36.422 81.187 81.191 81.187 19.688 0 37.759-7.049 51.831-18.751l47.079 47.078a7.474 7.474 0 0 0 5.303 2.197 7.498 7.498 0 0 0 5.303-12.803zM15 81.193C15 44.694 44.693 15 81.191 15c36.497 0 66.189 29.694 66.189 66.193 0 36.496-29.692 66.187-66.189 66.187C44.693 147.38 15 117.689 15 81.193z">
                        </path>
                    </svg>
                </div>
            </div>
            {{-- SEARCH BAR --}}
            {{-- Application Container --}}
            <div id="applications-container">

            </div>
            {{-- Application Container --}}

        </div>
        {{-- MODAL "GAMIS" --}}
        <dialog id="modal_gamis" class="modal modal-bottom sm:modal-middle" data-theme="cupcake">
            <div style="width: 350px; height: 250px" class="modal-box">
                <form method="dialog">
                    <div class="flex items-center justify-center mb-10">
                        <img class="w-8 mr-3 opacity-70" src="{{ url('images/icon/icon-info.svg') }}" alt="info">
                        <h3 class="font-normal text-2xl text-graytitle">Info</h3>
                    </div>
                    {{-- CONTENT --}}
                    <div class="items-center justify-center text-center ">
                        <h3 class="items-center justify-center mb-10 gamis-text" id="gamis-text"></span>Mohon tunggu beberapa saat.</h3>
                        <button
                            class="bg-primaryRed text-white rounded-lg shadow-md w-70 h-10 hover:opacity-80 mb-5">Tutup</button>
                    </div>

                </form>
            </div>
        </dialog>

        {{-- MODAL "PENGADUAN" --}}
        <dialog id="modal_pengaduan" class="modal modal-bottom sm:modal-middle" data-theme="cupcake">
            <div style="width: 400px; height: 330px pb-5" class="modal-box">
                <form method="dialog">
                    <div class="flex items-center justify-center mb-7">
                        <img class="w-8 mr-3 opacity-70" src="{{ url('images/icon/icon-info.svg') }}" alt="info">
                        <h3 class="font-normal text-2xl text-graytitle">Info</h3>
                    </div>
                    {{-- CONTENT --}}
                    <div class="items-center justify-center text-center mb-2">
                        <h3 class="items-center justify-center mb-7">Pastikan Anda memilih topik sesuai dengan
                            pengaduan agar pengaduan yang anda sampaikan dapat diterima oleh OPD (Organisasi
                            Perangkat Daerah) yang berwenang untuk menindaklanjuti pengaduan tersebut.</h3>
                        <button
                            class="bg-primaryRed text-white rounded-lg shadow-md w-70 h-10 hover:opacity-80">Tutup</button>
                    </div>
                </form>
            </div>
        </dialog>
    </div>

    <script>
        const modal_gamis = document.getElementById('modal_gamis');
        const modal_pengaduan = document.getElementById('modal_pengaduan');

        function openGamisModal(event) {
            event.preventDefault();
            modal_gamis.showModal();
            fetchGamis();
        }

        function openPengaduanModal(event) {
            event.preventDefault();
            modal_pengaduan.showModal();
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetchApplications();
        });

        const input = document.getElementById('search-bar');
        input.addEventListener('keyup', function(event) {
            let layanan = event.target.value;
            fetchApplications(layanan);
        });

        function fetchApplications(layanan = '') {
            const url = new URL('{{ route('dashboard.get.applications') }}');

            if (layanan) {
                url.searchParams.append('layanan', layanan);
            }

            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('applications-container').innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
        }

        function fetchGamis() {
            const url = new URL('{{ route('dashboard.cekGamis') }}');

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {

                    if (data && data.data) {
                        const statusMiskin = data.data.status_miskin ? 'Keluarga Miskin' : 'Non Keluarga Miskin';
                        const html = `NIK <strong>${data.data.nik}</strong> Termasuk <strong>${statusMiskin}</strong>.`;
                        document.getElementById('gamis-text').innerHTML = html;
                    } else {
                        document.getElementById('gamis-text').innerHTML =
                            'Data tidak ditemukan atau struktur data tidak sesuai.';
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    </script>
    </div>
</x-app-layout>
