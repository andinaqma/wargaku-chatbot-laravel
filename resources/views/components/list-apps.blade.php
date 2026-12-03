<div>
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
    @php
        $applicationsFound = false; // Flag untuk mengecek apakah ada aplikasi yang ditemukan
    @endphp

    @foreach ($applicationCategories as $category)
        @if ($category->applications->isNotEmpty())
            @php $applicationsFound = true; @endphp
            <div class="p-5">
                <div class="flex">
                    <i class="pl-2 pb-3 pt-1 pr-2 w-10 opacity-80">
                        {!! file_exists(public_path('images/icon/' . $category->name . '.svg'))
                            ? file_get_contents(public_path('images/icon/' . $category->name . '.svg'))
                            : '' !!}
                    </i>
                    <h3 class="font-medium text-2xl mb-5 text-graytitle dark:text-white">{{ $category->name }}
                    </h3>
                </div>
                <div class="grid grid-cols-1 gap-15 sm:grid-cols-2 md:grid-cols-3 pb-20">
                    {{-- Subcategories --}}
                    @foreach ($category->applications as $appValue)
                        <a href="{{ $appValue->auth_url }}"
                            class="flex flex-col items-center justify-center bg-white shadow-md rounded-md transition ease-in-out delay-100 hover:scale-105 duration-300"
                            style="background-color: {{ $category->bg_color }}"
                            @if ($appValue->name === 'Cek Gamis') onclick="openGamisModal(event)"
            @elseif ($appValue->name === 'Media Center') onclick="openPengaduanModal(event)"
            @else target="_blank" @endif>
                            {{-- Subcategory image --}}
                            <img class="max-h-48 translate-y-7 animate-fade-up" src="{{ $appValue->image }}"
                                alt="subcategory" />
                            {{-- Subcategory title --}}
                            <div
                                class="text-lg w-50 text-center font-medium bg-primaryRed text-white p-3 rounded-md shadow-md translate-y-7 hover:opacity-90 mb-3">
                                {{ $appValue->name }}
                            </div>
                            <div class="h-28 p-5 mt-5 overflow-hidden">
                                <p
                                    class="text-sm w-full h-full leading-relaxed text-center overflow-y-scroll scrollable-content">
                                    {{ $appValue->description }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach

    @if (!$applicationsFound)
        <div class="p-5 text-center">
            <h3 class="text-lg font-semibold text-black">Tidak ada layanan.</h3>
        </div>
    @endif
</div>
