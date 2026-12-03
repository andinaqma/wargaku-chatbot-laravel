<x-add-button modalId="{{ $modalId }}" />

<x-modal-component title="Tambah Panduan" modalId="{{ $modalId }}">
    <form action="{{ route('dashboard.admin.panduan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="p-3">

            {{-- Nama Panduan --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Nama Panduan<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="nama_panduan" required value="{{ old('nama_panduan') }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white" />
            </div>

            {{-- Peruntukan Halaman --}}
            {{-- <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Peruntukan Halaman<span class="text-meta-1">*</span>
                </label>
                <input type="text" name="peruntukan_halaman" required value="{{ old('peruntukan_halaman') }}"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white" />
            </div> --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    Peruntukan Halaman<span class="text-meta-1">*</span>
                </label>
                <select name="peruntukan_halaman" required
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black outline-none transition focus:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white">
                    <option value="">-- Pilih --</option>
                    <option value="BO" {{ old('peruntukan_halaman') == 'BO' ? 'selected' : '' }}>BO</option>
                    <option value="FO" {{ old('peruntukan_halaman') == 'FO' ? 'selected' : '' }}>FO</option>
                    {{-- <option value="BO / FO" {{ old('peruntukan_halaman') == 'BO / FO' ? 'selected' : '' }}>BO / FO</option> --}}
                </select>
            </div>

            {{-- Lokasi File --}}
            <div class="mb-3">
                <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                    File Panduan (PDF)<span class="text-meta-1">*</span>
                    <br><small class="text-red-500">Maksimal 2MB</small>
                </label>
                <input type="file" name="lokasi_file" required accept=".pdf"
                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 mb-2 py-2 font-normal text-black outline-none transition focus:border-primary dark:border-form-strokedark dark:bg-form-input dark:text-white" />
            </div>

            <button class="flex w-full justify-center rounded bg-success p-3 font-medium text-gray hover:bg-opacity-90">
                Simpan
            </button>
        </div>
    </form>
</x-modal-component>
