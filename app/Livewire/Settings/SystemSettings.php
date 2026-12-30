<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use App\Services\AuditService;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('System Settings')]
class SystemSettings extends Component
{
    public string $company_name = '';
    public string $company_tagline = '';
    public string $company_phone = '';
    public string $company_email = '';
    public string $company_address = '';
    public string $company_gstin = '';
    public string $csc_network_id = '';
    public string $expense_approval_threshold = '10000.00';
    public string $low_wallet_threshold = '2000.00';
    public string $receipt_footer = '';
    public string $aeps_notice = '';

    public function mount(): void
    {
        $this->company_name = (string) Setting::getValue('company_name', '');
        $this->company_tagline = (string) Setting::getValue('company_tagline', '');
        $this->company_phone = (string) Setting::getValue('company_phone', '');
        $this->company_email = (string) Setting::getValue('company_email', '');
        $this->company_address = (string) Setting::getValue('company_address', '');
        $this->company_gstin = (string) Setting::getValue('company_gstin', '');
        $this->csc_network_id = (string) Setting::getValue('csc_network_id', '');
        $this->expense_approval_threshold = (string) Setting::getValue('expense_approval_threshold', '10000.00');
        $this->low_wallet_threshold = (string) Setting::getValue('low_wallet_threshold', '2000.00');
        $this->receipt_footer = (string) Setting::getValue('receipt_footer', '');
        $this->aeps_notice = (string) Setting::getValue('aeps_notice', '');
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('settings.manage'), 403);
        $this->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'company_email' => ['nullable', 'email', 'max:150'],
            'expense_approval_threshold' => ['required', 'numeric', 'min:0'],
            'low_wallet_threshold' => ['required', 'numeric', 'min:0'],
        ]);

        Setting::setValue('company_name', $this->company_name, 'general');
        Setting::setValue('company_tagline', $this->company_tagline, 'general');
        Setting::setValue('company_phone', $this->company_phone, 'general');
        Setting::setValue('company_email', $this->company_email, 'general');
        Setting::setValue('company_address', $this->company_address, 'general');
        Setting::setValue('company_gstin', $this->company_gstin, 'general');
        Setting::setValue('csc_network_id', $this->csc_network_id, 'general');
        Setting::setValue('expense_approval_threshold', $this->expense_approval_threshold, 'finance', 'decimal');
        Setting::setValue('low_wallet_threshold', $this->low_wallet_threshold, 'finance', 'decimal');
        Setting::setValue('receipt_footer', $this->receipt_footer, 'receipts');
        Setting::setValue('aeps_notice', $this->aeps_notice, 'compliance');

        AuditService::log('updated', 'settings', 'Updated system ERP settings');
        session()->flash('toast_success', 'Settings saved and cache refreshed.');
    }

    public function render()
    {
        return view('livewire.settings.system-settings');
    }
}
