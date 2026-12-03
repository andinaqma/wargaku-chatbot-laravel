@props(['modalId'])

{{-- <button
    type="button"
    onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: '{{ $modalId }}' }))"
    class="text-red-600 hover:text-red-800">
    Hapus
</button> --}}

<button onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: '{{ $modalId }}' }))"
    class="bg-danger cursor-pointer text-white px-3 py-2 m-1 rounded text-sm"
    title="Hapus Data"
    data-bs-toggle="tooltip">
    <i class="fa-solid fa-trash fa-white"></i>
</button>

