<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Route as AppRoute;

class ReservationController extends Controller
{
    /**
     * Show create reservation form.
     */
    public function create(Request $request)
    {
        $user = Auth::guard('user')->user();

        // Optional preselected driver via query ?driver_id=
        $driver = null;
        if ($request->filled('driver_id')) {
            $driver = User::where('id', $request->integer('driver_id'))
                ->where('user_type', 'driver')
                ->first();
        }

        $routes = AppRoute::orderBy('name')->get();

        return view('user.passenger.reservations.create', compact('user', 'driver', 'routes'));
    }

    /**
     * Store reservation.
     */
    public function store(Request $request)
    {
        $user = Auth::guard('user')->user();

        $data = $request->validate([
            'driver_id' => 'nullable|exists:users,id',
            'route_id' => 'required|exists:routes,id',
            'pickup_latitude' => 'required|numeric|between:-90,90',
            'pickup_longitude' => 'required|numeric|between:-180,180',
            'dropoff_latitude' => 'required|numeric|between:-90,90',
            'dropoff_longitude' => 'required|numeric|between:-180,180',
            'passengers_on_board' => 'nullable|integer|min:1|max:12',
            'note' => 'nullable|string|max:255',
        ]);

        $reservation = new Reservation();
        $reservation->passenger_id = $user->id;
        $reservation->driver_id = $data['driver_id'] ?? null;
        $reservation->route_id = $data['route_id'];
        $reservation->pickup_latitude = $data['pickup_latitude'];
        $reservation->pickup_longitude = $data['pickup_longitude'];
        $reservation->dropoff_latitude = $data['dropoff_latitude'];
        $reservation->dropoff_longitude = $data['dropoff_longitude'];
        $reservation->status = 'pending';
        $reservation->passengers_on_board = $data['passengers_on_board'] ?? 1;
        $reservation->save();

        return redirect()->route('user.passenger.dashboard')
            ->with('success', 'Reservation created successfully.');
    }
}


