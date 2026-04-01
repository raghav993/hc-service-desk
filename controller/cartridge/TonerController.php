<?php

namespace App\Http\Controllers\indore\cartridge;

use App\Http\Controllers\Controller;
use App\Models\indore\call_log_mgm\scan_issue_chat;
use App\Models\indore\cartridge\Toner;
use App\Models\indore\cartridge\TonerTransaction;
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

        $eng_users = DB::table('users')->where('estb_code', 2)->where('user_type', 4)->get();

        $tickets = TonnerRequest::all();

        $userIds = $tickets->pluck('requested_by')
            ->merge($tickets->pluck('closed_by'))
            ->unique()
            ->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('name', 'id');

        foreach ($tickets as $ticket) {
            $ticket->requested_by = $users[$ticket->requested_by] ?? null;
            $ticket->closed_by = $users[$ticket->closed_by] ?? null;
        }

        return view('indore.cartridge.all-tickets', compact('tickets', 'eng_users'));
    }
    public function tonerClosedRequests()
    {
        $tickets = TonnerRequest::where('status', 'closed')->get();
        foreach ($tickets as $key => $ticket) {
            $user = DB::table('users')->where('id', $ticket->requested_by)->first();
            $ticket->requested_by = $user->name;
        }
        foreach ($tickets as $key => $ticket) {
            $user = DB::table('users')->where('id', $ticket->closed_by)->first();
            $ticket->closed_by = $user->name;
        }


        return view('indore.cartridge.closed-tickets', compact('tickets',));
    }

    // public function tonerRequestsAssign(Request $request)
    // {
    //     $toner_request = TonnerRequest::find($request->request_id);
    //     if ($toner_request) {
    //         $toner = Toner::where('toner_model_no', $toner_request->toner_model_no)->first();
    //         if ($toner->quantity <= 0) {
    //             return response()->json(['low_quantity' => true]);
    //         } else {
    //             $toner_request->closed_by = $request->user_id;
    //             $toner_request->save();
    //             $toner->quantity -= 1;
    //             $toner->save();
    //             TonerTransaction::create([
    //                 'toner_id' => $toner_id,
    //                 'type' => 'in',
    //                 'quantity' => $request->quantity,
    //                 'purchase_date' => $request->purchase_date,
    //                 'receiving_date' => $request->receiving_date,
    //             ]);
    //             return response()->json(['success' => true]);
    //         }
    //     }
    // }
    public function tonerRequestsAssign(Request $request)
    {
        $request->validate([
            'request_id' => 'required',
            'user_id'    => 'required|exists:users,id',
        ]);

        $toner_request = TonnerRequest::find($request->request_id);

        if (!$toner_request) {
            return response()->json(['error' => 'Request not found'], 404);
        }

        $toner = Toner::where('toner_model_no', $toner_request->toner_model_no)->first();

        if (!$toner) {
            return response()->json(['error' => 'Toner not found'], 404);
        }

        if ($toner->quantity <= 0) {
            return response()->json(['low_quantity' => true]);
        }
        DB::beginTransaction();

        try {
            $toner_request->closed_by = $request->user_id;
            $toner_request->save();

            $toner->quantity -= 1;
            $toner->save();

            TonerTransaction::create([
                'toner_id'       => $toner->id,
                'type'           => 'out',
                'quantity'       => 1,
            ]);

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    // user dashboard for viewing assigned call and closing the calls
    public function engDhashboard()
    {
        $user_id = Auth::user()->id;
        $assignedTickets = TonnerRequest::where('closed_by', $user_id)->where('status', 'pending')->get();
        $userIds = $assignedTickets->pluck('requested_by')
            ->unique()
            ->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('name', 'id');

        foreach ($assignedTickets as $ticket) {
            $ticket->requested_by = $users[$ticket->requested_by] ?? null;
        }

        $closedTickets = TonnerRequest::where('closed_by', $user_id)->where('status', 'closed')->get();
        $userIds = $closedTickets->pluck('requested_by')
            ->unique()
            ->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('name', 'id');

        foreach ($closedTickets as $ticket) {
            $ticket->requested_by = $users[$ticket->requested_by] ?? null;
        }
        return view('indore.cartridge.eng_dashboard', compact('assignedTickets', 'closedTickets'));
    }
    public function userDhashboard()
    {
        $user_id = Auth::user()->id;
        $totalTickets = TonnerRequest::where('requested_by', $user_id)
            ->get();

        $openTickets = TonnerRequest::where('requested_by', $user_id)
            ->where('status', 'pending')
            ->get();

        $closedTickets = TonnerRequest::where('requested_by', $user_id)
            ->where('status', 'closed')
            ->get();

        return view('indore.cartridge.user_dashboard', compact('openTickets', 'closedTickets', 'totalTickets'));
    }

    public function tonerRequestClose(Request $request)
    {
        try {
            $toner = Toner::where('toner_model_no', $request->toner_model_no)->first();

            if (!$toner) {
                return response()->json(['success' => false, 'message' => 'Toner not found']);
            } else {
                TonnerRequest::findOrFail($request->request_id)->update([
                    'status' => "closed",
                    'closed_by' => Auth::user()->id,
                    'close_date' => now(),
                    'closing_remark' => $request->close_remark
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
