<x-app-layout page="API Configs">
    @if ($errors->any())
        <x-alert type="error" :messages="$errors->all()" bgColor="red" title="Validasi gagal!" />
    @endif

    <div class="mb-6 flex flex-row gap-3 items-center justify-between">
        <h2 class="text-xl font-bold text-graytitle dark:text-white">EDIT API CONFIG</h2>

        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                </li>
                <li>
                    <a class="font-medium" href="{{ route('dashboard.admin.api-configs.index') }}">API Configs /</a>
                </li>
                <li class="font-medium text-primary">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
            Atur mapping endpoint, status endpoint, dan akses restricted.
        </p>

        <form method="POST" action="{{ route('dashboard.admin.api-configs.update', $config->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Service Name</label>
                    <input type="text" name="service_name" value="{{ old('service_name', $config->service_name) }}"
                        placeholder="Contoh: Login" required
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Method</label>
                    <select name="method" required class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                        <option value="GET" {{ old('method', $config->method) === 'GET' ? 'selected' : '' }}>GET</option>
                        <option value="POST" {{ old('method', $config->method) === 'POST' ? 'selected' : '' }}>POST</option>
                        <option value="PUT" {{ old('method', $config->method) === 'PUT' ? 'selected' : '' }}>PUT</option>
                        <option value="PATCH" {{ old('method', $config->method) === 'PATCH' ? 'selected' : '' }}>PATCH</option>
                        <option value="DELETE" {{ old('method', $config->method) === 'DELETE' ? 'selected' : '' }}>DELETE</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Status Endpoint</label>
                    <select name="status" required class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                        <option value="active" {{ old('status', $config->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $config->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="maintenance" {{ old('status', $config->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Restricted</label>
                    <select name="is_restricted" required class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                        <option value="0" {{ old('is_restricted', $config->is_restricted ? '1' : '0') === '0' ? 'selected' : '' }}>No</option>
                        <option value="1" {{ old('is_restricted', $config->is_restricted ? '1' : '0') === '1' ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Local Endpoint</label>
                    <input type="text" name="local_endpoint" value="{{ old('local_endpoint', $config->local_endpoint) }}"
                        placeholder="Contoh: /api/v2/login" required
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm font-mono">
                    <p class="text-xs text-gray-400 mt-1">
                        Harus diawali dengan <code>/api</code>, bebas untuk nama selanjutnya.
                        Contoh: <code>/api/berita</code> atau <code>/apiv2/berita</code>.
                    </p>
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Target Endpoint</label>
                    <input type="text" name="target_endpoint" value="{{ old('target_endpoint', $config->target_endpoint) }}"
                        placeholder="Contoh: https://api-media-center.example.com/api/v2/login" required
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm font-mono">
                    <p class="text-xs text-gray-400 mt-1">
                        Harus berupa URL lengkap (<code>https://...</code>) atau path yang diawali <code>/api/</code>.
                    </p>
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Description</label>
                    <textarea name="description" rows="2" placeholder="Tambahkan deskripsi endpoint..."
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">{{ old('description', $config->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Response Mode</label>
                    <select name="response_mode" required class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                        <option value="standard" {{ old('response_mode', $config->response_mode ?? 'standard') === 'standard' ? 'selected' : '' }}>
                            Standard Bridging Response
                        </option>
                        <option value="legacy" {{ old('response_mode', $config->response_mode ?? 'standard') === 'legacy' ? 'selected' : '' }}>
                            Legacy Mobile Response
                        </option>
                    </select>
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Request Mapping (JSON)</label>
                    <textarea name="request_mapping" rows="5" placeholder='Contoh: {"pengaduan":"keluhan"}'
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm font-mono">{{ old('request_mapping', $config->request_mapping ? json_encode($config->request_mapping, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '') }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">
                        Digunakan untuk mengubah request dari Wargaku sebelum dikirim ke Media Center.
                    </p>
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Response Mapping (JSON)</label>
                    <textarea name="response_mapping" rows="5" placeholder='Contoh: {"success":"status","keluhan":"pengaduan"}'
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm font-mono">{{ old('response_mapping', $config->response_mapping ? json_encode($config->response_mapping, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '') }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">
                        Digunakan untuk mengubah response dari Media Center sebelum dikirim ke Wargaku.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                    Simpan Perubahan
                </button>

                <a href="{{ route('dashboard.admin.api-configs.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        @php
            $statusClasses = match ($config->status) {
                'active' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                'maintenance' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                default => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
            };
        @endphp

        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-graytitle dark:text-white">Informasi Endpoint</h3>
            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses }}">
                {{ $config->status }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            <div>
                <div class="text-xs text-gray-400">Service</div>
                <div class="font-medium text-graytitle dark:text-white">{{ $config->service_name }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-400">Method</div>
                <div class="font-medium text-graytitle dark:text-white">{{ $config->method }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-400">Restricted</div>
                <div class="font-medium {{ $config->is_restricted ? 'text-red-600 dark:text-red-400' : 'text-gray-400' }}">
                    {{ $config->is_restricted ? 'Yes' : 'No' }}
                </div>
            </div>

            <div class="sm:col-span-2 lg:col-span-2">
                <div class="text-xs text-gray-400">Local Endpoint</div>
                <div class="font-mono text-graytitle dark:text-white break-all">{{ $config->local_endpoint }}</div>
            </div>

            <div class="sm:col-span-2 lg:col-span-2">
                <div class="text-xs text-gray-400">Target Endpoint</div>
                <div class="font-mono text-graytitle dark:text-white break-all">{{ $config->target_endpoint }}</div>
            </div>
        </div>
    </div>
</x-app-layout>