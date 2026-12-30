<div>
    <div class="page-header">
        <div><h1 class="page-title">System Settings</h1><p class="text-muted small mb-0">Organization identity, GSTIN, approval thresholds, receipt footer, and compliance notices.</p></div>
    </div>

    <div class="erp-card p-4">
        <form wire:submit="save" class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Organization / CSC Name *</label><input wire:model="company_name" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tagline</label><input wire:model="company_tagline" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Support Phone</label><input wire:model="company_phone" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Support Email</label><input type="email" wire:model="company_email" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">GSTIN</label><input wire:model="company_gstin" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">CSC Network ID</label><input wire:model="csc_network_id" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Expense Approval Threshold (₹)</label><input type="number" step="0.01" wire:model="expense_approval_threshold" class="form-control form-control-sm"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Low Wallet Alert Threshold (₹)</label><input type="number" step="0.01" wire:model="low_wallet_threshold" class="form-control form-control-sm"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Head Office Address</label><input wire:model="company_address" class="form-control form-control-sm"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Receipt Footer Message</label><textarea wire:model="receipt_footer" rows="2" class="form-control form-control-sm"></textarea></div>
            <div class="col-12"><label class="form-label small fw-semibold">AEPS Compliance Notice</label><textarea wire:model="aeps_notice" rows="2" class="form-control form-control-sm"></textarea></div>
            <div class="col-12 text-end"><button type="submit" class="btn btn-erp btn-sm px-4"><i class="bi bi-check2-circle me-1"></i>Save Settings</button></div>
        </form>
    </div>
</div>
