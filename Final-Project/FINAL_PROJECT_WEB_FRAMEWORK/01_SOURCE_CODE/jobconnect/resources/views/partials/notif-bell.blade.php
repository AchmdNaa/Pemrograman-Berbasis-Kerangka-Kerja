@php($unread = auth()->user()->unreadNotificationsCount())
@php($latestNotifs = auth()->user()->userNotifications()->take(6)->get())
<div class="dropdown">
    <button class="btn btn-light position-relative rounded-circle" data-bs-toggle="dropdown" aria-label="Notifikasi" style="width:40px;height:40px">
        <i class="bi bi-bell"></i>
        @if ($unread)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.65rem">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
    </button>
    <div class="dropdown-menu dropdown-menu-end p-0 dropdown-notif shadow">
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
            <strong>Notifikasi</strong>
            @if ($unread)
                <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="btn btn-link btn-sm p-0">Tandai semua dibaca</button></form>
            @endif
        </div>
        @forelse ($latestNotifs as $n)
            <form method="POST" action="{{ route('notifications.open', $n) }}">
                @csrf
                <button class="dropdown-item notif-item px-3 py-2 border-bottom text-wrap {{ $n->read_at ? '' : 'unread' }}">
                    <div class="d-flex gap-2">
                        @unless ($n->read_at)<span class="notif-dot mt-2"></span>@endunless
                        <div>
                            <div class="fw-semibold small">{{ $n->title }}</div>
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($n->message, 90) }}</div>
                            <div class="text-muted" style="font-size:.7rem">{{ $n->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                </button>
            </form>
        @empty
            <div class="text-center text-muted small py-4">Belum ada notifikasi.</div>
        @endforelse
        <a href="{{ route('notifications.index') }}" class="d-block text-center small py-2">Lihat semua</a>
    </div>
</div>
