<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class NutriRecApiService
{
    private string $baseUrl;
    private string $apiKey;
    private int $connectTimeout;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.nutrirec_ai.base_url'),
            '/'
        );

        $this->apiKey = config(
            'services.nutrirec_ai.access_token'
        );

        $this->connectTimeout = (int) config(
            'services.nutrirec_ai.connect_timeout',
            5
        );

        $this->timeout = (int) config(
            'services.nutrirec_ai.timeout',
            30
        );
    }

    /**
     * Mengambil data referensi NutriRec AI.
     */
    public function getReferenceData(): array
    {
        return $this->request(
            'GET',
            '/api/v1/reference-data'
        );
    }

    /**
     * Menjalankan rekomendasi Hybrid NutriRec AI.
     */
    public function getHybridRecommendations(
        array $preferences,
        ?string $sessionId = null
    ): array {
        $headers = [];

        if ($sessionId) {
            $headers['X-Session-ID'] = $sessionId;
        }

        return $this->request(
            'POST',
            '/api/v1/recommendations/hybrid',
            $preferences,
            $headers
        );
    }

    /**
     * Mengirim request ke NutriRec AI API.
     */
    private function request(
        string $method,
        string $endpoint,
        array $payload = [],
        array $headers = []
    ): array {
        if (empty($this->baseUrl)) {
            throw new RuntimeException(
                'URL NutriRec AI belum dikonfigurasi.'
            );
        }

        if (empty($this->apiKey)) {
            throw new RuntimeException(
                'Access token NutriRec AI belum dikonfigurasi.'
            );
        }

        $request = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->withHeaders(array_merge([
                'X-API-Key' => $this->apiKey,
            ], $headers))
            ->connectTimeout($this->connectTimeout)
            ->timeout($this->timeout);

        $response = $method === 'GET'
            ? $request->get($endpoint)
            : $request->post($endpoint, $payload);

        if ($response->failed()) {
            throw new RuntimeException(
                'NutriRec AI API gagal (' .
                $response->status() . ').'
            );
        }

        return $response->json() ?? [];
    }
}
