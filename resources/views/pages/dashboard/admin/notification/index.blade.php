<x-app-layout page="Infomasi">
    @if ($errors->any())
        <x-alert type="error" :messages="$errors->all()" bgColor="red" title="Gagal!" />
    @elseif(session()->has('success'))
        <x-alert type="success" :messages="session('success')" bgColor="green" title="Berhasil!" />
    @endif

    <div x-data="{ showCreate: false, editId: null }">

        <div class="mb-6 flex flex-row gap-3 items-center justify-between">
            <h2 class="text-xl font-bold text-graytitle dark:text-white">INFORMASI</h2>

            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                    </li>
                    <li class="font-medium text-primary">Informasi</li>
                </ol>
            </nav>
        </div>

        <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
            <div class="flex flex-col gap-1 mb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-graytitle dark:text-white">Daftar Informasi</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Notifikasi yang berstatus Aktif akan tampil sebagai popup di halaman beranda dan di dropdown
                        lonceng pada navigasi.
                    </p>
                </div>

                <button type="button" @click="showCreate = true"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                    Tambah Notifikasi
                </button>
            </div>

            @if ($notifications->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">No</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Pesan</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Status</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($notifications as $index => $notif)
                                <tr>
                                    <td class="px-3 py-3 text-gray-500 dark:text-gray-300">{{ $index + 1 }}</td>
                                    <td class="px-3 py-3 text-graytitle dark:text-white max-w-md">{{ $notif->message }}</td>
                                    <td class="px-3 py-3">
                                        @if ($notif->is_active)
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-3">
                                            <button type="button" @click="editId = {{ $notif->id }}"
                                                class="text-primary font-semibold hover:underline">
                                                Edit
                                            </button>

                                            <form method="POST"
                                                action="{{ route('dashboard.admin.notifications.destroy', $notif->id) }}"
                                                onsubmit="return openWargakuDeleteModal(this, 'notifikasi', @js(Str::limit($notif->message, 30)))">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="text-red-600 dark:text-red-400 font-semibold hover:underline">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-3xl mb-2">🔔</div>
                    <div class="font-semibold text-graytitle dark:text-white">Belum ada notifikasi</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        Klik "Tambah Notifikasi" untuk membuat notifikasi baru.
                    </div>
                </div>
            @endif
        </div>

        {{-- ===== MODAL: TAMBAH ===== --}}
        <div x-show="showCreate" x-transition x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
            @keydown.escape.window="showCreate = false">
            <div @click.outside="showCreate = false" class="w-full max-w-md rounded-lg bg-white dark:bg-gray-900 shadow-xl">
                <form method="POST" action="{{ route('dashboard.admin.notifications.store') }}">
                    @csrf
                    <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 px-5 py-4">
                        <h5 class="text-base font-semibold text-graytitle dark:text-white">Tambah Notifikasi</h5>
                        <button type="button" @click="showCreate = false" class="text-gray-400 hover:text-gray-600" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="px-5 py-4">
                        <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Pesan</label>
                        <textarea name="message" rows="3" required
                            placeholder="Contoh: Dirgahayu Indonesia ke-81, semoga berkibar!"
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm p-2">{{ old('message') }}</textarea>

                        <div class="mt-3 flex items-center gap-2">
                            <input type="checkbox" name="is_active" id="is_active_new" value="1" checked>
                            <label for="is_active_new" class="text-sm text-gray-600 dark:text-gray-300">Aktifkan notifikasi ini</label>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 dark:border-gray-700 px-5 py-4">
                        <button type="button" @click="showCreate = false"
                            class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ===== MODAL: EDIT (satu per notifikasi, di luar tabel) ===== --}}
        @foreach ($notifications as $notif)
            <div x-show="editId === {{ $notif->id }}" x-transition x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
                @keydown.escape.window="editId = null">
                <div @click.outside="editId = null" class="w-full max-w-md rounded-lg bg-white dark:bg-gray-900 shadow-xl">
                    <form method="POST" action="{{ route('dashboard.admin.notifications.update', $notif->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 px-5 py-4">
                            <h5 class="text-base font-semibold text-graytitle dark:text-white">Edit Notifikasi</h5>
                            <button type="button" @click="editId = null" class="text-gray-400 hover:text-gray-600" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <div class="px-5 py-4">
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Pesan</label>
                            <textarea name="message" rows="3" required
                                class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm p-2">{{ old('message', $notif->message) }}</textarea>

                            <div class="mt-3 flex items-center gap-2">
                                <input type="checkbox" name="is_active" id="is_active{{ $notif->id }}"
                                    value="1" {{ $notif->is_active ? 'checked' : '' }}>
                                <label for="is_active{{ $notif->id }}" class="text-sm text-gray-600 dark:text-gray-300">
                                    Aktifkan notifikasi ini
                                </label>
                            </div>
                        </div>
                        <div class="flex items-center justify-end gap-3 border-t border-gray-200 dark:border-gray-700 px-5 py-4">
                            <button type="button" @click="editId = null"
                                class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

    </div>
</x-app-layout>