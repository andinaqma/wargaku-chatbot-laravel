<x-app-layout page="API Logs">
    @if ($errors->any())
        <x-alert type="error" :messages="$errors->all()" bgColor="red" title="Gagal!" />
    @elseif(session()->has('success'))
        <x-alert type="success" :messages="session('success')" bgColor="green" title="Berhasil!" />
    @endif

    <div class="mb-6 flex flex-row gap-3 items-center justify-between">
        <h2 class="text-xl font-bold text-graytitle dark:text-white">API LOGS</h2>

        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                </li>
                <li class="font-medium text-primary">API Logs</li>
            </ol>
        </nav>
    </div>

    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        <div class="flex flex-col gap-1 mb-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-graytitle dark:text-white">Filter API Logs</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Cari log berdasarkan service, method, status, tanggal, atau endpoint.
                </p>
            </div>

            <div class="flex items-center gap-3 mt-3 sm:mt-0">
                <a href="{{ route('dashboard.admin.api-logs.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Reset Filter
                </a>

                <form method="POST" action="{{ route('dashboard.admin.api-logs.clear-failed') }}"
                    onsubmit="return openWargakuDeleteModal(this, 'failed')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        Clear Failed Logs
                    </button>
                </form>

                <form method="POST" action="{{ route('dashboard.admin.api-logs.clear-all') }}"
                    onsubmit="return openWargakuDeleteModal(this, 'all')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:opacity-90 transition">
                        Clear All Logs
                    </button>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('dashboard.admin.api-logs.index') }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Service</label>
                    <select name="service_name" class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                        <option value="">Semua service</option>
                        @foreach ($serviceNames ?? [] as $serviceName)
                            <option value="{{ $serviceName }}" {{ request('service_name') == $serviceName ? 'selected' : '' }}>
                                {{ $serviceName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Method</label>
                    <select name="method" class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                        <option value="">Semua method</option>
                        <option value="GET" {{ request('method') == 'GET' ? 'selected' : '' }}>GET</option>
                        <option value="POST" {{ request('method') == 'POST' ? 'selected' : '' }}>POST</option>
                        <option value="PUT" {{ request('method') == 'PUT' ? 'selected' : '' }}>PUT</option>
                        <option value="PATCH" {{ request('method') == 'PATCH' ? 'selected' : '' }}>PATCH</option>
                        <option value="DELETE" {{ request('method') == 'DELETE' ? 'selected' : '' }}>DELETE</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Status Code</label>
                    <input type="number" name="status_code" placeholder="Contoh: 503" value="{{ request('status_code') }}"
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Status Request</label>
                    <select name="is_success" class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                        <option value="">Semua status</option>
                        <option value="1" {{ request('is_success') === '1' ? 'selected' : '' }}>Success</option>
                        <option value="0" {{ request('is_success') === '0' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Tanggal Awal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Tanggal Akhir</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Keyword</label>
                    <input type="text" name="keyword" placeholder="Cari endpoint, service, atau error..." value="{{ request('keyword') }}"
                        class="w-full rounded-lg border border-gray-300 bg-white text-gray-900 dark:bg-gray-800 dark:border-gray-600 dark:text-white text-sm">
                </div>
            </div>

            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition">
                    Terapkan Filter
                </button>

                <a href="{{ route('dashboard.admin.api-logs.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-600 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Bersihkan
                </a>
            </div>
        </form>
    </div>

    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-graytitle dark:text-white">Daftar API Logs</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Total data ditemukan: <span id="live-log-total">{{ $logs->total() }}</span>
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                        Live update aktif
                    </span>
                    <span class="ml-2" id="live-log-updated">Menunggu update...</span>
                </p>
            </div>

            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                Page {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}
            </span>
        </div>

        @if ($logs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr id="live-log-header">
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">ID</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Service</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Endpoint Lokal</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Target Endpoint</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Method</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Status Code</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Success</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Created At</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-500 dark:text-gray-300">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700" id="live-log-rows">
                        @foreach ($logs as $log)
                            <tr>
                                <td class="px-3 py-3 text-gray-500 dark:text-gray-300">{{ $log->id }}</td>
                                <td class="px-3 py-3 font-semibold text-graytitle dark:text-white">{{ $log->service_name ?? '-' }}</td>
                                <td class="px-3 py-3 font-mono text-xs text-gray-600 dark:text-gray-300">{{ $log->local_endpoint ?? '-' }}</td>
                                <td class="px-3 py-3 font-mono text-xs text-gray-600 dark:text-gray-300 break-all">{{ $log->target_endpoint ?? '-' }}</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $log->method ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 font-mono text-xs text-gray-600 dark:text-gray-300">{{ $log->status_code ?? '-' }}</td>
                                <td class="px-3 py-3">
                                    @if ($log->is_success)
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                            Success
                                        </span>
                                    @else
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                            Failed
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">
                                    {{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '-' }}
                                </td>
                                <td class="px-3 py-3">
                                    <a href="{{ route('dashboard.admin.api-logs.show', $log->id) }}" class="text-primary font-semibold hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        @else
            <div class="text-center py-12" id="live-log-empty">
                <div class="text-3xl mb-2">🔍</div>
                <div class="font-semibold text-graytitle dark:text-white">Belum ada log yang cocok</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    Coba ubah filter atau reset pencarian kamu.
                </div>
            </div>
        @endif
    </div>

    @push('js')
        <script>
            const liveLogUrl = "{{ route('dashboard.admin.api-logs.live-data') }}";
            const liveLogRows = document.getElementById('live-log-rows');
            const liveLogTotal = document.getElementById('live-log-total');
            const liveLogUpdated = document.getElementById('live-log-updated');

            function getCurrentQueryString() {
                return window.location.search || '';
            }

            function escapeHtml(value) {
                if (value === null || value === undefined) {
                    return '-';
                }

                return String(value)
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }

            function buildLogRow(log) {
                const successBadge = log.is_success
                    ? `<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Success</span>`
                    : `<span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Failed</span>`;

                return `
                    <tr>
                        <td class="px-3 py-3 text-gray-500 dark:text-gray-300">${escapeHtml(log.id)}</td>
                        <td class="px-3 py-3 font-semibold text-graytitle dark:text-white">${escapeHtml(log.service_name)}</td>
                        <td class="px-3 py-3 font-mono text-xs text-gray-600 dark:text-gray-300">${escapeHtml(log.local_endpoint)}</td>
                        <td class="px-3 py-3 font-mono text-xs text-gray-600 dark:text-gray-300 break-all">${escapeHtml(log.target_endpoint)}</td>
                        <td class="px-3 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                ${escapeHtml(log.method)}
                            </span>
                        </td>
                        <td class="px-3 py-3 font-mono text-xs text-gray-600 dark:text-gray-300">${escapeHtml(log.status_code)}</td>
                        <td class="px-3 py-3">${successBadge}</td>
                        <td class="px-3 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">${escapeHtml(log.created_at)}</td>
                        <td class="px-3 py-3">
                            <a href="${escapeHtml(log.detail_url)}" class="text-primary font-semibold hover:underline">Detail</a>
                        </td>
                    </tr>
                `;
            }

            async function fetchLiveLogs() {
                if (!liveLogRows) {
                    return;
                }

                try {
                    const response = await fetch(liveLogUrl + getCurrentQueryString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const result = await response.json();

                    if (!result.success) {
                        return;
                    }

                    const logs = result.data.logs || [];

                    if (liveLogTotal) {
                        liveLogTotal.textContent = result.data.total;
                    }

                    if (liveLogUpdated) {
                        liveLogUpdated.textContent = `Terakhir update: ${result.data.last_updated}`;
                    }

                    if (logs.length === 0) {
                        liveLogRows.innerHTML = `
                            <tr>
                                <td colspan="9" class="text-center py-12">
                                    <div class="text-3xl mb-2">🔍</div>
                                    <div class="font-semibold text-graytitle dark:text-white">Belum ada log yang cocok</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        Coba ubah filter atau reset pencarian kamu.
                                    </div>
                                </td>
                            </tr>
                        `;

                        return;
                    }

                    liveLogRows.innerHTML = logs.map(buildLogRow).join('');
                } catch (error) {
                    if (liveLogUpdated) {
                        liveLogUpdated.textContent = 'Live update gagal mengambil data.';
                    }
                }
            }

            fetchLiveLogs();
            setInterval(fetchLiveLogs, 5000);
        </script>
    @endpush
</x-app-layout>
