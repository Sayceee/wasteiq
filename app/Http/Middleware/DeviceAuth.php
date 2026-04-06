<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DeviceAuth
{
    public function handle(Request $request, Closure $next)
    {
        $key = $request->header('X-Device-Key');
        if ($key !== config('app.device_secret')) {
            return response()->json(['error' => 'Unauthorized device'], 401);
        }
        return $next($request);
    }
}