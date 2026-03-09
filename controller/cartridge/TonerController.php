<?php

namespace App\Http\Controllers\indore\cartridge;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\indorereport\scanissue\scan_issue;
use App\Models\indore\call_log_mgm\scan_issue_chat;
use App\Models\indore\cartridge\Toner;
use Illuminate\Support\Str;

class TonerController extends Controller
{
    public function tonerDashboard()
    {
        $total_toners = Toner::all()->count();
        return view('indore.cartridge.dashboard', compact('total_toners'));
    }

    public function cartridgeTicketForm()
    {
        $case_types = scan_issue::get_casetype();
        $user_profile_id = Auth::user()->id;
        $user_id = Auth::user()->id;
        return view('indore.cartridge.cartridge_ticket', compact('case_types', 'user_profile_id', 'user_id'));
    }

    public function cartridgeTicketStore(Request $request)
    {
        dd($request->all());
        $request->validate(
            [
                'remark'         => 'required',
                'upload'         => 'required',
                'send_to_scan'   => 'required',
            ]
        );
        $estb_code = Auth::user()->estb_code;
        $user_profile_id = Auth::user()->id;
        $scanIssue = new scan_issue();
        $scanIssue->remark       = $request->remark;
        $scanIssue->ent_dt = now();
        $scanIssue->entry_by =    $user_profile_id;
        $scanIssue->estb_code  = $estb_code;
        $scanIssue->problem_type = 'hardware';
        $scanIssue->upload_file = 'N';
        $scanIssue->save();

        return back()->with('success', 'Case issue submitted successfully.');
    }

    public function tonerRequests()
    {
        $total_toners = Toner::all()->count();
        return view('indore.cartridge.all-tickets', compact('total_toners'));
    }

    public function tonerRequestsAssign()
    {
        $total_toners = Toner::all()->count();
        return view('indore.cartridge.dashboard', compact('total_toners'));
    }
}
