<?php

namespace App\Http\Controllers\Graph;

use App\Http\Controllers\Controller;
use App\Services\Graph\GraphQueries;
use App\Services\Graph\GraphQueryException;
use App\Services\Graph\GraphUnavailableException;
use App\Services\Graph\Neo4jClient;
use Illuminate\Support\Facades\Log;

/**
 * Dasar controller Modul B. Jika Neo4j mati, halaman tetap tampil dengan pesan
 * "layanan rekomendasi tidak tersedia" (kebutuhan non-fungsional: ketahanan).
 */
abstract class GraphController extends Controller
{
    public function __construct(protected Neo4jClient $neo, protected GraphQueries $queries)
    {
    }

    /** @return array{result: ?array, error: ?string, ms: ?int} */
    protected function attempt(callable $fn): array
    {
        if (! $this->neo->available()) {
            return ['result' => null, 'error' => 'Layanan rekomendasi tidak tersedia. Neo4j sedang tidak aktif — fitur lain tetap dapat digunakan.', 'ms' => null];
        }
        try {
            $start = microtime(true);
            $result = $fn();

            return ['result' => $result, 'error' => null, 'ms' => (int) round((microtime(true) - $start) * 1000)];
        } catch (GraphUnavailableException $e) {
            return ['result' => null, 'error' => 'Layanan rekomendasi tidak tersedia.', 'ms' => null];
        } catch (GraphQueryException $e) {
            Log::warning('Kueri Neo4j gagal: ' . $e->getMessage());

            return ['result' => null, 'error' => 'Kueri graph gagal dijalankan: ' . $e->getMessage(), 'ms' => null];
        }
    }
}
