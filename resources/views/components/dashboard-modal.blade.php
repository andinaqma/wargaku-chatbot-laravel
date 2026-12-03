<style>
    [x-cloak] { display: none !important; }
</style>

<div x-data="{ open: {{ session('showModal') ? 'true' : 'false' }} }">
    <div x-show="open"
            x-cloak
            @click.self="open = false"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[99999]">

        <div class="relative bg-white p-5 rounded-lg w-full max-w-md shadow-2xl">

            <!-- Close X -->
            <button @click="open = false"
                class="absolute top-3 right-3 text-gray-400 hover:text-red-600 text-2xl font-bold leading-none">
                &times;
            </button>

            <h2 class="text-xl font-bold mb-2 text-danger">Pemberitahuan</h2>
            <p>Sehubungan dengan Maintenance Server hari ini mulai <b>16.00 s.d 23.30 WIB</b>, Aplikasi untuk sementara tidak bisa diakses. Mohon maaf atas ketidaknyamanan ini. Terima kasih.</p>

        </div>
    </div>
</div>

