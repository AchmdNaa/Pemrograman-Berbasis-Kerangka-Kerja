@extends('layouts.panel')
@section('title', ($item->exists ? 'Edit ' : 'Tambah ') . $cfg['label'])
@section('content')
@php($p = $cfg['pivot'] ?? null)
@php($pivotOptions = $p ? $p['options']() : collect())
<form method="POST" action="{{ $item->exists ? route('admin.master.update', [$cfg['key'], $item->id]) : route('admin.master.store', $cfg['key']) }}" novalidate data-once>
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="row g-4">
        <div class="{{ $p ? 'col-xl-6' : 'col-xl-7' }}">
            <div class="card">
                <div class="card-header"><i class="bi bi-{{ $cfg['icon'] }}"></i> Data {{ strtolower($cfg['label']) }}</div>
                <div class="card-body row g-3">
                    @foreach ($cfg['fields'] as $name => $f)
                        @php($required = in_array('required', $f['rules'], true))
                        <div class="{{ in_array($f['type'], ['textarea', 'url'], true) || $loop->first ? 'col-12' : 'col-md-6' }}">
                            <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">{{ $f['label'] }}</label>
                            @if ($f['type'] === 'select')
                                <select class="form-select @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}">
                                    <option value="">- Pilih -</option>
                                    @foreach ($f['options'] as $k => $v)<option value="{{ $k }}" @selected((string) old($name, $item->{$name}) === (string) $k)>{{ $v }}</option>@endforeach
                                </select>
                            @elseif ($f['type'] === 'textarea')
                                <textarea class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}" rows="4">{{ old($name, $item->{$name}) }}</textarea>
                            @else
                                <input class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $item->{$name}) }}"
                                       type="{{ $f['type'] === 'number' ? 'number' : ($f['type'] === 'url' ? 'url' : 'text') }}" @isset($f['step']) step="{{ $f['step'] }}" @endisset
                                       @if ($f['type'] === 'money') inputmode="numeric" data-rupiah @endif>
                            @endif
                            @include('partials.error', ['name' => $name])
                            @isset($f['hint'])<div class="form-text">{{ $f['hint'] }}</div>@endisset
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @if ($p)
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header"><i class="bi bi-link-45deg"></i> {{ $p['label'] }}</div>
                    <div class="card-body">
                        @error('links')<div class="alert alert-danger small py-2">{{ $message }}</div>@enderror
                        @php($rows = old('links', $links))
                        <div id="link-rows">@foreach ($rows as $i => $row)@include('admin.master.link-row', ['i' => $i, 'row' => $row])@endforeach</div>
                        <template id="link-template">@include('admin.master.link-row', ['i' => '__I__', 'row' => []])</template>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-link"><i class="bi bi-plus-lg"></i> Tambah</button>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-12 d-flex gap-2">
            <a href="{{ route('admin.master.index', $cfg['key']) }}" class="btn btn-light">Batal</a>
            <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
    (() => {
        const wrap = document.getElementById('link-rows');
        if (!wrap) return;
        const tpl = document.getElementById('link-template').innerHTML;
        let n = 1000;
        document.getElementById('add-link').addEventListener('click', () => wrap.insertAdjacentHTML('beforeend', tpl.replaceAll('__I__', n++)));
        wrap.addEventListener('click', e => { if (e.target.closest('.remove-row')) e.target.closest('.link-row').remove(); });
    })();
</script>
@endpush
