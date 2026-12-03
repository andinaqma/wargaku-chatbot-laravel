<button
    onclick="{{ $modalId }}.showModal()"
    class="bg-regal-blue cursor-pointer text-white px-3 py-2 m-1 rounded text-sm"
    title="Reset Password Default SurabayaMakmur@2025"
    data-bs-toggle="tooltip">
    <i class="fa-solid fa-recycle"></i>
</button>

<x-modal-component title={{$title}} modalId={{$modalId}}>
<div class="p-4">
    <p class="text-lg mt-3">Apakah anda ingin reset password user <b>{{$user->email}}</b>?</p>
    <p class="text-sm text-danger">Password defaultnya adalah <b>SurabayaMakmur@2025</b></p>
    <form class="w-full max-w-full" action="{{route('dashboard.admin.users.reset-password', ['id' => $user->id])}}" method="POST">
        @csrf
        <div class="flex flex-wrap mb-2 justify-end">
            <button class="text-gray border-2 border-gray-300 font-bold py-2 px-4 rounded-full mr-2"
                    type="button">
                Batal
            </button>
            <button class="flex w-full justify-center rounded bg-primary p-3 font-medium text-gray hover:bg-opacity-90" type="submit">
                Ya
            </button>
        </div>
    </form>
</div>

</x-modal-component>
