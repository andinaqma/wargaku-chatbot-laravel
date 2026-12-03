@props(['title', 'modalId'])

<div
    x-data="{ open: false }"
    x-show="open"
    @open-modal.window="if($event.detail === '{{ $modalId }}') open = true"
    @close-modal.window="if($event.detail === '{{ $modalId }}') open = false"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
>
    {{-- <dialog class="modal modal-bottom sm:modal-middle" data-theme="cupcake"> --}}
        <div style="max-width: 52rem" class="modal-box w-full">
            <form>
                {{-- <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button> --}}
                <button type="button" @click="open = false" class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
            </form>
            <h3 class="font-bold text-lg">{{$title}}</h3>
            {{$slot}}
        </div>
    {{-- </dialog> --}}
</div>
