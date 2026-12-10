<div class="card mb-4 border-start border-4 border-warning">
    <div class="card-body d-flex gap-3 align-items-center">
        <i class="bi bi-cloud-slash fs-2 text-warning"></i>
        <div>
            <div class="fw-semibold">{{ $error }}</div>
            @if (auth()->user()?->isAdmin())
                <div class="small text-muted">Pastikan Neo4j berjalan dan kredensial NEO4J_* di .env benar, lalu jalankan <code>php artisan graph:sync</code>.</div>
            @endif
        </div>
    </div>
</div>
