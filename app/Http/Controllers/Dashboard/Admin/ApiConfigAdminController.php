<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiConfig;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Services\MediaCenterService;

class ApiConfigAdminController extends Controller
{
   public function index(Request $request)
    {
        $query = ApiConfig::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('service_name', 'like', "%{$keyword}%")
                    ->orWhere('local_endpoint', 'like', "%{$keyword}%")
                    ->orWhere('target_endpoint', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('method')) {
            $query->where('method', strtoupper($request->method));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('is_restricted')) {
            $query->where('is_restricted', $request->is_restricted);
        }

        $perPage = (int) $request->input('per_page', 10);

        if (!in_array($perPage, [10, 20, 50])) {
            $perPage = 10;
        }

        $configs = $query
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('pages.dashboard.admin.api-configs.index', [
            'configs' => $configs,
            'filters' => $request->only([
                'keyword',
                'method',
                'status',
                'is_restricted',
                'per_page',
            ]),
        ]);
    }

    public function create()
    {
        return view('pages.dashboard.admin.api-configs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'request_mapping' => ['nullable', 'string'],
            'response_mapping' => ['nullable', 'string'],
            'response_mode' => ['required', 'in:standard,legacy'],
            'service_name' => ['required', 'string', 'max:255'],
            'local_endpoint' => [
                'required',
                'string',
                'max:255',
                'regex:/^\/api/i',
                Rule::unique('api_configs', 'local_endpoint')
                    ->where(fn ($query) => $query->where('method', strtoupper($request->method))),
            ],
            'target_endpoint' => [
                'required',
                'string',
                'max:255',
                'regex:/^(https?:\/\/[^\s]+|\/api\/.+)$/i',
            ],
            'method' => ['required', 'in:GET,POST,PUT,PATCH,DELETE'],
            'status' => ['required', 'in:active,inactive,maintenance'],
            'is_restricted' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
        ], [
            'local_endpoint.regex' => 'Local endpoint harus diawali dengan /api. Contoh: /api/berita atau /apiv2/berita',
            'target_endpoint.regex' => 'Target endpoint harus diawali dengan /api/ atau berupa URL lengkap (http:// atau https://). Contoh: /api/berita atau https://api-domain.com/api/v2/berita',
            'local_endpoint.unique' => 'Kombinasi local endpoint dan method sudah digunakan.',
        ]);

        $validated['method'] = strtoupper($validated['method']);
        $validated['local_endpoint'] = '/' . trim($validated['local_endpoint'], '/');
        $validated['target_endpoint'] = $this->normalizeEndpointInput($validated['target_endpoint']);
        $validated['request_mapping'] = $this->decodeMappingInput(
            value: $request->input('request_mapping'),
            field: 'request_mapping'
        );

        $validated['response_mapping'] = $this->decodeMappingInput(
            value: $request->input('response_mapping'),
            field: 'response_mapping'
        );

        $validated['response_mode'] = $validated['response_mode'] ?? 'standard';

        ApiConfig::create($validated);

