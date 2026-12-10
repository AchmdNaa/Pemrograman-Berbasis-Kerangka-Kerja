<?php

namespace App\Console\Commands;

use App\Services\Graph\GraphUnavailableException;
use App\Services\Graph\Neo4jClient;
use Illuminate\Console\Command;

/**
 * php artisan graph:export [file]
 * Menyimpan seluruh isi Neo4j (node, label, properti, relasi) sebagai skrip Cypher yang bisa diimpor ulang
 * dengan Neo4j Browser atau: cypher-shell -u neo4j -p <password> -f jobconnect_graph.cypher
 * Dipakai sebagai "dump graph" untuk pengumpulan tugas RSBP.
 */
class GraphExport extends Command
{
    protected $signature = 'graph:export {file=storage/app/jobconnect_graph.cypher : Lokasi file hasil}';

    protected $description = 'Ekspor isi graph Neo4j menjadi skrip Cypher (dump graph)';

    public function handle(Neo4jClient $neo): int
    {
        try {
            $nodes = $neo->run('MATCH (n) RETURN elementId(n) AS eid, labels(n) AS labels, properties(n) AS props ORDER BY labels[0], n.id');
            $rels = $neo->run('MATCH (a)-[r]->(b) RETURN elementId(a) AS a, elementId(b) AS b, type(r) AS type, properties(r) AS props ORDER BY type');
        } catch (GraphUnavailableException $e) {
            $this->components->error('Neo4j tidak dapat dihubungi. Jalankan Neo4j lalu php artisan graph:sync terlebih dahulu.');

            return self::FAILURE;
        }

        $key = [];
        $out = ["// JobConnect — dump graph Neo4j (" . now()->format('Y-m-d H:i') . ")",
            '// ' . count($nodes) . ' node, ' . count($rels) . ' relasi. Impor: cypher-shell -u neo4j -p <password> -f ' . basename($this->argument('file')),
            '// Graph dikosongkan dulu agar hasil impor sama persis.',
            'MATCH (n) DETACH DELETE n;', ''];
        foreach ($nodes as $i => $n) {
            $key[$n['eid']] = $i;
            $labels = implode('', array_map(fn ($l) => ':`' . $l . '`', $n['labels']));
            $out[] = "CREATE ({$labels} " . $this->map($n['props'] + ['_dump' => $i]) . ');';
        }
        $out[] = '';
        foreach ($rels as $r) {
            $props = $r['props'] ? ' ' . $this->map($r['props']) : '';
            $out[] = "MATCH (a {_dump: {$key[$r['a']]}}), (b {_dump: {$key[$r['b']]}}) CREATE (a)-[:`{$r['type']}`{$props}]->(b);";
        }
        $out[] = '';
        $out[] = 'MATCH (n) REMOVE n._dump;';

        $path = base_path($this->argument('file'));
        @mkdir(dirname($path), 0775, true);
        file_put_contents($path, implode("\n", $out) . "\n");
        $this->components->info(sprintf('%d node dan %d relasi disimpan ke %s', count($nodes), count($rels), $this->argument('file')));

        return self::SUCCESS;
    }

    /** Ubah array PHP menjadi literal map Cypher. */
    private function map(array $props): string
    {
        $parts = [];
        foreach ($props as $k => $v) {
            $parts[] = '`' . $k . '`: ' . $this->value($v);
        }

        return '{' . implode(', ', $parts) . '}';
    }

    private function value(mixed $v): string
    {
        return match (true) {
            $v === null => 'null',
            is_bool($v) => $v ? 'true' : 'false',
            is_int($v), is_float($v) => (string) $v,
            is_array($v) => '[' . implode(', ', array_map(fn ($x) => $this->value($x), $v)) . ']',
            default => "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], (string) $v) . "'",
        };
    }
}
