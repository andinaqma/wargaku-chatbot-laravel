<x-edit-button modalId="{{$modalId}}" />

<x-modal-component title="{{$title}}" modalId="{{$modalId}}">
    <div x-data="panduanForm">
        <form action="{{ route('dashboard.admin.panduan.update', ['panduan' => $panduan->id_m_panduan]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="p-3">
                {{-- Nama Panduan --}}
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Nama Panduan<span class="text-meta-1">*</span>
                    </label>
                    <input type="text" id="nameInput-{{ $panduan->id_m_panduan }}" name="nama_panduan" required value="{{ $panduan->nama_panduan ?? old('nama_panduan') }}"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black dark:text-white dark:border-form-strokedark dark:bg-form-input" />
                </div>

                {{-- Peruntukan Halaman --}}
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        Peruntukan Halaman<span class="text-meta-1">*</span>
                    </label>
                    <input type="text" name="peruntukan_halaman" required value="{{ $panduan->peruntukan_halaman ?? old('peruntukan_halaman') }}"
                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 font-normal text-black dark:text-white dark:border-form-strokedark dark:bg-form-input" />
                </div>

                {{-- File --}}
                <div class="mb-3">
                    <label class="mb-3 block text-sm font-medium text-black dark:text-white">
                        File (PDF)
                    </label>
                    <input type="file" name="file" accept=".pdf" class="w-full rounded border-[1.5px] border-stroke bg-transparent px-3 py-2 text-black dark:text-white dark:border-form-strokedark dark:bg-form-input">
                    @if ($panduan->lokasi_file)
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">File saat ini:
                            <a href="{{ asset( $panduan->lokasi_file) }}" target="_blank" class="text-primary underline">Lihat File</a>
                        </p>
                    @endif
                </div>

                <button class="flex w-full justify-center rounded bg-success p-3 font-medium text-white hover:bg-opacity-90">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-modal-component>

@php
$modalIdCounter = 'modal_edit_' . $panduan->id_m_panduan;
@endphp

@if ($modalId == $modalIdCounter)
@push('js')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('panduanForm', () => ({
            init() {
                this.slugHandler();
            },
            slugHandler() {
                const nameInput = document.getElementById('nameInput-{{ $panduan->id_m_panduan }}');
                // Slug optional, disable if not used
            }
        }));
    });
</script>
@endpush
@endif
