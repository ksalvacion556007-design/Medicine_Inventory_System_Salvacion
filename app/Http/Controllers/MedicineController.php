<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\medicine;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::latest()->get();

        return view('medicines', compact('medicines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'medicine_name' => 'required',
            'generic_name' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer',
            'expiration_date' => 'required|date',
            'price' => 'required|numeric',
            'status' => 'required'
        ]);

        Medicine::create($request->all());

        return redirect()->back()->with('success', 'Medicine added successfully.');
    }

    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'medicine_name' => 'required',
            'generic_name' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer',
            'expiration_date' => 'required|date',
            'price' => 'required|numeric',
            'status' => 'required'
        ]);

        $medicine->update($request->all());

        return redirect()->back()->with('success', 'Medicine updated successfully.');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->back()->with('success', 'Medicine deleted successfully.');
    }
}
