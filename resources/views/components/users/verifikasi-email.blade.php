<button
    type="button"
    onclick="{{ $modalId }}.showModal()"
    class="bg-regal-navy cursor-pointer text-white px-3 py-2 m-1 rounded text-sm d-inline-flex align-items-center justify-content-center"
    title="Verifikasi Email"
    data-bs-toggle="tooltip"
    data-bs-placement="top">

    <img 
        src="{{ asset('images/icon/mail.png') }}" 
        alt="Verifikasi Email"
        style="width:20px; height:20px;"
    >
</button>

<x-modal-component title={{$title}} modalId={{$modalId}}>
<div class="p-4">
    <p class="text-lg mt-4">Apakah Anda yakin ingin verifikasi email <b>{{$email}}</b>?</p>
    <form class="w-full max-w-full" action="{{route('dashboard.admin.cek-user.verifikasi-email', $rowId)}}" method="POST">
        @csrf
        <div class="flex flex-wrap mb-2 justify-end">
            <button class="text-gray border-2 border-gray-300 font-bold py-2 px-4 rounded-full mr-2"
                    type="button">
                Batal
            </button>
            <button class="flex w-full justify-center rounded bg-success p-3 font-medium text-gray hover:bg-opacity-90" type="submit">
                Ya, Verifikasi Email
            </button>
        </div>
    </form>
</div>

</x-modal-component>
