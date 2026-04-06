<?php

namespace App\Http\Controllers;

use App\Models\Bin;
use Illuminate\Http\Request;

class BinController extends Controller
{
    public function index()
    {
        return response()->json(Bin::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id'        => 'required|unique:bins',
            'name'      => 'required|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'device_id' => 'required|unique:bins',
            'area'      => 'nullable|string',
        ]);

        $bin = Bin::create($data);
        return response()->json($bin, 201);
    }

    public function show($id)
    {
        $bin = Bin::with('readings', 'alerts')->findOrFail($id);
        return response()->json($bin);
    }

    public function update(Request $request, $id)
    {
        $bin = Bin::findOrFail($id);
        $data = $request->validate([
            'name'   => 'sometimes|string',
            'area'   => 'nullable|string',
            'latitude'  => 'sometimes|numeric',
            'longitude' => 'sometimes|numeric',
        ]);
        $bin->update($data);
        return response()->json($bin);
    }

    public function stats()
    {
        return response()->json([
            'full'     => Bin::where('status', 'full')->count(),
            'half'     => Bin::where('status', 'half')->count(),
            'empty'    => Bin::where('status', 'empty')->count(),
            'avg_fill' => round(Bin::avg('fill_percent')),
        ]);
    }
}