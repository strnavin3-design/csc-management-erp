<?php

namespace App\Livewire\Tasks;

use App\Models\Customer;
use App\Models\User;
use App\Models\WorkAssignment;
use App\Models\WorkAssignmentComment;
use App\Notifications\SystemAlertNotification;
use App\Services\AuditService;
use App\Services\ReferenceGenerator;
use App\Support\BranchContext;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Work Assignments')]
class WorkAssignments extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $statusFilter = '';
    public string $priorityFilter = '';
    public bool $showCreateModal = false;
    public bool $showDetailModal = false;
    public ?int $selectedTaskId = null;
    public string $newComment = '';

    public ?int $branch_id = null;
    public string $title = '';
    public string $description = '';
    public string $task_type = 'general';
    public ?int $assigned_to = null;
    public ?int $customer_id = null;
    public string $priority = 'medium';
    public string $due_date = '';

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingPriorityFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $user = auth()->user();
        abort_unless($user->can('tasks.manage') || $user->can('tasks.update_own'), 403);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->reset(['title', 'description', 'customer_id']);
        $this->assigned_to = $user->id;
        $this->task_type = 'field_collection';
        $this->priority = 'medium';
        $this->due_date = now()->addDay()->toDateString();
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function save(): void
    {
        $user = auth()->user();
        $canManage = $user->can('tasks.manage');
        abort_unless($canManage || $user->can('tasks.update_own'), 403);

        $this->title = trim($this->title);
        $this->customer_id = $this->customer_id ?: null;
        $this->due_date = $this->due_date ?: '';

        // Staff without tasks.manage can only create self-assigned follow-up tasks
        if (! $canManage) {
            $this->assigned_to = $user->id;
        }

        $data = $this->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'task_type' => ['required', 'string', 'max:50'],
            'assigned_to' => ['required', 'exists:users,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'due_date' => ['nullable', 'date'],
        ], [
            'title.required' => 'Please enter a task title.',
            'assigned_to.required' => 'Please select a staff member.',
        ]);

        BranchContext::authorizeBranchAccess((int) $this->branch_id);

        $data['due_date'] = $data['due_date'] ?: null;
        $data['task_no'] = ReferenceGenerator::next('TSK');
        $data['assigned_by'] = $user->id;
        $data['status'] = 'pending';

        $task = WorkAssignment::query()->create($data);
        $assignee = User::query()->find($task->assigned_to);
        if ($assignee && $assignee->id !== $user->id) {
            $assignee->notify(new SystemAlertNotification(
                "New Task Assigned: {$task->task_no}",
                $task->title . ($task->due_date ? " (Due: {$task->due_date->format('d M Y')})" : ''),
                $task->priority === 'urgent' ? 'danger' : 'info',
                route('tasks.index'),
                $task->branch_id
            ));
        }

        AuditService::log('created', 'tasks', "Assigned task {$task->task_no} to {$assignee?->name}", $task, $task->task_no);
        $this->showCreateModal = false;
        $msg = "Task {$task->task_no} created and assigned.";
        session()->flash('toast_success', $msg);
        $this->dispatch('toast', type: 'success', message: $msg);
    }

    public function openDetail(int $id): void
    {
        $this->selectedTaskId = $id;
        $this->newComment = '';
        $this->resetValidation();
        $this->showDetailModal = true;
    }

    public function updateStatus(int $id, string $status): void
    {
        if (! in_array($status, ['pending', 'in_progress', 'completed', 'cancelled'], true)) {
            return;
        }
        $task = WorkAssignment::query()->findOrFail($id);
        $user = auth()->user();
        abort_unless($user->can('tasks.manage') || $task->assigned_to === $user->id, 403);

        $task->update([
            'status' => $status,
            'completed_at' => $status === 'completed' ? now() : null,
        ]);

        AuditService::log('updated', 'tasks', "Task {$task->task_no} marked {$status}", $task, $task->task_no);
        $msg = "Task {$task->task_no} marked " . strtoupper(str_replace('_', ' ', $status)) . '.';
        session()->flash('toast_success', $msg);
        $this->dispatch('toast', type: 'success', message: $msg);
    }

    public function addComment(): void
    {
        $this->validate(['newComment' => ['required', 'string', 'max:500']]);
        WorkAssignmentComment::query()->create([
            'work_assignment_id' => $this->selectedTaskId,
            'user_id' => auth()->id(),
            'comment' => $this->newComment,
        ]);
        $this->newComment = '';
        $this->dispatch('toast', type: 'success', message: 'Progress comment added.');
    }

    public function render()
    {
        $user = auth()->user();
        $tasks = WorkAssignment::query()->forActiveBranch($user)
            ->with(['branch', 'assignee', 'assigner', 'customer'])
            ->when(! $user->can('tasks.manage'), fn ($q) => $q->where('assigned_to', $user->id))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->priorityFilter, fn ($q) => $q->where('priority', $this->priorityFilter))
            ->orderByDesc('id')
            ->paginate(12);

        $selected = $this->selectedTaskId ? WorkAssignment::query()->with('comments.user', 'assignee', 'customer', 'loan')->find($this->selectedTaskId) : null;

        return view('livewire.tasks.work-assignments', [
            'tasks' => $tasks,
            'selected' => $selected,
            'branches' => BranchContext::accessibleBranches(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'customers' => Customer::query()->forActiveBranch()->where('is_active', true)->orderBy('full_name')->get(),
            'canAssignOthers' => $user->can('tasks.manage'),
        ]);
    }
}
