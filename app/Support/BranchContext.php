<?php

namespace App\Support;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

final class BranchContext
{
    public const SESSION_KEY = 'active_branch_id';

    public static function user(?User $user = null): ?User
    {
        return $user ?? Auth::user();
    }

    public static function canAccessAllBranches(?User $user = null): bool
    {
        $user = self::user($user);

        return $user ? $user->hasAnyRole(['super_admin', 'admin']) : false;
    }

    /**
     * Returns allowed branch IDs for the given user.
     *
     * @return Collection<int, int>
     */
    public static function allowedBranchIds(?User $user = null): Collection
    {
        $user = self::user($user);
        if (! $user) {
            return collect();
        }

        if (self::canAccessAllBranches($user)) {
            return Branch::query()->pluck('id');
        }

        $ids = $user->branches()->pluck('branches.id');
        if ($user->branch_id && ! $ids->contains($user->branch_id)) {
            $ids->push($user->branch_id);
        }

        return $ids->unique()->values();
    }

    /**
     * Returns null when Super Admin / Admin is viewing "All Branches".
     * Always returns an integer branch ID for branch-scoped roles.
     */
    public static function activeBranchId(?User $user = null): ?int
    {
        $user = self::user($user);
        if (! $user) {
            return null;
        }

        $sessionBranch = Session::get(self::SESSION_KEY);

        if (self::canAccessAllBranches($user)) {
            if ($sessionBranch === 'all' || $sessionBranch === null || $sessionBranch === '') {
                return null;
            }
            $id = (int) $sessionBranch;

            return Branch::query()->whereKey($id)->exists() ? $id : null;
        }

        $allowed = self::allowedBranchIds($user);
        if ($sessionBranch && $allowed->contains((int) $sessionBranch)) {
            return (int) $sessionBranch;
        }

        return $user->branch_id ?: $allowed->first();
    }

    /**
     * Returns a concrete branch ID suitable for creating new records.
     */
    public static function requiredBranchId(?User $user = null): int
    {
        $active = self::activeBranchId($user);
        if ($active) {
            return $active;
        }

        $user = self::user($user);
        if ($user?->branch_id) {
            return (int) $user->branch_id;
        }

        $headOffice = Branch::query()->where('is_head_office', true)->value('id');

        return (int) ($headOffice ?: Branch::query()->orderBy('id')->value('id'));
    }

    public static function setActiveBranch(int|string $branchId, ?User $user = null): void
    {
        $user = self::user($user);
        if (! $user) {
            return;
        }

        if ($branchId === 'all' && self::canAccessAllBranches($user)) {
            Session::put(self::SESSION_KEY, 'all');

            return;
        }

        $id = (int) $branchId;
        if (self::canAccessAllBranches($user) || self::allowedBranchIds($user)->contains($id)) {
            Session::put(self::SESSION_KEY, $id);
        }
    }

    public static function authorizeBranchAccess(int $branchId, ?User $user = null): void
    {
        $user = self::user($user);
        if (! $user) {
            abort(403, 'Authentication required.');
        }

        if (! self::canAccessAllBranches($user) && ! self::allowedBranchIds($user)->contains($branchId)) {
            abort(403, 'You do not have access to this branch.');
        }
    }

    /**
     * @return Collection<int, Branch>
     */
    public static function accessibleBranches(?User $user = null): Collection
    {
        $user = self::user($user);
        if (! $user) {
            return collect();
        }

        if (self::canAccessAllBranches($user)) {
            return Branch::query()->where('is_active', true)->orderByDesc('is_head_office')->orderBy('name')->get();
        }

        return Branch::query()
            ->whereIn('id', self::allowedBranchIds($user))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }
}
