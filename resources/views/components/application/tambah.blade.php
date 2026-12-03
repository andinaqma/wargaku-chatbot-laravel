<x-add-button modalId="{{ $modalId }}" />

<x-modal-component title="Tambah Aplikasi" modalId="{{ $modalId }}">
    <form action="{{ route('dashboard.admin.application.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="p-3">
            {{-- Name --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Nama<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="name" required value="{{ old('name') ?? '' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            {{-- Slug --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Slug<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="slug" required readonly value="{{ old('slug') ?? '' }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            {{-- Kategori Aplikasi --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Kategori Aplikasi<span class="text-meta-1">*</span>
                </label>
                <select name="application_categories_id" required
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                    <option value=""> - Pilih - </option>
                    @foreach ($applicationCategories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Image --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Image<span class="text-meta-1">*</span>
                </label>
                <input type="file" id="imageInput" name="image" required accept="image/*"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 mb-2 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />

                <!-- Preview Image -->
                <img id="imagePreview" src="" alt="Preview Image"
                    style="display:none; width: 100%; height: auto; margin-bottom: 2rem;" />
            </div>

            {{-- Oauth Client --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Oauth Client
                </label>
                <select name="oauth_clients_id"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                    <option value=""> - Pilih - </option>
                    @foreach ($oauthClients as $oauthClient)
                    <option value="{{ $oauthClient->id }}" {{ old('oauth_clients_id') == $oauthClient->id ? 'selected' : '' }}>{{ $oauthClient->name }} - {{ $oauthClient->redirect }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Visibility --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Visibility<span class="text-meta-1">*</span>
                </label>
                <select name="visibility" required
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                    <option value="" disabled selected> - Pilih -</option>
                    <option value="public" {{ old('visibility') == 'public' ? 'selected' : '' }}>Public</option>
                    <option value="private" {{ old('visibility') == 'private' ? 'selected' : '' }}>Private</option>
                </select>
            </div>

            {{-- Auth URL --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Auth URL
                </label>
                <input type="text" name="auth_url"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2
                    font-normal text-black outline-none transition focus:border-primary active:border-primary
                    disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>

            {{-- home url--}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Home URL
                </label>
                <input type="text" name="home_url"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2
                    font-normal text-black outline-none transition focus:border-primary active:border-primary
                    disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div>
            <!-- <div id="auth_url" class="mb-3 hidden">

            </div> -->

            {{-- Auth Method --}}
            <!-- <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Auth Method<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="auth_method" required
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div> -->

            {{-- Auth Parameter --}}
            <!-- <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Auth Parameter<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="auth_parameter" required
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
            </div> -->

            {{-- Status --}}
            <div class="mb-7">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Status<span class="text-meta-1">*</span>
                </label>
                <select name="status" required
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                    <option value="" disabled selected> - Pilih - </option>`
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>

			 {{-- Iframe --}}
			 <div class="mb-7">
				 
				 <input {{  old('iframe') ? 'checked' : '' }} id="checkbox-1" name="iframe" type="checkbox" value="1" class="w-4 h-4 text-red-600 bg-red-100 border-red-300 rounded focus:ring-red-500 dark:focus:ring-red-600 dark:ring-offset-red-800 dark:focus:ring-offset-red-800 focus:ring-2 dark:bg-red-700 dark:border-red-600">
				 <label for="checkbox-1" class="mb-3 text-sm font-medium text-black dark:text-white">
					Iframe<span class="text-meta-1">*</span>
				</label>
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Deskripsi
                </label>
                <textarea name="description" rows="5"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"></textarea>
            </div>

            <button class="flex w-full justify-center rounded bg-success p-3 font-medium text-gray hover:bg-opacity-90">
                Simpan
            </button>
        </div>
    </form>
</x-modal-component>

@push('js')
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

    document.querySelector('input[name="name"]').addEventListener('input', function() {
        const nameInput = this.value;
        const slugInput = document.querySelector('input[name="slug"]');
        const slug = nameInput
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-') // Replace non-alphanumeric characters with dashes
            .replace(/^-+|-+$/g, ''); // Remove leading and trailing dashes
        slugInput.value = slug;
    });

    // document.querySelector('select[name="visibility"]').addEventListener('change', function() {
    //     const authUrlDiv = document.getElementById('auth_url');
    //     if (this.value === 'private') {
    //         authUrlDiv.innerHTML = `
    //             <label class="mb-3 block text-sm font-medium text-black dark:text-white">
    //                 Auth URL
    //             </label>
    //             <input type="text" name="auth_url"
    //                 class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2
    //                 font-normal text-black outline-none transition focus:border-primary active:border-primary
    //                 disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
    //         `;
    //         authUrlDiv.classList.remove('hidden');
    //     } else {
    //         authUrlDiv.innerHTML = '';
    //         authUrlDiv.classList.add('hidden');
    //     }
    // });
</script>
@endpush
