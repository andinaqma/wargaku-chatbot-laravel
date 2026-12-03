<x-app-layout page="Panduan">

    @if($errors->any())
        <x-alert type="error" :messages="$errors->all()" bgColor="red" title="Gagal!" />
    @elseif(session()->has('error'))
        <x-alert type="error" :messages="session('error')" bgColor="red" title="Gagal!" />
    @elseif(session()->has('success'))
        <x-alert type="success" :messages="session('success')" bgColor="green" title="Berhasil!" />
    @endif
    <div>
        <div class="mb-6 flex flex-row gap-3 items-center justify-between">
            <h2 class="text-xl font-bold text-graytitle dark:text-white">LIST PANDUAN</h2>

            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                    </li>
                    <li class="font-medium text-primary">List Panduan</li>
                </ol>
            </nav>
        </div>

        <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">

        {{-- <div class="toast">
            <div class="alert alert-success z-10">
              <span>Message sent successfully.</span>
            </div>
          </div> --}}
          {{-- <div class="grid grid-cols-2 gap-4 py-4 px-4">
              <x-label for="category">Kategori Aplikasi</x-label>
              <x-dropdowns :options="['United States', 'Canada', 'France', 'Germany']" selected="Canada" label="Silahkan Pilih Kategori Aplikasi" for="category" id="category"/>
              <x-label for="visibility">Visibility</x-label>
              <x-dropdowns for="visibility" id="visibility"/>
              <x-label for="status">Status</x-label>
              <x-dropdowns for="status" id="status"/>
          </div> --}}
        <div>
            <livewire:PanduanTable />
        </div>
    </div>
    </div>
</x-app-layout>

