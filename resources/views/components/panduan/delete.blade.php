@php
    $modalId = 'delete-panduan-' . $panduan->id_m_panduan;
@endphp

<x-delete-button-new modalId="{{ $modalId }}" />

<x-modal-component-new title="Hapus Panduan" modalId="{{ $modalId }}">
    <div class="p-4">
        <p class="text-lg mt-4 text-center">Apakah anda ingin menghapus panduan  <br><b>{{ $panduan->nama_panduan }}</b>?</p>
        <form class="w-full max-w-full" action="{{ route('dashboard.admin.panduan.destroy', ['panduan' => $panduan->id_m_panduan]) }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex flex-wrap mb-2 justify-end">
                <button
                    type="button"
                    @click="open = false"
                    class="text-gray border-2 border-gray-300 font-bold py-2 px-4 rounded-full mr-2"
                >
                    Batal
                </button>
                <button class="flex w-full justify-center rounded bg-danger p-3 font-medium text-gray hover:bg-opacity-90"  type="submit">
                    Ya
                </button>
            </div>
        </form>
    </div>
</x-modal-component-new>
