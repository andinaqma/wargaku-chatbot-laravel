<x-app-layout page="Monitoring Respon">
    <div class="mb-6 flex flex-row gap-3 items-center justify-between">
        <div class="flex items-center justify-center">
            <h2 class="text-xl font-bold text-graytitle dark:text-white">Monitoring Respon Warga </h2>
            {{-- <span
                class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 ms-2 text-xl font-medium text-red-700 ring-1 ring-red-600/10 ring-inset">325</span> --}}
        </div>

        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                </li>
                <li class="font-medium text-primary">Monitoring Respon</li>
            </ol>
        </nav>
    </div>


    <div class="w-full py-4 px-8 mb-3 bg-white dark:bg-black shadow-xl rounded-lg">
        <livewire:respon-warga-table />

        <div class="mt-5 p-3 border-t border-gray-200 dark:border-gray-700">
            <h4 class="font-semibold text-md mb-2 text-gray-800 dark:text-gray-200">Keterangan Penilaian:</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="bg-green-50 dark:bg-green-900/20 p-2 rounded-md border-l-4 border-green-500">
                    <span class="font-medium">1</span>: Baik Sekali
                </div>
                <div class="bg-blue-50 dark:bg-blue-900/20 p-2 rounded-md border-l-4 border-blue-500">
                    <span class="font-medium">>0.51 dan <1</span>: Baik
                </div>
                <div class="bg-yellow-50 dark:bg-yellow-900/20 p-2 rounded-md border-l-4 border-yellow-500">
                    <span class="font-medium"><0.5</span>: Kurang Baik
                </div>
                <div class="bg-red-50 dark:bg-red-900/20 p-2 rounded-md border-l-4 border-red-500">
                    <span class="font-medium">0</span>: Tidak Baik
                </div>
            </div>
        </div>
    </div>


    @push('js')
        <script>
            $(document).ready(function() {
                $('[data-accordion-target]').on('click', function() {
                    const targetId = $(this).data('accordion-target');
                    const $targetElement = $(targetId);
                    if (!$targetElement.length) return;
                    const isHidden = $targetElement.hasClass('hidden');
                    $targetElement.toggleClass('hidden');
                    $(this).attr('aria-expanded', isHidden);
                    const $arrowIcon = $(this).find('svg.w-4.h-4');
                    if ($arrowIcon.length) {
                        $arrowIcon.toggleClass('rotate-180', isHidden);
                    }
                });
            });
        </script>
    @endpush

</x-app-layout>
