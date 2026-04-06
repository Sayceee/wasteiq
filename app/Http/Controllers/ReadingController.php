<?php

namespace App\Http\Controllers;

use App\Models\Bin;
use App\Models\Reading;
use App\Models\Alert;
use Illuminate\Http\Request;

class ReadingController extends Controller
{
    // POST /api/readings
    public function store(Request $request)
    {
        $data = $request->validate([
            'bin_id'       => 'required|exists:bins,id',
            'fill_percent' => 'required|integer|min:0|max:100',
            'battery'      => 'nullable|integer|min:0|max:100',
        ]);

        $status = Bin::computeStatus($data['fill_percent']);

        // Save reading
        $reading = Reading::create([
            'bin_id'       => $data['bin_id'],
            'fill_percent' => $data['fill_percent'],
            'battery'      => $data['battery'] ?? null,
            'status'       => $status,
        ]);

        // Update bin
        $bin = Bin::find($data['bin_id']);
        $bin->update([
            'fill_percent' => $data['fill_percent'],
            'status'       => $status,
            'battery'      => $data['battery'] ?? $bin->battery,
            'last_updated' => now(),
            'is_online'    => true,
        ]);

        // Create alert if bin just became full and no unresolved alert exists
        if ($data['fill_percent'] >= 80) {
            $existing = Alert::where('bin_id', $bin->id)
                ->where('type', 'bin_full')
                ->where('resolved', false)
                ->first();

            if (!$existing) {
                Alert::create([
                    'bin_id'  => $bin->id,
                    'type'    => 'bin_full',
                    'message' => "{$bin->name} is {$data['fill_percent']}% full",
                ]);
            }
        }

        // Broadcast event for real‑time update (we'll set this up later)
        // event(new BinUpdatedEvent($bin));

        return response()->json([
            'reading_id' => $reading->id,
            'status'     => $status,
            'message'    => 'Reading saved',
        ], 201);
    }

    // GET /api/bins/{id}/readings?days=7
    public function history($id, Request $request)
    {
        $days = $request->query('days', 7);
        $readings = Reading::where('bin_id', $id)
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at')
            ->get(['fill_percent', 'status', 'created_at']);

        return response()->json($readings);
    }
}