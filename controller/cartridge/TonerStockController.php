<?php

namespace App\Http\Controllers\indore\cartridge;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\indore\cartridge\Toner;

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
            'receiving_date' => 'required|date',
            'entry_date' => 'required|date',
            'vendor_name' => 'required|string|max:255',
            'purchase_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
        ]);
        $validatedData['user_id'] = Auth::user()->id;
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
        $validatedData = $request->validate([
            'printer_model_no' => 'nullable|string|max:255',
            'toner_model_no' => 'nullable|string|max:255',
            'receiving_date' => 'nullable|date',
            'entry_date' => 'nullable|date',
            'vendor_name' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'quantity' => 'nullable|integer|min:1',
        ]);
        Toner::find($toner_id)->update($validatedData);

        return redirect()->route('toners')->with('success', 'Toner record added successfully!');
    }
    public function destroy($id)
    {
        $toner = Toner::findOrFail($id);
        $toner->delete();

        return redirect()->route('toners')->with('success', 'Record deleted successfully!');
    }
}
