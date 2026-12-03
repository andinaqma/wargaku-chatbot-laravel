<x-app-layout page="Calendar">
    <div class="mb-6 flex flex-row gap-3 items-center justify-between">
        <h2 class="text-xl font-bold text-graytitle dark:text-white">Kalendar Kegiatan</h2>

        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                </li>
                <li class="font-medium text-primary">Kalendar Kegiatan</li>
            </ol>
        </nav>
    </div>
    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        {{-- CALENDAR COMPONENT --}}
        {{-- <livewire:calendar-event /> --}}
        <div class="calendar" id="calendar"></div>
    </div>


    <!-- Main modal -->
    <div id="static-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-2xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white" id="modal-title">
                        Static modal
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="static-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4">
                    <img src="" alt="" id="modal-image">
                    <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400" id="modal-description">
                        The European Union’s General Data Protection Regulation (G.D.P.R.) goes into effect on May 25
                        and is meant to ensure a common set of data rights in the European Union. It requires
                        organizations to notify users as soon as possible of high-risk data breaches that could
                        personally affect them.
                    </p>
                </div>
                <!-- Modal footer -->
                <div class="flex items-center p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                    <a data-modal-hide="static-modal" type="button" id="modal-button-detail" href=""
                       target="_blank" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Event Details</a>
                    <button data-modal-hide="static-modal" type="button"
                        class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">Close</button>
                </div>
            </div>
        </div>
    </div>
    <button data-modal-target="static-modal" data-modal-toggle="static-modal"
        class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 invisible"
        type="button">
        Toggle modal
    </button>

    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const calendarEl = document.getElementById('calendar');
                const url = "{{ route('dashboard.admin.calendar.fetch-event') }}";

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    events: url,
                    eventClick: function(info) {
                        console.log('Event Clicked:', info.event.title);

                        // Mengambil data dari event yang diklik
                        const title = info.event.title || 'No Title';
                        const description = info.event.extendedProps.description || 'No Description';
                        const image = info.event.extendedProps.thumbnail || '';
                        const link = info.event.extendedProps.link_detail || '';
                        updateModal(title, description, image,link);

                        showModal();
                        // Update modal dengan data event
                    },
                });

                calendar.render();
            })
        </script>
        <script>
            function updateModal(title, description, image,link) {
                document.getElementById('modal-title').innerText = title;
                document.getElementById('modal-description').innerText = description;
                document.getElementById('modal-button-detail').href = link;
                const modalImageEl = document.getElementById('modal-image');
                if (image) {
                    modalImageEl.src = image;
                    modalImageEl.style.display = 'block';
                } else {
                    modalImageEl.style.display = 'none';
                }
            }

            function showModal() {
                const modal = document.getElementById('static-modal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                // Memberi jeda sedikit agar CSS transition bisa bekerja
                setTimeout(() => {
                    modal.classList.add('show-modal');
                }, 10);
            }

            function hideModal() {
                const modal = document.getElementById('static-modal');

                // Menghapus kelas animasi secara bertahap
                modal.classList.remove('show-modal');

                // Setelah animasi selesai, baru mengubah kembali ke hidden
                setTimeout(() => {
                    modal.classList.remove('flex');
                    modal.classList.add('hidden');
                }, 300); // Sesuaikan dengan durasi animasi CSS (0.3s)
            }

            // Menambahkan event listener pada tombol yang memiliki atribut data-modal-hide
            document.querySelectorAll('[data-modal-hide="static-modal"]').forEach(button => {
                button.addEventListener('click', hideModal);
            });
        </script>
    @endpush
</x-app-layout>
