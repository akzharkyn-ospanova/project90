<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    public function index()
    {
        return response()->json([
            'laptops' => Laptop::orderBy('id', 'desc')->get()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'system_id' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'serial_number' => 'required|string|max:255',
        ]);

        Laptop::create($data);

        return response()->json([
            'message' => 'Laptop created successfully',
            'laptops' => Laptop::orderBy('id', 'desc')->get()
        ]);
    }

    public function update(Request $request, Laptop $laptop)
    {
        $laptop->update($request->only(['system_id', 'address', 'serial_number']));

        return response()->json([
            'message' => 'Laptop updated successfully',
            'laptops' => Laptop::orderBy('id', 'desc')->get()
        ]);
    }

    public function toggle(Laptop $laptop)
    {
        $laptop->status = !$laptop->status;
        $laptop->save();

        return response()->json([
            'message' => 'Laptop status updated',
            'laptops' => Laptop::orderBy('id', 'desc')->get()
        ]);
    }
}
