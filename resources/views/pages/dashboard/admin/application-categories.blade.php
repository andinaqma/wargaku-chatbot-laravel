<x-app-layout page="Daftar Kategori">
    @if($errors->any())
        <x-alert type="error" :messages="$errors->all()" bgColor="red" title="Gagal!" />
    @elseif(session()->has('success'))
        <x-alert type="success" :messages="session('success')" bgColor="green" title="Berhasil!" />
    @endif

    <div class="mb-6 flex flex-row gap-3 items-center justify-between">
        <h2 class="text-xl font-bold text-graytitle dark:text-white">Daftar Kategori</h2>

        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                </li>
                <li class="font-medium text-primary">Daftar Kategori</li>
            </ol>
        </nav>

    </div>

    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">

        {{-- <div class="toast">
            <div class="alert alert-success z-10">
              <span>Message sent successfully.</span>
            </div>
          </div> --}}

        <div>
            <livewire:application-category-table />
        </div>
    </div>
</x-app-layout>
