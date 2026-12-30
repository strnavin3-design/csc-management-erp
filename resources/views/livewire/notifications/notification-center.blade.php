<div>
    <div class="page-header">
        <h1 class="page-title">Notifications</h1>
        <button wire:click="markAllRead" class="btn btn-sm btn-outline-primary"><i class="bi bi-check2-all me-1"></i>Mark All Read</button>
    </div>
    <div class="erp-card">
        <div class="list-group list-group-flush">
            @forelse($notifications as $n)
            <div class="list-group-item d-flex justify-content-between align-items-start gap-3 {{ $n->read_at ? '' : 'bg-primary bg-opacity-10' }}">
                <div>
                    <div class="fw-semibold">{{ $n->data['title'] ?? 'Alert' }}
                        @if(!$n->read_at)<span class="badge bg-primary ms-1">New</span>@endif
                    </div>
                    <div class="small text-muted">{{ $n->data['message'] ?? '' }}</div>
                    <div class="small text-muted mt-1">{{ $n->created_at->format('d M Y, h:i A') }} ({{ $n->created_at->diffForHumans() }})</div>
                </div>
                <div class="d-flex gap-1">
                    @if(!empty($n->data['action_url']))
                        <a href="{{ $n->data['action_url'] }}" class="btn btn-sm btn-outline-primary">Open</a>
                    @endif
                    @if(!$n->read_at)
                        <button wire:click="markRead('{{ $n->id }}')" class="btn btn-sm btn-outline-secondary">Read</button>
                    @endif
                    <button wire:click="deleteNotification('{{ $n->id }}')" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </div>
            </div>
            @empty
            <div class="p-4 text-center text-muted">No notifications found.</div>
            @endforelse
        </div>
        <div class="p-3">{{ $notifications->links() }}</div>
    </div>
</div>
