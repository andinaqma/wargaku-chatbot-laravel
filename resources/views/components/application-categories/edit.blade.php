<x-edit-button modalId="{{ $modalId }}" />

<x-modal-component title="Edit Kategori Aplikasi" modalId="{{ $modalId }}">
    <form action="{{ route('dashboard.admin.application-categories.update', ['application_category' => $kategori_aplikasi->id]) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="p-3">
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Judul<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="name" required value="{{ $kategori_aplikasi->name }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            {{-- Icon --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Icon<span class="text-meta-1">*</span>
                </label>

                <input type="file" name="image" id="image" accept="image/*"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            {{-- Show Image --}}
            <div class="mb-3">
                @php
                    // Strip unwanted prefix from the stored path
                    $iconPath = str_replace(
                        [ url('/') . '/storage/icon/',  url('/') . '/storage/'],
                        '',
                        $kategori_aplikasi->icon,
                    );

                    // Get the base URL of the application
                    $baseUrl = url('/storage/' . $iconPath);
                @endphp
                <img src="{{ $kategori_aplikasi->icon }}" id="show" alt="Current Image" class="w-32 h-32 object-cover mb-2" />
            </div>

            {{-- Warna: color picker native + hex + preset swatch --}}
            @include('components.application-categories.color-picker', [
                'modalId' => $modalId,
                'value' => old('bg_color', $kategori_aplikasi->bg_color),
            ])

            <button class="flex w-full justify-center rounded bg-success p-3 font-medium text-gray hover:bg-opacity-90">
                Simpan
            </button>
        </div>
    </form>
</x-modal-component>

@push('js')
    <script>
        $(document).ready(function() {
            $('#image').change(function() {
                let reader = new FileReader();
                reader.onload = (e) => {
                    $('#show').attr('src', e.target.result).css('display', 'block');
                }
                reader.readAsDataURL(this.files[0]);
            });
        });
    </script>
@endpush