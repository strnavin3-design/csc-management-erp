<?php

namespace App\Livewire\Staff;

use App\Models\StaffAttendance;
use App\Models\StaffProfile;
use App\Models\User;
use App\Services\AuditService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Staff & Attendance')]
class StaffManager extends Component
{
    public string $tab = 'directory'; // directory, attendance
    public string $attendanceDate = '';
    public bool $showModal = false;
    public ?int $editingId = null;

    public ?int $user_id = null;
    public ?int $branch_id = null;
    public string $employee_code = '';
    public string $designation = '';
    public string $joining_date = '';
    public string $base_salary = '15000.00';
    public string $commission_rate = '0.00';
    public string $emergency_contact = '';
    public string $emergency_phone = '';
    public string $bank_name = '';
    public string $bank_account_last4 = '';
    public string $status = 'active';

    public function mount(): void
    {
        $this->attendanceDate = now()->toDateString();
        $this->joining_date = now()->toDateString();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()->can('staff.manage'), 403);
        $this->reset(['editingId', 'user_id', 'employee_code', 'designation', 'emergency_contact', 'emergency_phone', 'bank_name', 'bank_account_last4']);
        $this->branch_id = BranchContext::requiredBranchId();
        $this->joining_date = now()->toDateString();
        $this->base_salary = '15000.00';
        $this->commission_rate = '0.00';
        $this->status = 'active';
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()->can('staff.manage'), 403);
        $sp = StaffProfile::query()->findOrFail($id);
        $this->editingId = $sp->id;
        $this->user_id = $sp->user_id;
        $this->branch_id = $sp->branch_id;
        $this->employee_code = $sp->employee_code;
        $this->designation = $sp->designation;
        $this->joining_date = $sp->joining_date->format('Y-m-d');
        $this->base_salary = (string) $sp->base_salary;
        $this->commission_rate = (string) $sp->commission_rate;
        $this->emergency_contact = (string) $sp->emergency_contact;
        $this->emergency_phone = (string) $sp->emergency_phone;
        $this->bank_name = (string) $sp->bank_name;
        $this->bank_account_last4 = (string) $sp->bank_account_last4;
        $this->status = $sp->status;
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('staff.manage'), 403);
        $data = $this->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:staff_profiles,user_id,' . ($this->editingId ?? 'NULL')],
            'branch_id' => ['required', 'exists:branches,id'],
            'employee_code' => ['required', 'string', 'max:30', 'unique:staff_profiles,employee_code,' . ($this->editingId ?? 'NULL')],
            'designation' => ['required', 'string', 'max:100'],
            'joining_date' => ['required', 'date'],
            'base_salary' => ['required', 'numeric', 'min:0'],
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'emergency_contact' => ['nullable', 'string', 'max:100'],
            'emergency_phone' => ['nullable', 'string', 'max:25'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_account_last4' => ['nullable', 'string', 'max:10'],
            'status' => ['required', 'in:active,on_leave,resigned,terminated'],
        ]);
        $data['base_salary'] = Money::normalize($data['base_salary']);

        if ($this->editingId) {
            $sp = StaffProfile::query()->findOrFail($this->editingId);
            $sp->update($data);
            AuditService::log('updated', 'staff', "Updated staff profile {$sp->employee_code}", $sp, $sp->employee_code);
        } else {
            $sp = StaffProfile::query()->create($data);
            AuditService::log('created', 'staff', "Created staff profile {$sp->employee_code}", $sp, $sp->employee_code);
        }

        $this->showModal = false;
        session()->flash('toast_success', 'Staff profile saved.');
    }

    public function markAttendance(int $staffId, string $status): void
    {
        abort_unless(auth()->user()->can('attendance.manage'), 403);
        if (! in_array($status, ['present', 'absent', 'half_day', 'leave', 'holiday'], true)) {
            return;
        }
        $sp = StaffProfile::query()->findOrFail($staffId);
        BranchContext::authorizeBranchAccess($sp->branch_id);

        StaffAttendance::query()->updateOrCreate(
            ['staff_profile_id' => $sp->id, 'attendance_date' => $this->attendanceDate],
            [
                'branch_id' => $sp->branch_id,
                'status' => $status,
                'check_in' => $status === 'present' ? now()->format('H:i:s') : null,
                'marked_by' => auth()->id(),
            ]
        );
    }

    public function render()
    {
        $staff = StaffProfile::query()->forActiveBranch()->with('user.roles', 'branch')->orderBy('employee_code')->get();
        $attendanceMap = StaffAttendance::query()
            ->whereDate('attendance_date', $this->attendanceDate)
            ->get()->keyBy('staff_profile_id');

        $unlinkedUsers = User::query()->whereDoesntHave('staffProfile')->orderBy('name')->get();

        return view('livewire.staff.staff-manager', [
            'staff' => $staff,
            'attendanceMap' => $attendanceMap,
            'unlinkedUsers' => $unlinkedUsers,
            'branches' => BranchContext::accessibleBranches(),
        ]);
    }
}
