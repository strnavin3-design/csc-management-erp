<div>
    <div class="page-header">
        <div><h1 class="page-title">Work Assignments &amp; Field Tasks</h1><p class="text-muted small mb-0">Assign field visits, KYC checks, document deliveries, and follow-ups with automatic notifications.</p></div>
        @if(auth()->user()->can('tasks.manage') || auth()->user()->can('tasks.update_own'))
            <button type="button" wire:click="openCreate" class="btn btn-erp btn-sm"><i class="bi bi-plus-lg me-1"></i>{{ $canAssignOthers ? 'Assign Task' : 'Add Work / Follow-up' }}</button>
        @endif
    </div>

    <div class="erp-card mb-3 p-3 d-flex flex-wrap gap-2">
        <select wire:model.live="statusFilter" class="form-select form-select-sm" style="max-width:170px;"><option value="">All Status</option><option value="pending">Pending</option><option value="in_progress">In Progress</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select>
        <select wire:model.live="priorityFilter" class="form-select form-select-sm" style="max-width:170px;"><option value="">All Priorities</option><option value="urgent">Urgent</option><option value="high">High</option><option value="medium">Medium</option><option value="low">Low</option></select>
    </div>

    <div class="erp-card">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Task No</th><th>Title</th><th>Assignee</th><th>Customer</th><th>Priority</th><th>Due</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($tasks as $t)
                    <tr wire:key="task-{{ $t->id }}">
                        <td class="font-monospace small">{{ $t->task_no }}</td>
                        <td><div class="fw-semibold">{{ $t->title }}</div><div class="small text-muted">{{ strtoupper(str_replace('_', ' ', $t->task_type)) }} · {{ $t->branch?->code }}</div></td>
                        <td class="small">{{ $t->assignee?->name }}</td>
                        <td class="small">{{ $t->customer?->full_name ?? '-' }}</td>
                        <td><span class="badge {{ $t->priority === 'urgent' ? 'badge-soft-danger' : ($t->priority === 'high' ? 'badge-soft-warning' : 'badge-soft-info') }}">{{ strtoupper($t->priority) }}</span></td>
                        <td class="small text-nowrap">{{ $t->due_date?->format('d M Y') ?? '-' }}</td>
                        <td><span class="badge {{ $t->status === 'completed' ? 'badge-soft-success' : ($t->status === 'in_progress' ? 'badge-soft-primary' : 'badge-soft-warning') }}">{{ strtoupper(str_replace('_', ' ', $t->status)) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if($t->status !== 'completed')
                                <button type="button" wire:click="updateStatus({{ $t->id }}, 'completed')" class="btn btn-sm btn-outline-success py-0 px-2" title="Complete"><i class="bi bi-check2"></i></button>
                            @endif
                            <button type="button" wire:click="openDetail({{ $t->id }})" class="btn btn-sm btn-outline-secondary py-0 px-2"><i class="bi bi-chat-dots"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No tasks found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $tasks->links() }}</div>
    </div>

    @if($showCreateModal)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $canAssignOthers ? 'Assign Work Task' : 'Add Self Follow-up Task' }}</h6><button type="button" wire:click="$set('showCreateModal', false)" class="btn-close"></button></div>
            <form wire:submit="save" novalidate>
                <div class="lw-modal-body row g-3">
                    @if($errors->any())
                        <div class="col-12">
                            <div class="alert alert-danger py-2 px-3 small mb-0">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0 ps-3 mt-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                            </div>
                        </div>
                    @endif
                    <div class="col-12"><label class="form-label small fw-semibold">Task Title *</label><input wire:model="title" placeholder="e.g. Collect documents from customer" class="form-control form-control-sm @error('title') is-invalid @enderror">@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Branch *</label><select wire:model="branch_id" class="form-select form-select-sm @error('branch_id') is-invalid @enderror">@foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->code }}</option>@endforeach</select>@error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Assign To *</label>
                        @if($canAssignOthers)
                            <select wire:model="assigned_to" class="form-select form-select-sm @error('assigned_to') is-invalid @enderror"><option value="">-- Select Staff --</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->role_label }})</option>@endforeach</select>
                        @else
                            <input class="form-control form-control-sm" value="{{ auth()->user()->name }} (Self)" disabled>
                        @endif
                        @error('assigned_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Type</label><select wire:model="task_type" class="form-select form-select-sm"><option value="field_collection">Field Collection</option><option value="kyc_verification">KYC Verification</option><option value="document_delivery">Document Delivery</option><option value="service_followup">Service Follow-up</option><option value="bank_deposit">Bank Deposit</option><option value="audit">Branch Audit</option><option value="general">General</option></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Priority</label><select wire:model="priority" class="form-select form-select-sm"><option value="low">Low</option><option value="medium">Medium</option><option value="high">High</option><option value="urgent">Urgent</option></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Due Date</label><input type="date" wire:model="due_date" class="form-control form-control-sm @error('due_date') is-invalid @enderror">@error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Customer (Optional)</label><select wire:model="customer_id" class="form-select form-select-sm"><option value="">-- None --</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->full_name }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Instructions</label><textarea wire:model="description" rows="2" class="form-control form-control-sm @error('description') is-invalid @enderror"></textarea>@error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                </div>
                <div class="lw-modal-footer">
                    <button type="button" wire:click="$set('showCreateModal', false)" class="btn btn-sm btn-light border">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-erp" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">{{ $canAssignOthers ? 'Assign Task' : 'Add Work' }}</span>
                        <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if($showDetailModal && $selected)
    <div class="lw-modal-backdrop">
        <div class="lw-modal-dialog">
            <div class="lw-modal-header"><h6 class="fw-bold mb-0">{{ $selected->task_no }} — {{ $selected->title }}</h6><button type="button" wire:click="$set('showDetailModal', false)" class="btn-close"></button></div>
            <div class="lw-modal-body">
                <p class="small text-muted">{{ $selected->description }}</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach(['pending', 'in_progress', 'completed', 'cancelled'] as $st)
                        <button type="button" wire:click="updateStatus({{ $selected->id }}, '{{ $st }}')" class="btn btn-sm {{ $selected->status === $st ? 'btn-primary' : 'btn-outline-secondary' }}">{{ strtoupper(str_replace('_', ' ', $st)) }}</button>
                    @endforeach
                </div>
                <hr>
                <h6 class="small fw-bold text-uppercase text-muted">Progress Updates</h6>
                <div class="d-grid gap-2 mb-3">
                    @forelse($selected->comments as $cm)
                    <div class="p-2 bg-light border rounded small"><strong>{{ $cm->user?->name }}</strong> · <span class="text-muted">{{ $cm->created_at->diffForHumans() }}</span><div class="mt-1">{{ $cm->comment }}</div></div>
                    @empty
                    <div class="small text-muted">No comments yet.</div>
                    @endforelse
                </div>
                <form wire:submit="addComment" class="d-flex gap-2" novalidate>
                    <input wire:model="newComment" placeholder="Add progress update..." class="form-control form-control-sm @error('newComment') is-invalid @enderror">
                    <button type="submit" class="btn btn-sm btn-erp">Post</button>
                </form>
                @error('newComment')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    @endif
</div>
