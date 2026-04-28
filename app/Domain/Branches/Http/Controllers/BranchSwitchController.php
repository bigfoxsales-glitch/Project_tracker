<?php

namespace App\Domain\Branches\Http\Controllers;

use App\Domain\Branches\Models\Branch;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BranchSwitchController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate(['branch_id' => ['required','exists:branches,id']]);
        $branch = Branch::active()->findOrFail($data['branch_id']);
        session(['active_branch_id' => $branch->id]);
        return back()->with('success', 'Branch switched to '.$branch->name.'.');
    }
}
