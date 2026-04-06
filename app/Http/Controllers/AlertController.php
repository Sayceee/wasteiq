<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::where('resolved', false)
            ->with('bin')
            ->latest()
            ->get();
        return response()->json($alerts);
    }

    public function resolve($id, Request $request)
    {
        $alert = Alert::findOrFail($id);
        $alert->update([
            'resolved'    => true,
            'resolved_by' => $request->user()->email,
        ]);
        return response()->json(['message' => 'Alert resolved']);
    }
}