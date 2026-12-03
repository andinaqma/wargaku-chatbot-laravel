<x-edit-button modalId="{{$modalId}}" />

<x-modal-component title="{{$title}}" modalId="{{$modalId}}">
    <div x-data="applicationForm">
        <form action="{{ route('dashboard.admin.application.update', ['application' => $application->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
			{{-- @if ($application->id == 13)
				@dd($application, $application->iframe ? 'checked' : '' )
			@endif --}}
            <div class="p-3">
                {{-- Name --}}
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Nama<span class="text-meta-1">*</span>
                    </label>
                    <input type="text" id="nameInput-{{ $application->id }}" name="name" required value="{{ $application->name ?? old('name') }}"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
                </div>

                {{-- Slug --}}
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Slug<span class="text-meta-1">*</span>
                    </label>
                    <input type="text" id="slugInput-{{ $application->id }}" name="slug" required readonly value="{{ $application->slug ?? old('slug') }}"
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
                        <option value="{{ $cat->id }}" {{ $application->application_categories_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Image
                    </label>
                    <input type="file" id="imageInput-{{ $application->id }}" name="image"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 mb-2 py-2
            font-normal text-black outline-none transition focus:border-primary active:border-primary
            disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input
            dark:text-white dark:focus:border-primary" />

                    <!-- Preview Image -->
                    <img id="imagePreview-{{ $application->id }}" src="" alt="Preview Image"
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
                        <option value="{{ $oauthClient->id }}" {{ $application->oauth_clients_id == $oauthClient->id ? 'selected' : '' }}>{{ $oauthClient->name }} - {{ $oauthClient->redirect }}</option>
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
                        <option value="public" {{ $application->visibility == 'public' ? 'selected' : '' }}>Public</option>
                        <option value="private" {{ $application->visibility == 'private' ? 'selected' : '' }}>Private</option>
                    </select>
                </div>

                {{-- Auth URL --}}
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Auth URL
                    </label>
                    <input type="text" name="auth_url" value="{{ $application->auth_url }}"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2
                        font-normal text-black outline-none transition focus:border-primary active:border-primary
                        disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary" />
                </div>

                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Home URL
                    </label>
                    <input type="text" name="home_url" value="{{ $application->home_url }}"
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
                        <option value="Active" {{ $application->status == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ $application->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="Maintenance" {{ $application->status == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

				 {{-- Iframe --}}
				 <div class="mb-7">
				 
					<input {{ $application->iframe ? 'checked' : '' }} id="checkbox-1" name="iframe" type="checkbox" value="t" class="w-4 h-4 text-red-600 bg-red-100 border-red-300 rounded focus:ring-red-500 dark:focus:ring-red-600 dark:ring-offset-red-800 dark:focus:ring-offset-red-800 focus:ring-2 dark:bg-red-700 dark:border-red-600" >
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
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                    {{ $application->description }}
                    </textarea>
                </div>

                <button class="flex w-full justify-center rounded bg-success p-3 font-medium text-gray hover:bg-opacity-90">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-modal-component>

@php
$modalIdCounter = 'modal_edit_' . $application->id;
@endphp

@if ($modalId == $modalIdCounter)
@push('js')
<script>
    // ! definisikan Alpine component
    document.addEventListener('alpine:init', () => {
        Alpine.data('applicationForm', () => ({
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
