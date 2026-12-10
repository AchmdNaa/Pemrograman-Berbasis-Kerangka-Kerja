@extends('layouts.panel')
@section('title', 'Notifikasi')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-bell"></i> Semua notifikasi</span>
        <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="btn btn-sm btn-outline-primary"><i class="bi bi-check2-all"></i> Tandai semua dibaca</button></form>
    </div>
    <div class="list-group list-group-flush">
        @php($icons = ['success' => ['check-circle-fill', 'success'], 'danger' => ['x-circle-fill', 'danger'], 'warning' => ['exclamation-triangle-fill', 'warning'], 'application' => ['file-earmark-person-fill', 'primary'], 'info' => ['info-circle-fill', 'info']])
        @forelse ($notifications as $n)
            @php([$ic, $color] = $icons[$n->type] ?? $icons['info'])
            <form method="POST" action="{{ route('notifications.open', $n) }}" class="list-group-item p-0 notif-item {{ $n->read_at ? '' : 'unread' }}">
                @csrf
                <button class="btn w-100 text-start d-flex gap-3 p-3 border-0 rounded-0">
                    <i class="bi bi-{{ $ic }} text-{{ $color }} fs-4"></i>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between"><strong>{{ $n->title }}</strong><span class="small text-muted text-nowrap ms-2">{{ $n->created_at->diffForHumans() }}</span></div>
                        <div class="small text-secondary">{{ $n->message }}</div>
                    </div>
                    @unless ($n->read_at)<span class="notif-dot mt-2"></span>@endunless
                </button>
            </form>
        @empty
            @include('partials.empty', ['icon' => 'bell-slash', 'title' => 'Belum ada notifikasi'])
        @endforelse
    </div>
</div>
<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
