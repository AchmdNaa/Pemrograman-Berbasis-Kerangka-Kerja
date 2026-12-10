<?php

namespace App\Observers;

use App\Services\Graph\GraphSyncService;
use Illuminate\Database\Eloquent\Model;

/**
 * B1: setiap kali data MySQL dibuat/diubah/dihapus, perubahan disalin ke Neo4j dengan MERGE.
 * Perubahan relasi pivot (skill, prasyarat) memicu `touch()` di controller sehingga event `saved` juga terpanggil.
 * Jika Neo4j mati, GraphSyncService hanya mencatat log — Modul A tetap berjalan.
 */
class GraphObserver
{
    public function __construct(private GraphSyncService $sync)
    {
    }

    public function saved(Model $model): void
    {
        $this->sync->sync($model);
    }

    public function deleted(Model $model): void
    {
        $this->sync->remove($model);
    }
}
