<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserLocation;

class DriverStatusController extends Controller
{
    public function toggleOnline(Request $request)
    {
        $driver = Auth::guard('user')->user();
        if (!$driver || $driver->user_type !== 'driver') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'is_online' => 'required|boolean',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
        ]);

        $driver->is_online = $request->boolean('is_online');
        $driver->save();

        if ($driver->is_online && $request->filled(['lat','lng'])) {
            UserLocation::create([
                'user_id' => $driver->id,
                'latitude' => $request->lat,
                'longitude' => $request->lng,
                'speed' => 0,
            ]);
        }

        return response()->json(['success' => true, 'is_online' => $driver->is_online]);
    }
}


