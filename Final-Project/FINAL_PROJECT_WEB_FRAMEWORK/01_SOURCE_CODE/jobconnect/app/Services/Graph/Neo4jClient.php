<?php

namespace App\Services\Graph;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Klien Neo4j lewat HTTP (tanpa paket tambahan).
 * Utama  : Query API v2   POST {url}/db/{database}/query/v2
 * Cadangan: endpoint transaksional POST {url}/db/{database}/tx/commit (Neo4j < 5.19)
 *
 * Semua kueri aplikasi mengembalikan nilai skalar/map (bukan objek node), sehingga
 * format hasil kedua endpoint bisa disamakan menjadi array baris asosiatif.
 */
class Neo4jClient
{
    private string $url;
    private string $database;
    private array $auth;
    private int $timeout;

    public function __construct()
    {
        $cfg = config('services.neo4j');
        $this->url = rtrim($cfg['url'], '/');
        $this->database = $cfg['database'];
        $this->auth = [$cfg['username'], $cfg['password']];
        $this->timeout = (int) $cfg['timeout'];
    }

    /**
     * Jalankan satu pernyataan Cypher.
     *
     * @return array<int, array<string, mixed>>
     *
     * @throws GraphUnavailableException
     */
    public function run(string $cypher, array $params = []): array
    {
        try {
            $endpoint = Cache::get('neo4j.endpoint', 'query');
            $response = $endpoint === 'query' ? $this->queryApi($cypher, $params) : null;

            if ($response === null || $response->status() === 404) {
                Cache::put('neo4j.endpoint', 'tx', 3600);

                return $this->txApi($cypher, $params);
            }

            $body = $response->json() ?? [];
            if (! empty($body['errors'])) {
                throw new GraphQueryException($body['errors'][0]['message'] ?? 'Kueri Neo4j gagal.', $cypher);
            }
            if ($response->failed()) {
                throw new GraphUnavailableException('Neo4j merespons HTTP ' . $response->status());
            }

            $fields = $body['data']['fields'] ?? [];

            return array_map(fn ($row) => array_combine($fields, $row), $body['data']['values'] ?? []);
        } catch (ConnectionException $e) {
            Cache::put('neo4j.down', true, 15);
            throw new GraphUnavailableException('Tidak dapat terhubung ke Neo4j: ' . $e->getMessage(), 0, $e);
        }
    }

    private function queryApi(string $cypher, array $params)
    {
        return Http::withBasicAuth(...$this->auth)->timeout($this->timeout)->acceptJson()
            ->post("{$this->url}/db/{$this->database}/query/v2", ['statement' => $cypher, 'parameters' => (object) $params]);
    }

    private function txApi(string $cypher, array $params): array
    {
        $response = Http::withBasicAuth(...$this->auth)->timeout($this->timeout)->acceptJson()
            ->post("{$this->url}/db/{$this->database}/tx/commit", ['statements' => [['statement' => $cypher, 'parameters' => (object) $params]]]);

        $body = $response->json() ?? [];
        if (! empty($body['errors'])) {
            throw new GraphQueryException($body['errors'][0]['message'] ?? 'Kueri Neo4j gagal.', $cypher);
        }
        if ($response->failed()) {
            throw new GraphUnavailableException('Neo4j merespons HTTP ' . $response->status());
        }
        $result = $body['results'][0] ?? ['columns' => [], 'data' => []];

        return array_map(fn ($d) => array_combine($result['columns'], $d['row']), $result['data']);
    }

    /** Cek cepat apakah Neo4j hidup (hasil di-cache singkat agar halaman tetap cepat saat Neo4j mati). */
    public function available(): bool
    {
        if (Cache::get('neo4j.down')) {
            return false;
        }

        return Cache::remember('neo4j.up', 30, function () {
            try {
                $this->run('RETURN 1 AS ok');

                return true;
            } catch (\Throwable $e) {
                Log::info('Neo4j tidak tersedia: ' . $e->getMessage());
                Cache::put('neo4j.down', true, 15);

                return false;
            }
        });
    }

    /** Apakah plugin Graph Data Science terpasang. */
    public function hasGds(): bool
    {
        return Cache::remember('neo4j.gds', 300, function () {
            try {
                $this->run('RETURN gds.version() AS v');

                return true;
            } catch (\Throwable) {
                return false;
            }
        });
    }

    public function forgetStatus(): void
    {
        Cache::forget('neo4j.up');
        Cache::forget('neo4j.down');
        Cache::forget('neo4j.gds');
        Cache::forget('neo4j.endpoint');
    }
}
