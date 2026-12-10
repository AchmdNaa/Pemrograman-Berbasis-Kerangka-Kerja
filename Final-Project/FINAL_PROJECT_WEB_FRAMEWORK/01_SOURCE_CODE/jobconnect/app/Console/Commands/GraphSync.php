<?php

namespace App\Console\Commands;

use App\Services\Graph\GraphSyncService;
use App\Services\Graph\GraphUnavailableException;
use App\Services\Graph\Neo4jClient;
use Illuminate\Console\Command;

/**
 * php artisan graph:sync
 * Menghapus isi Neo4j lalu memuat ulang semua data dari MySQL, menghitung TRANSISI_KE, dan memasang constraint unik.
 * Jalankan sebelum demo dan setelah menyiapkan laptop anggota.
 */
class GraphSync extends Command
{
    protected $signature = 'graph:sync {--stats : Hanya tampilkan statistik graph}';

    protected $description = 'Sinkron penuh data MySQL ke Neo4j (hapus lalu muat ulang)';

    public function handle(GraphSyncService $sync, Neo4jClient $neo): int
    {
        $neo->forgetStatus();
        try {
            if ($this->option('stats')) {
                $stats = $sync->stats();
            } else {
                $start = microtime(true);
                $stats = $sync->fullSync(fn ($msg) => $this->components->task($msg));
                $this->newLine();
                $this->components->info(sprintf('Sinkronisasi selesai dalam %.1f detik.', microtime(true) - $start));
            }
        } catch (GraphUnavailableException $e) {
            $this->components->error('Neo4j tidak dapat dihubungi. Pastikan Neo4j berjalan dan NEO4J_* di .env benar.');
            $this->line($e->getMessage());

            return self::FAILURE;
        }

        $this->components->twoColumnDetail('<fg=green>Total node</>', (string) $stats['nodes']);
        $this->components->twoColumnDetail('<fg=green>Total relasi</>', (string) $stats['relationships']);
        $this->newLine();
        $this->table(['Label', 'Jumlah'], array_map(fn ($r) => [$r['label'], $r['jumlah']], $stats['labels']));
        $this->table(['Relasi', 'Jumlah'], array_map(fn ($r) => [$r['tipe'], $r['jumlah']], $stats['types']));
        $this->line('GDS: ' . ($neo->hasGds() ? '<fg=green>terpasang</>' : '<fg=yellow>tidak terpasang — Q5, Q7, Q8 memakai versi Cypher biasa</>'));

        return self::SUCCESS;
    }
}
