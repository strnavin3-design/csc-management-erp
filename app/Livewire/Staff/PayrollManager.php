<?php

namespace App\Livewire\Staff;

use App\Exceptions\AccountingException;
use App\Models\BankAccount;
use App\Models\SalaryRecord;
use App\Models\StaffAttendance;
use App\Models\StaffProfile;
use App\Services\ReferenceGenerator;
use App\Services\TransactionService;
use App\Support\BranchContext;
use App\Support\Money;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Payroll & Salaries')]
class PayrollManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $salaryMonth = '';
    public bool $showModal = false;
    public ?int $staff_profile_id = null;
    public string $commission_bonus = '0.00';
    public string $deductions = '0.00';
    public string $payment_mode = 'bank';
    public ?int $bank_account_id = null;
    public string $remarks = '';

    public function mount(): void
    {
        $this->salaryMonth = now()->format('Y-m');
    }

    public function openGenerate(): void
    {
        abort_unless(auth()->user()->can('payroll.manage'), 403);
        $this->staff_profile_id = StaffProfile::query()->forActiveBranch()->where('status', 'active')->value('id');
        $this->bank_account_id = BankAccount::query()->forActiveBranch()->value('id') ?? BankAccount::query()->value('id');
        $this->commission_bonus = '0.00';
        $this->deductions = '0.00';
        $this->payment_mode = 'bank';
        $this->remarks = '';
        $this->resetValidation();
        $this->showModal = true;
    }

    public function createAndPay(TransactionService $txService): void
    {
        abort_unless(auth()->user()->can('payroll.manage'), 403);
        $this->validate([
            'staff_profile_id' => ['required', 'exists:staff_profiles,id'],
            'salaryMonth' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'commission_bonus' => ['required', 'numeric', 'min:0'],
            'deductions' => ['required', 'numeric', 'min:0'],
            'payment_mode' => ['required', 'in:cash,bank'],
            'bank_account_id' => ['required_if:payment_mode,bank', 'nullable', 'exists:bank_accounts,id'],
            'remarks' => ['nullable', 'string', 'max:400'],
        ]);

        $sp = StaffProfile::query()->with('user')->findOrFail($this->staff_profile_id);
        BranchContext::authorizeBranchAccess($sp->branch_id);

        if (SalaryRecord::query()->where('staff_profile_id', $sp->id)->where('salary_month', $this->salaryMonth)->exists()) {
            $this->addError('staff_profile_id', "Payroll for {$sp->user->name} in {$this->salaryMonth} already exists.");
            return;
        }

        $presentDays = StaffAttendance::query()
            ->where('staff_profile_id', $sp->id)
            ->where('attendance_date', 'like', "{$this->salaryMonth}%")
            ->whereIn('status', ['present', 'half_day'])
            ->count();
        $absentDays = StaffAttendance::query()
            ->where('staff_profile_id', $sp->id)
            ->where('attendance_date', 'like', "{$this->salaryMonth}%")
            ->where('status', 'absent')
            ->count();

        $net = Money::sub(Money::add($sp->base_salary, $this->commission_bonus), $this->deductions);
        if (! Money::isPositive($net)) {
            $this->addError('deductions', 'Net salary must be greater than zero.');
            return;
        }

        try {
            $salExpId = TransactionService::accountByCode(TransactionService::ACC_SALARY_EXPENSE)->id;
            $moneyAccId = $this->payment_mode === 'bank'
                ? BankAccount::query()->findOrFail($this->bank_account_id)->account_id
                : TransactionService::accountByCode(TransactionService::ACC_CASH)->id;

            $payNo = ReferenceGenerator::next('PAY', str_replace('-', '', $this->salaryMonth));
            $tx = $txService->post([
                'branch_id' => $sp->branch_id,
                'transaction_type' => 'salary_payment',
                'transaction_date' => now()->toDateString(),
                'description' => "Salary {$payNo} paid to {$sp->user->name} ({$this->salaryMonth})",
                'payment_mode' => $this->payment_mode,
                'lines' => [
                    ['account_id' => $salExpId, 'debit' => $net, 'memo' => "Salary {$this->salaryMonth}"],
                    ['account_id' => $moneyAccId, 'credit' => $net, 'memo' => 'Salary payout'],
                ],
            ]);

            SalaryRecord::query()->create([
                'payroll_no' => $payNo,
                'staff_profile_id' => $sp->id,
                'branch_id' => $sp->branch_id,
                'financial_transaction_id' => $tx->id,
                'bank_account_id' => $this->payment_mode === 'bank' ? $this->bank_account_id : null,
                'salary_month' => $this->salaryMonth,
                'base_salary' => $sp->base_salary,
                'commission_bonus' => Money::normalize($this->commission_bonus),
                'deductions' => Money::normalize($this->deductions),
                'net_salary' => $net,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'payment_mode' => $this->payment_mode,
                'payment_date' => now()->toDateString(),
                'status' => 'paid',
                'remarks' => $this->remarks ?: null,
                'created_by' => auth()->id(),
            ]);

            $this->showModal = false;
            session()->flash('toast_success', "Salary {$payNo} paid and posted to GL.");
        } catch (AccountingException $e) {
            $this->addError('deductions', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.staff.payroll-manager', [
            'records' => SalaryRecord::query()->forActiveBranch()->with('staffProfile.user', 'branch', 'creator')
                ->orderByDesc('salary_month')->orderByDesc('id')->paginate(15),
            'staffList' => StaffProfile::query()->forActiveBranch()->with('user')->where('status', 'active')->get(),
            'bankAccounts' => BankAccount::query()->where('is_active', true)->get(),
        ]);
    }
}
