@extends('layouts.panel')
@section('title', 'Data Master · ' . $cfg['label'])
@section('subtitle', 'Data master dipakai bersama oleh lowongan, profil pencari kerja, dan graph Neo4j')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex gap-2 filter">
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari {{ strtolower($cfg['label']) }}..." aria-label="Cari">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('admin.master.create', $cfg['key']) }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah {{ $cfg['label'] }}</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr>
                @foreach ($cfg['columns'] as $col => $label)<th>{{ $label }}</th>@endforeach
                @foreach ($cfg['counts'] ?? [] as $rel => $label)<th class="text-center">{{ $label }}</th>@endforeach
                <th class="text-end">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    @foreach ($cfg['columns'] as $col => $label)
                        @php($f = $cfg['fields'][$col] ?? [])
                        <td class="{{ $loop->first ? 'fw-semibold' : 'small' }}">
                            @if ($loop->first && $cfg['key'] === 'kategori-pekerjaan')<i class="bi bi-{{ $item->icon }} text-primary me-1"></i>@endif
                            @if (($f['type'] ?? '') === 'select'){{ $f['options'][$item->{$col}] ?? $item->{$col} }}
                            @elseif (($f['type'] ?? '') === 'money'){{ $item->{$col} ? rupiah($item->{$col}) : 'Gratis' }}
                            @elseif ($col === 'validity_years'){{ $item->{$col} ?? 'Seumur hidup' }}
                            @else{{ $item->{$col} }}@endif
                        </td>
                    @endforeach
                    @foreach ($cfg['counts'] ?? [] as $rel => $label)<td class="text-center small">{{ $item->{\Illuminate\Support\Str::snake($rel) . '_count'} }}</td>@endforeach
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.master.edit', [$cfg['key'], $item->id]) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.master.destroy', [$cfg['key'], $item->id]) }}" class="d-inline" data-confirm="Hapus {{ strtolower($cfg['label']) }} &quot;{{ $item->name }}&quot;?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($cfg['columns']) + count($cfg['counts'] ?? []) + 1 }}">@include('partials.empty', ['icon' => $cfg['icon'], 'title' => 'Data tidak ditemukan'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
