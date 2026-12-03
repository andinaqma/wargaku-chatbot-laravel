<x-app-layout page="API Logs">
    @php
        $requestPayload = $log->request_payload ?? [];
        $responsePayload = $log->response_payload ?? [];

        $formattedRequestPayload = json_encode(
            $requestPayload,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );

        $formattedResponsePayload = json_encode(
            $responsePayload,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
    @endphp

    <div class="mb-6 flex flex-row gap-3 items-center justify-between">
        <h2 class="text-xl font-bold text-graytitle dark:text-white">DETAIL API LOG</h2>

        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                </li>
                <li>
                    <a class="font-medium" href="{{ route('dashboard.admin.api-logs.index') }}">API Logs /</a>
                </li>
                <li class="font-medium text-primary">Detail</li>
            </ol>
        </nav>
    </div>

    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-graytitle dark:text-white">Informasi Log</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Detail request dan response dari aktivitas bridging API.
                </p>
            </div>

            <a href="{{ route('dashboard.admin.api-logs.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            <div>
                <div class="text-xs text-gray-400">Service</div>
                <div class="font-medium text-graytitle dark:text-white">{{ $log->service_name ?? '-' }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-400">Method</div>
                <div>
                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                        {{ $log->method }}
                    </span>
                </div>
            </div>

            <div>
                <div class="text-xs text-gray-400">Status Code</div>
                <div class="font-mono text-graytitle dark:text-white">{{ $log->status_code }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-400">Status Request</div>
                <div>
                    @if ($log->is_success)
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Success
                        </span>
                    @else
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                            Failed
                        </span>
                    @endif
                </div>
            </div>

            <div class="sm:col-span-2">
                <div class="text-xs text-gray-400">Endpoint Lokal</div>
                <div class="font-mono text-graytitle dark:text-white break-all">{{ $log->local_endpoint ?? '-' }}</div>
            </div>

            <div class="sm:col-span-2">
                <div class="text-xs text-gray-400">Target Endpoint</div>
                <div class="font-mono text-graytitle dark:text-white break-all">{{ $log->target_endpoint ?? '-' }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-400">Dibuat Pada</div>
                <div class="font-mono text-graytitle dark:text-white">{{ $log->created_at }}</div>
            </div>

            <div>
                <div class="text-xs text-gray-400">Diperbarui Pada</div>
                <div class="font-mono text-graytitle dark:text-white">{{ $log->updated_at }}</div>
            </div>
        </div>
    </div>

    @if (!$log->is_success && $log->error_message)
        <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-lg font-semibold text-graytitle dark:text-white">Error Message</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Pesan error yang tercatat saat request diproses.
                    </p>
                </div>

                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                    Failed {{ $log->status_code }}
                </span>
            </div>

            <div class="rounded-lg bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm p-4">
                {{ $log->error_message }}
            </div>
        </div>
    @endif

    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-lg font-semibold text-graytitle dark:text-white">Request Payload</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Data yang dikirim dari client ke Bridging API.
                </p>
            </div>

            <button type="button" onclick="copyToClipboard('request-payload')"
                class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Copy JSON
            </button>
        </div>

        <pre id="request-payload" class="rounded-lg bg-gray-900 text-gray-100 text-xs p-4 overflow-x-auto"><code>{{ $formattedRequestPayload ?: '{}' }}</code></pre>
    </div>

    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-lg font-semibold text-graytitle dark:text-white">Response Payload</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Response yang dikembalikan dari Media Center atau dari Bridging API.
                </p>
            </div>

            <button type="button" onclick="copyToClipboard('response-payload')"
                class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Copy JSON
            </button>
        </div>

        <pre id="response-payload" class="rounded-lg bg-gray-900 text-gray-100 text-xs p-4 overflow-x-auto"><code>{{ $formattedResponsePayload ?: '{}' }}</code></pre>
    </div>

    @push('js')
        <script>
            async function copyToClipboard(elementId) {
                const element = document.getElementById(elementId);

                if (!element) {
                    return;
                }

                const text = element.innerText;

                try {
                    await navigator.clipboard.writeText(text);
                    alert('JSON berhasil disalin.');
                } catch (error) {
                    alert('Gagal menyalin JSON.');
                }
            }
        </script>
    @endpush
</x-app-layout>
