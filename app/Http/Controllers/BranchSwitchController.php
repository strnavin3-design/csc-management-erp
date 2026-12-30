<?php

namespace App\Http\Controllers;

use App\Support\BranchContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BranchSwitchController extends Controller
{
    public function switch(Request $request): RedirectResponse
    {
        $branchId = $request->input('branch_id', 'all');
        BranchContext::setActiveBranch($branchId === 'all' ? 'all' : (int) $branchId);

        return back()->with('toast_success', 'Active branch view updated.');
    }
}
