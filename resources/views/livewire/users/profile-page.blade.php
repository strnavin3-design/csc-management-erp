<div>
    <div class="page-header"><h1 class="page-title">My Profile &amp; Security</h1></div>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="erp-card p-4">
                <h6 class="fw-bold mb-3">Profile Information</h6>
                <form wire:submit="updateProfile" class="d-grid gap-3">
                    <div><label class="form-label small fw-semibold">Name</label><input wire:model="name" class="form-control form-control-sm">@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Email</label><input value="{{ $user->email }}" class="form-control form-control-sm" disabled></div>
                    <div><label class="form-label small fw-semibold">Role / Branch</label><input value="{{ $user->role_label }} · {{ $user->branch?->name }}" class="form-control form-control-sm" disabled></div>
                    <div><label class="form-label small fw-semibold">Phone</label><input wire:model="phone" class="form-control form-control-sm"></div>
                    <button class="btn btn-erp btn-sm">Update Profile</button>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <div class="erp-card p-4">
                <h6 class="fw-bold mb-3">Change Password</h6>
                <form wire:submit="updatePassword" class="d-grid gap-3">
                    <div><label class="form-label small fw-semibold">Current Password</label><input type="password" wire:model="current_password" class="form-control form-control-sm">@error('current_password')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">New Password</label><input type="password" wire:model="new_password" class="form-control form-control-sm">@error('new_password')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label small fw-semibold">Confirm New Password</label><input type="password" wire:model="new_password_confirmation" class="form-control form-control-sm"></div>
                    <button class="btn btn-outline-primary btn-sm">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
