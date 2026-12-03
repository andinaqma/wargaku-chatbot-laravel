<x-add-button modalId="{{ $modalId }}" />

<x-modal-component title="Tambah Kategori Aplikasi" modalId="{{ $modalId }}">
    <form action="{{ route('dashboard.admin.application-categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="p-3">
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Judul<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="name" required
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            {{-- Icon --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Icon<span class="text-meta-1">*</span>
                </label>

                <input type="file" id="imageInput" name="image" required accept="image/*"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 mb-2 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />

                <!-- Preview Image -->
                <img id="imagePreview" src="" alt="Preview Image"
                    style="display:none; width: 100%; height: auto; margin-bottom: 2rem;" />
            </div>

            {{-- Warna: color picker native + hex + preset swatch --}}
            @include('components.application-categories.color-picker', [
                'modalId' => $modalId,
                'value' => old('bg_color', ''),
            ])

            <button class="flex w-full justify-center rounded bg-success p-3 font-medium text-gray hover:bg-opacity-90">
                Tambah
            </button>
        </div>
    </form>
</x-modal-component>

<script>
    document.getElementById('imageInput').addEventListener('change', function(event) {
        const imagePreview = document.getElementById('imagePreview');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.src = '';
            imagePreview.style.display = 'none';
        }
    });
</script>