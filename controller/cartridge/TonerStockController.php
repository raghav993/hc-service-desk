<?php

namespace App\Http\Controllers\indore\cartridge;

use App\Http\Controllers\Controller;
use App\Models\indore\cartridge\Toner;
use App\Models\indore\cartridge\TonerTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TonerStockController extends Controller
{
    public function allToners()
    {
        $toners = Toner::all();
        return view('indore.cartridge.all-toners', compact('toners'));
    }

    public function addToner()
    {
        return view('indore.cartridge.add-toner');
    }

    public function storeToner(Request $request)
    {
        $validatedData = $request->validate([
            'printer_model_no' => 'required|string|max:255',
            'toner_model_no' => 'required|string|max:255',
            'vendor_name' => 'required|string|max:255',
        ]);
        $validatedData['entry_date'] = now();
        Toner::create($validatedData);
        return redirect()->route('toners')->with('success', 'Toner record added successfully!');
    }
    public function editToner($toner_id)
    {
        $toner = Toner::find($toner_id);
        return view('indore.cartridge.edit-toner', compact('toner'));
    }

    public function updateToner(Request $request, $toner_id)
    {
        // dd($request->all());
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'receiving_date' => 'required|date',
        ]);

        TonerTransaction::create([
            'toner_id' => $toner_id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'purchase_date' => $request->purchase_date,
            'receiving_date' => $request->receiving_date,
        ]);
        Toner::find($toner_id)->update(['quantity' => DB::raw("quantity + {$request->quantity}")]);

        return back()->with('success', 'Stock added successfully');
    }
    public function destroy($id)
    {
        $toner = Toner::findOrFail($id);
        $toner->delete();

        return redirect()->route('toners')->with('success', 'Record deleted successfully!');
    }

    public function allStock()
    {
        $toners = Toner::all();
        return view('indore.cartridge.all-stock', compact('toners'));
    }

    public function allTransactions()
    {
        $transactions = TonerTransaction::with('toner')   
            ->orderBy('created_at', 'desc')               
            ->get();

        return view('indore.cartridge.transactions', compact('transactions'));   
    }
}