        return redirect()
            ->route('dashboard.admin.api-configs.index')
            ->with('success', 'API config baru berhasil ditambahkan.');
    }

    public function edit($id)
        {
            $config = ApiConfig::findOrFail($id);

            return view('pages.dashboard.admin.api-configs.edit', [
                'config' => $config,
            ]);
        }

    public function update(Request $request, $id)
        {
            $config = ApiConfig::findOrFail($id);

            $validated = $request->validate([
                'request_mapping' => ['nullable', 'string'],
                'response_mapping' => ['nullable', 'string'],
                'response_mode' => ['required', 'in:standard,legacy'],
                'service_name' => ['required', 'string', 'max:255'],
                'local_endpoint' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^\/api/i',
                    Rule::unique('api_configs', 'local_endpoint')
                        ->where(fn ($query) => $query->where('method', strtoupper($request->method)))
                        ->ignore($config->id),
                ],
                'target_endpoint' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^(https?:\/\/[^\s]+|\/api\/.+)$/i',
                ],
                'method' => ['required', 'in:GET,POST,PUT,PATCH,DELETE'],
                'status' => ['required', 'in:active,inactive,maintenance'],
                'is_restricted' => ['required', 'boolean'],
                'description' => ['nullable', 'string'],
            ], [
                'local_endpoint.regex' => 'Local endpoint harus diawali dengan /api. Contoh: /api/berita atau /apiv2/berita',
                'target_endpoint.regex' => 'Target endpoint harus diawali dengan /api/ atau berupa URL lengkap (http:// atau https://). Contoh: /api/berita atau https://api-domain.com/api/v2/berita',
                'local_endpoint.unique' => 'Kombinasi local endpoint dan method sudah digunakan.',
            ]);

            

            $validated['method'] = strtoupper(trim($validated['method']));
            $validated['local_endpoint'] = $this->normalizeEndpointInput($validated['local_endpoint']);
            $validated['target_endpoint'] = $this->normalizeEndpointInput($validated['target_endpoint']);
            $validated['request_mapping'] = $this->decodeMappingInput(
                value: $request->input('request_mapping'),
                field: 'request_mapping'
            );

            $validated['response_mapping'] = $this->decodeMappingInput(
                value: $request->input('response_mapping'),
                field: 'response_mapping'
            );

            $validated['response_mode'] = $validated['response_mode'] ?? 'standard';

            $config->update($validated);

            return redirect()
                ->route('dashboard.admin.api-configs.index')
                ->with('success', 'API config berhasil diperbarui.');
        }
        public function test(Request $request, $id)
    {
        $config = ApiConfig::findOrFail($id);

        $validated = $request->validate([
            'endpoint' => ['required', 'string'],
            'payload' => ['nullable', 'string'],
            'bearer_token' => ['nullable', 'string'],
        ]);

        $payload = [];

        if (!empty($validated['payload'])) {
            $decoded = json_decode($validated['payload'], true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format Body/Query harus JSON object yang valid. Contoh: {"key":"value"}',
                ], 422);
            }

            $payload = $decoded;
        }

        $headers = ['Accept' => 'application/json'];

        if ($config->is_restricted && empty($validated['bearer_token'])) {
            return response()->json([
                'success' => false,
                'message' => 'Endpoint ini restricted — isi Authorization Bearer Token dulu sebelum menjalankan test.',
            ], 422);
        }

        if (!empty($validated['bearer_token'])) {
            $headers['Authorization'] = 'Bearer ' . $validated['bearer_token'];
            $headers['Token'] = $validated['bearer_token'];
        }

        $testEndpoint = $this->normalizeEndpointInput($validated['endpoint']);

        $targetEndpoint = $this->replaceTargetPathParameters(
            localPattern: $config->local_endpoint,
            targetPattern: $config->target_endpoint,
            actualLocalEndpoint: $testEndpoint
        );

        $start = microtime(true);

        $result = app(MediaCenterService::class)->forward(
            method: $config->method,
            endpoint: $targetEndpoint,
            data: $payload,
            headers: $headers,
            serviceName: $config->service_name,
            localEndpoint: $testEndpoint
        );

        $result['elapsed_ms'] = round((microtime(true) - $start) * 1000);

        return response()->json($result);
    }

    private function replaceTargetPathParameters(string $localPattern, string $targetPattern, string $actualLocalEndpoint): string
    {
        $localPattern = $this->normalizeEndpointInput($localPattern);
        $targetPattern = trim($targetPattern);
        $actualLocalEndpoint = $this->normalizeEndpointInput($actualLocalEndpoint);

        $localSegments = explode('/', trim($localPattern, '/'));
        $actualSegments = explode('/', trim($actualLocalEndpoint, '/'));

        $params = [];

        foreach ($localSegments as $index => $segment) {
            if (preg_match('/^\{(.+)\}$/', $segment, $matches)) {
                $paramName = $matches[1];
                $params[$paramName] = $actualSegments[$index] ?? null;
            }
        }

        foreach ($params as $key => $value) {
            if ($value !== null) {
                $targetPattern = str_replace('{' . $key . '}', $value, $targetPattern);
            }
        }

        return $targetPattern;
    }
    
    public function destroy($id)
        {
            $config = ApiConfig::findOrFail($id);

            $serviceName = $config->service_name;
            $localEndpoint = $config->local_endpoint;

            $config->delete();

            return redirect()
                ->route('dashboard.admin.api-configs.index')
                ->with('success', "Endpoint {$serviceName} ({$localEndpoint}) berhasil dihapus.");
        }
        private function decodeMappingInput(?string $value, string $field): ?array
        {
            if ($value === null || trim($value) === '') {
                return null;
            }

            $decoded = json_decode($value, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                throw ValidationException::withMessages([
                    $field => 'Format mapping harus berupa JSON object yang valid. Contoh: {"success":"status"}',
                ]);
            }

            return $decoded;
        }
    private function normalizeEndpointInput(string $endpoint): string
        {
            $endpoint = trim($endpoint);

            // URL lengkap (http:// atau https://) dibiarkan apa adanya,
            // hanya trailing slash yang dirapikan. Kalau tetap dipaksa
            // diberi prefix "/", URL-nya akan rusak (mis. jadi "/https:/...").
            if (preg_match('/^https?:\/\//i', $endpoint)) {
                return rtrim($endpoint, '/');
            }

            return '/' . trim($endpoint, '/');
        }
}