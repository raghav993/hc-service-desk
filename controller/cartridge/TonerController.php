<?php

namespace App\Http\Controllers\indore\cartridge;

use App\Http\Controllers\Controller;
use App\Models\indore\call_log_mgm\scan_issue_chat;
use App\Models\indore\cartridge\Toner;
use App\Models\indore\cartridge\TonnerRequest;
use App\Models\indorereport\scanissue\scan_issue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TonerController extends Controller
{
    public function tonerDashboard()
    {
        $total_toners = Toner::all()->count();
        $total_tickets = TonnerRequest::all()->count();
        $total_closed_tickets = TonnerRequest::where('status', 'closed')->count();
        return view('indore.cartridge.dashboard', compact('total_toners', 'total_tickets', 'total_closed_tickets'));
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
        // dd($request->all());
        $request->validate(
            [
                'printer_model_no'  => 'required',
                'toner_model_no'   => 'required',
                'problem_found'   => 'required',
                'remark'   => 'required',
            ]
        );

        $ticket = new TonnerRequest();
        $ticket->printer_model_no  = $request->printer_model_no;
        $ticket->toner_model_no  = $request->toner_model_no;
        $ticket->problem_found  = $request->problem_found;
        $ticket->remark  = $request->remark;
        $ticket->request_date = now();
        $ticket->requested_by = Auth::user()->id;
        $ticket->status = "pending";
        $ticket->save();

        return back()->with('success', 'Case issue submitted successfully.');
    }

    public function tonerRequests()
    {
        $tickets = TonnerRequest::all();
        foreach ($tickets as $key => $ticket) {
            $user = DB::table('users')->where('id', $ticket->requested_by)->first();
            $ticket->requested_by = $user->name;
        }


        return view('indore.cartridge.all-tickets', compact('tickets',));
    }
    public function tonerClosedRequests()
    {
        $tickets = TonnerRequest::where('status', 'closed')->get();
        foreach ($tickets as $key => $ticket) {
            $user = DB::table('users')->where('id', $ticket->requested_by)->first();
            $ticket->requested_by = $user->name;
        }


        return view('indore.cartridge.closed-tickets', compact('tickets',));
    }

    public function tonerRequestsAssign(Request $request)
    {
        TonnerRequest::find($request->request_id)->update(['closed_by' => $request->user_id]);
        return back()->with('success', 'Call assigned successfully.');
    }
    public function tonerRequestClose(Request $request)
    {
        TonnerRequest::find($request->request_id)->update(['status' => "closed"]);
        return back()->with('success', 'Call assigned successfully.');
    }
}
