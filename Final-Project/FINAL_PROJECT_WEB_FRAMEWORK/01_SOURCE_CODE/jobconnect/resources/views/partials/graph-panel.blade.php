{{-- Panel hasil Modul B: graph (vis-network) + kueri Cypher yang dipakai.
     Parameter: $result (array dari GraphQueries), $title, $id (unik per halaman), $height --}}
@php($gid = $id ?? 'g' . substr(md5($title ?? 'graph'), 0, 6))
<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span><i class="bi bi-diagram-3"></i> {{ $title ?? 'Graph' }}</span>
        <span class="d-flex gap-2 align-items-center">
            <span class="badge {{ ($result['engine'] ?? '') === 'GDS' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ($result['engine'] ?? '') === 'GDS' ? 'Neo4j GDS' : 'Cypher' }}</span>
            @isset($ms)<span class="small text-muted fw-normal">{{ $ms }} ms</span>@endisset
        </span>
    </div>
    @if (! empty($result['graph']['nodes']))
        <div id="{{ $gid }}" class="graph-box" style="height: {{ $height ?? 420 }}px"></div>
    @endif
    <div class="card-footer bg-white">
        <details>
            <summary class="small fw-semibold"><i class="bi bi-code-slash"></i> Lihat kueri Cypher</summary>
            <div class="position-relative mt-2">
                <button type="button" class="btn btn-sm btn-light position-absolute top-0 end-0 m-1" onclick="navigator.clipboard.writeText(this.nextElementSibling.innerText); this.innerHTML='<i class=\'bi bi-check2\'></i> Tersalin'"><i class="bi bi-clipboard"></i> Salin</button>
                <pre class="cypher">{{ $result['cypher'] ?? '' }}</pre>
            </div>
            <div class="small text-muted">Salin ke <a href="{{ config('services.neo4j.browser_url') }}" target="_blank" rel="noopener">Neo4j Browser</a> untuk mengubah dan menjalankan kueri saat demo.</div>
        </details>
    </div>
</div>
@if (! empty($result['graph']['nodes']))
    @push('scripts')
        <script>
            window.JC_GRAPHS = window.JC_GRAPHS || [];
            window.JC_GRAPHS.push({ el: @json($gid), data: @json($result['graph']) });
        </script>
    @endpush
@endif
