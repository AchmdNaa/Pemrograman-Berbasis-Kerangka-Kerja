@extends('layouts.panel')
@section('title', 'Pekerjaan Mirip')
@section('subtitle', 'Alternatif pekerjaan dengan kebutuhan skill paling mirip (Node Similarity / Jaccard)')
@include('graph._vis')
@section('content')
<form method="GET" class="card mb-4 filter">
    <div class="card-body row g-2 align-items-end">
        <div class="col-md-6"><label class="form-label small" for="pekerjaan">Pekerjaan</label>
            <select class="form-select" id="pekerjaan" name="pekerjaan" onchange="this.form.submit()">@foreach ($jobs as $j)<option value="{{ $j->id }}" @selected($j->id === $job->id)>{{ $j->name }}</option>@endforeach</select></div>
        <div class="col-md-6 text-md-end">@include('graph._owner', ['q' => 'Q8'])</div>
    </div>
</form>
@if ($error)
    @include('partials.graph-error')
@else
    <div class="row g-4">
        <div class="col-xl-6">
            @forelse ($result['rows'] as $r)
                <div class="card mb-3"><div class="card-body d-flex gap-3 align-items-center">
                    <div class="score-ring" style="--p: {{ round($r['kemiripan'] * 100) }}"><span>{{ round($r['kemiripan'] * 100) }}%</span></div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $r['pekerjaan'] }} <span class="badge text-bg-light border">{{ \App\Models\JobCategory::LEVELS[$r['level']] ?? $r['level'] }}</span></div>
                        <div class="d-flex flex-wrap gap-1 mt-1">@foreach ($r['skill_sama'] as $s)<span class="skill-chip ok">{{ $s }}</span>@endforeach</div>
                        <div class="mt-2 small"><a href="{{ route('jobs.index', ['category' => \Illuminate\Support\Str::slug($r['pekerjaan'])]) }}">Lihat lowongan</a> · <a href="{{ route('seeker.skill-gap', ['pekerjaan' => $r['id']]) }}">Skill gap</a></div>
                    </div>
                </div></div>
            @empty
                <div class="card">@include('partials.empty', ['title' => 'Tidak ada pekerjaan yang mirip'])</div>
            @endforelse
        </div>
        <div class="col-xl-6">@include('partials.graph-panel', ['title' => 'Skill yang sama', 'id' => 'g-mirip', 'height' => 480])</div>
    </div>
@endif
@endsection
