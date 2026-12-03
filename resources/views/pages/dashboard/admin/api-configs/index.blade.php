<x-app-layout page="API Configs">
    @if ($errors->any())
        <x-alert type="error" :messages="$errors->all()" bgColor="red" title="Gagal!" />
    @elseif(session()->has('success'))
        <x-alert type="success" :messages="session('success')" bgColor="green" title="Berhasil!" />
    @endif

    <div x-data="{ testId: null }">

        <div class="mb-6 flex flex-row gap-3 items-center justify-between">
            <h2 class="text-xl font-bold text-graytitle dark:text-white">API CONFIGS</h2>
            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                    </li>
                    <li class="font-medium text-primary">API Configs</li>
                </ol>
            </nav>
        </div>

        <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
            <div class="flex flex-col gap-1 mb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-graytitle dark:text-white">Daftar API Configs</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Mapping endpoint lokal Bridging API ke endpoint Media Center.
                    </p>
                </div>
                <div class="flex items-center gap-3 mt-3 sm:mt-0">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                        {{ $configs->total() }} endpoint
                    </span>
                    
                        <a href="{{ route('dashboard.admin.api-configs.create') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                        Tambah Endpoint
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('dashboard.admin.api-configs.index') }}" class="mb-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Keyword</label>
                        <input
                            type="text"
                            name="keyword"
                            placeholder="Cari service, local endpoint, target endpoint..."
                            value="{{ request('keyword') }}"
                            class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Method</label>
                        <select name="method" class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                            <option value="">Semua method</option>
                            <option value="GET" {{ request('method') === 'GET' ? 'selected' : '' }}>GET</option>
                            <option value="POST" {{ request('method') === 'POST' ? 'selected' : '' }}>POST</option>
                            <option value="PUT" {{ request('method') === 'PUT' ? 'selected' : '' }}>PUT</option>
                            <option value="PATCH" {{ request('method') === 'PATCH' ? 'selected' : '' }}>PATCH</option>
                            <option value="DELETE" {{ request('method') === 'DELETE' ? 'selected' : '' }}>DELETE</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Status</label>
                        <select name="status" class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                            <option value="">Semua status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Restricted</label>
                        <select name="is_restricted" class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                            <option value="">Semua restricted</option>
                            <option value="1" {{ request('is_restricted') === '1' ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ request('is_restricted') === '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-center gap-3 mt-4">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('dashboard.admin.api-configs.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        Reset Filter
                    </a>
                </div>
            </form>

            @if ($configs->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">No</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Service</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Local</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Target</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Method</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Status</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Restricted</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($configs as $config)
                                @php
                                    $statusClasses = match ($config->status) {
                                        'active' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'maintenance' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                        default => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                    };
                                    $rowNumber = ($configs->firstItem() ?? 1) + $loop->index;
                                @endphp
                                <tr>
                                    <td class="px-3 py-3 text-gray-500 dark:text-gray-300">{{ $rowNumber }}</td>
                                    <td class="px-3 py-3 font-semibold text-graytitle dark:text-white">{{ $config->service_name }}</td>
                                    <td class="px-3 py-3 font-mono text-xs text-gray-600 dark:text-gray-300">{{ $config->local_endpoint }}</td>
                                    <td class="px-3 py-3 font-mono text-xs text-gray-600 dark:text-gray-300 break-all">{{ $config->target_endpoint }}</td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                            {{ $config->method }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                            {{ ucfirst($config->status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        @if ($config->is_restricted)
                                            <span class="text-red-600 dark:text-red-400 font-semibold">Yes</span>
                                        @else
                                            <span class="text-gray-400">No</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-3">
                                            <button type="button" @click="testId = {{ $config->id }}" class="text-green-600 dark:text-green-400 font-semibold hover:underline">
                                                Run
                                            </button>
                                            <a href="{{ route('dashboard.admin.api-configs.edit', $config->id) }}" class="text-primary font-semibold hover:underline">
                                                Edit
                                            </a>
                                            <form
                                                method="POST"
                                                action="{{ route('dashboard.admin.api-configs.destroy', $config->id) }}"
                                                onsubmit="return openWargakuDeleteModal(this, 'api-config', @js($config->service_name))"
                                            >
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
                <div class="mt-4">
                    {{ $configs->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-3xl mb-2">🔍</div>
                    <div class="font-semibold text-graytitle dark:text-white">Endpoint tidak ditemukan</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        Coba ubah filter atau reset pencarian API Configs.
                    </div>
                </div>
            @endif
        </div>

        {{-- ===== MODAL: RUN TEST (satu per endpoint) ===== --}}
        @foreach ($configs as $config)
            <div x-show="testId === {{ $config->id }}" x-transition x-cloak
                x-data="{
                    loading: false,
                    result: null,
                    errorMsg: null,
                    async runTest() {
                        this.loading = true;
                        this.result = null;
                        this.errorMsg = null;
                        try {
                            const res = await fetch('{{ route('dashboard.admin.api-configs.test', $config->id) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                },
                                body: JSON.stringify({
                                    endpoint: this.$refs.endpointInput.value,
                                    payload: this.$refs.payloadInput.value,
                                    bearer_token: this.$refs.tokenInput ? this.$refs.tokenInput.value : null,
                                }),
                            });
                            const data = await res.json();
                            this.result = { status: res.status, body: data };
                        } catch (e) {
                            this.errorMsg = 'Gagal menghubungi server: ' + e.message;
                        } finally {
                            this.loading = false;
                        }
                    }
                }"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
                @keydown.escape.window="testId = null">
                <div @click.outside="testId = null" class="w-full max-w-2xl rounded-lg bg-white dark:bg-gray-900 shadow-xl max-h-[90vh] overflow-y-auto">
                    <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 px-5 py-4">
                        <h5 class="text-base font-semibold text-graytitle dark:text-white">
                            Test Endpoint — {{ $config->service_name }}
                            <span class="ml-2 inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">{{ $config->method }}</span>
                        </h5>
                        <button type="button" @click="testId = null" class="text-gray-400 hover:text-gray-600" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="px-5 py-4 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Endpoint untuk diuji</label>
                            <input type="text" x-ref="endpointInput" value="{{ $config->local_endpoint }}"
                                class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm font-mono p-2">
                            <p class="text-xs text-gray-400 mt-1">
                                Kalau ada parameter seperti <code>{id}</code>, ganti manual dengan nilai aslinya sebelum menjalankan.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Body / Query (JSON, opsional)</label>
                            <textarea x-ref="payloadInput" rows="4" placeholder='Contoh: {"key":"value"}'
                                class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm font-mono p-2"></textarea>
                        </div>

                        @if ($config->is_restricted)
                            <div>
                                <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Authorization Bearer Token</label>
                                <input type="text" x-ref="tokenInput" placeholder="eyJ0eXAiOiJKV1QiLCJhbGc..."
                                    class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm font-mono p-2">
                                <p class="text-xs text-red-500 mt-1">
                                    Endpoint ini restricted — token wajib diisi, kalau tidak akan gagal 422.
                                </p>
                            </div>
                        @endif

                        <div>
                            <button type="button" @click="runTest()" :disabled="loading"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition disabled:opacity-50">
                                <span x-show="!loading">Jalankan Test</span>
                                <span x-show="loading">Menjalankan...</span>
                            </button>
                        </div>

                        <div x-show="errorMsg" x-cloak class="rounded-lg bg-red-50 dark:bg-red-900/30 px-4 py-3 text-sm text-red-700 dark:text-red-300" x-text="errorMsg"></div>

                        <div x-show="result" x-cloak>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Response</span>
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold"
                                    :class="result && result.body && result.body.success ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'"
                                    x-text="result ? result.status : ''"></span>
                                <span class="text-xs text-gray-400" x-text="result && result.body && result.body.elapsed_ms ? result.body.elapsed_ms + ' ms' : ''"></span>
                            </div>
                            <pre class="rounded-lg bg-gray-900 text-green-400 text-xs p-4 overflow-x-auto max-h-80 overflow-y-auto font-mono" x-text="result ? JSON.stringify(result.body, null, 2) : ''"></pre>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 dark:border-gray-700 px-5 py-4">
                        <button type="button" @click="testId = null"
                            class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</x-app-layout>