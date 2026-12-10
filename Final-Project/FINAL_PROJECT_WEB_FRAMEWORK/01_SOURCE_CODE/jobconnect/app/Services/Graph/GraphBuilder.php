<?php

namespace App\Services\Graph;

/** Menyusun node & edge untuk visualisasi vis-network di halaman Modul B. */
class GraphBuilder
{
    private array $nodes = [];
    private array $edges = [];

    public function node(string $id, string $group, ?string $label): self
    {
        $this->nodes[$id] ??= ['id' => $id, 'group' => $group, 'label' => (string) $label];

        return $this;
    }

    public function edge(string $from, string $to, string $label = '', bool $dashed = false): self
    {
        $key = "{$from}>{$to}>{$label}";
        $this->edges[$key] ??= ['from' => $from, 'to' => $to, 'label' => $label, 'dashes' => $dashed, 'arrows' => 'to'];

        return $this;
    }

    public function toArray(): array
    {
        return ['nodes' => array_values($this->nodes), 'edges' => array_values($this->edges)];
    }
}
