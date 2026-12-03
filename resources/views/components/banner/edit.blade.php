<x-edit-button modalId="{{ $modalId }}" />

<x-modal-component title="{{ $title }}" modalId="{{ $modalId }}">
    <div x-data="bannerForm">
        <form action="{{ route('dashboard.admin.banner.update', ['banner' => $banner->id]) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="p-3">
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Judul<span class="text-meta-1">*</span>
                    </label>
                    <input type="text" name="title" required value="{{ $banner->title ?? old('title') }}"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
                </div>
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Warna Judul<span class="text-meta-1">*</span>
                    </label>
                    {{-- input color --}}
                    <input type="color" name="title_color" class="p-1 h-10 w-100 block bg-transparent border border-gray-200 cursor-pointer rounded-lg disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700" id="hs-color-input" value="{{ $banner->title_color ?? old('title_color') }}" title="Choose your color">

                </div>
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Headline<span class="text-meta-1">*</span>
                    </label>
                    <input type="text" name="headline" required value="{{ $banner->headline ?? old('title') }}"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
                </div>
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Banner Image<span class="text-meta-1">*</span>
                    </label>
                    <input type="file" id="imageInput" name="image" accept="image/*"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 mb-2 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />

                    <!-- Preview Image -->
                    <img id="imagePreview" src="{{ asset('storage/' . $banner->image) }}" alt="Preview Image"
                        style="display:{{ $banner->image ? 'block' : 'none' }}; width: 100%; height: auto; margin-bottom: 2rem;" />
                </div>
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Link Banner<span class="text-meta-1">*</span>
                    </label>
                    <input type="text" name="link" required value="{{ $banner->link ?? old('link') }}"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
                </div>
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Status<span class="text-meta-1">*</span>
                    </label>
                   <select name="is_active" required
                       class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                       <option value="" disabled selected> - Pilih -</option>
                       <option value="1" {{ $banner->is_active ? 'selected' : '' }}>Aktif</option>
                       <option value="0" {{ !$banner->is_active ? 'selected' : '' }}>Non Aktif</option>
                   </select>
                </div>
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Deskripsi Banner<span class="text-meta-1">*</span>
                    </label>
                    <textarea id="description" rows="4" name="description"
                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        placeholder="Ketik deskripsi banner disini ...">{{ $banner->description ?? old('description') }}</textarea>

                </div>
                <button
                    class="flex w-full justify-center rounded bg-success p-3 font-medium text-gray hover:bg-opacity-90">
                    Edit
                </button>
            </div>
        </form>
    </div>
</x-modal-component>
@php
    $modalIdCounter = 'modal_edit_' . $banner->id;
@endphp

@if ($modalId == $modalIdCounter)
    @push('js')
        <script>
            // ! definisikan Alpine component
            document.addEventListener('alpine:init', () => {
                Alpine.data('bannerForm', () => ({
                    init() {
                        this.initializeFormHandlers();

                        // ? Set up MutationObserver untuk memantau perubahan DOM
                        const observer = new MutationObserver((mutations) => {
                            this.initializeFormHandlers();
                        });

                        observer.observe(document.body, {
                            childList: true,
                            subtree: true
                        });
                    },

                    initializeFormHandlers() {
                        // ? Image Preview Handler
                        document.querySelectorAll('[id^="imageInput-"]').forEach(input => {
                            const id = input.id.split('-')[1];
                            const preview = document.getElementById('imagePreview-' + id);

                            input.onchange = function() {
                                if (this.files && this.files[0]) {
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        preview.src = e.target.result;
                                        preview.style.display = 'block';
                                    };
                                    reader.readAsDataURL(this.files[0]);
                                }
                            };
                        });

                        // ? Slug Handler
                        document.querySelectorAll('[id^="nameInput-"]').forEach(input => {
                            const id = input.id.split('-')[1];
                            const slugInput = document.getElementById('slugInput-' + id);

                            input.onkeyup = function() {
                                slugInput.value = this.value
                                    .toLowerCase()
                                    .replace(/[^a-z0-9]+/g, '-')
                                    .replace(/^-+|-+$/g, '');
                            };
                        });
                    }
                }));
            });
        </script>
    @endpush
@endif
