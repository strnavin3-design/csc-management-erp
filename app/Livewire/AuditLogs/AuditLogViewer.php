<?php

namespace App\Livewire\AuditLogs;

use App\Models\AuditLog;
use App\Support\BranchContext;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Audit Logs')]
class AuditLogViewer extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';
    public string $actionFilter = '';
    public string $moduleFilter = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $branchId = BranchContext::activeBranchId();
        $logs = AuditLog::query()->with('user', 'branch')
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->when($this->search, fn ($q) => $q->where('description', 'like', "%{$this->search}%")->orWhere('reference_no', 'like', "%{$this->search}%"))
            ->when($this->actionFilter, fn ($q) => $q->where('action', $this->actionFilter))
            ->when($this->moduleFilter, fn ($q) => $q->where('module', $this->moduleFilter))
            ->orderByDesc('id')
            ->paginate(20);

        $modules = AuditLog::query()->select('module')->distinct()->pluck('module')->filter()->sort();

        return view('livewire.audit-logs.audit-log-viewer', compact('logs', 'modules'));
    }
}
