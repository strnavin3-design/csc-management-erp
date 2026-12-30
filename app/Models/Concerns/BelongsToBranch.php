<?php

namespace App\Models\Concerns;

use App\Models\Branch;
use App\Models\User;
use App\Support\BranchContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToBranch
{
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function scopeForActiveBranch(Builder $query, ?User $user = null): Builder
    {
        $activeBranch = BranchContext::activeBranchId($user);
        if ($activeBranch !== null) {
            return $query->where($this->getTable() . '.branch_id', $activeBranch);
        }

        if (! BranchContext::canAccessAllBranches($user)) {
            $allowed = BranchContext::allowedBranchIds($user);
            return $query->whereIn($this->getTable() . '.branch_id', $allowed);
        }

        return $query;
    }

    public function scopeForBranch(Builder $query, ?int $branchId): Builder
    {
        return $branchId ? $query->where($this->getTable() . '.branch_id', $branchId) : $query;
    }
}
