<?php

namespace App\Livewire\Accounting;

use App\Services\ReportService;
use App\Support\BranchContext;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Trial Balance & Financial Statements')]
class FinancialStatements extends Component
{
    public string $tab = 'trial_balance'; // trial_balance, pnl, balance_sheet
    public string $fromDate = '';
    public string $toDate = '';

    public function mount(): void
    {
        $this->fromDate = now()->startOfMonth()->toDateString();
        $this->toDate = now()->toDateString();
    }

    public function render()
    {
        $branchId = BranchContext::activeBranchId();

        return view('livewire.accounting.financial-statements', [
            'tb' => ReportService::trialBalance($branchId, $this->toDate),
            'pnl' => ReportService::profitAndLoss($branchId, $this->fromDate, $this->toDate),
            'bs' => ReportService::balanceSheet($branchId, $this->toDate),
            'branchId' => $branchId,
        ]);
    }
}
