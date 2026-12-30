<div class="dropdown">
    <button class="btn btn-sm btn-light border position-relative rounded-circle" style="width:36px;height:36px;" data-bs-toggle="dropdown" type="button" aria-label="Notifications">
        <i class="bi bi-bell"></i>
        @if($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>
    <div class="dropdown-menu dropdown-menu-end shadow border p-0" style="width: 320px;">
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
            <span class="fw-semibold small">Notifications ({{ $unreadCount }})</span>
            @if($unreadCount > 0)
                <button wire:click="markAllRead" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size:0.75rem;">Mark all read</button>
            @endif
        </div>
        <div style="max-height: 280px; overflow-y: auto;">
            @forelse($latest as $n)
                <div class="px-3 py-2 border-bottom {{ $n->read_at ? '' : 'bg-primary bg-opacity-10' }}">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div class="fw-semibold small">{{ $n->data['title'] ?? 'Notification' }}</div>
                        @if(!$n->read_at)
                            <button wire:click="markAsRead('{{ $n->id }}')" class="btn btn-sm p-0 text-primary" title="Mark read"><i class="bi bi-check2"></i></button>
                        @endif
                    </div>
                    <div class="small text-muted">{{ $n->data['message'] ?? '' }}</div>
                    <div class="text-muted" style="font-size:0.7rem;">{{ $n->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <div class="p-3 text-center small text-muted">No notifications yet.</div>
            @endforelse
        </div>
        <a href="{{ route('notifications.index') }}" class="dropdown-item text-center small py-2 text-primary fw-semibold">View All Notifications</a>
    </div>
</div>
