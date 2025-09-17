<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\DriverVehicle;
use App\Models\User;
use Illuminate\Http\Request;

class VehiclesController extends Controller
{
    /**
     * List operator vehicles
     */
    public function index(Request $request)
    {
        $operatorId = auth('web')->id();

        $query = DriverVehicle::with('driver')
            ->where('operator_id', $operatorId);

        // Apply search if needed
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'LIKE', "%{$search}%")
                  ->orWhere('vehicle_type', 'LIKE', "%{$search}%")
                  ->orWhereHas('driver', fn($dq) =>
                      $dq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('email', 'LIKE', "%{$search}%")
                  );
            });
        }

        $vehicles = $query->latest('updated_at')
                          ->latest('created_at')
                          ->paginate(10);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tbody'      => view('management.vehicles.partials.table', compact('vehicles'))->render(),
                'pagination' => view('management.vehicles.partials.pagination', compact('vehicles'))->render(),
                'count'      => view('management.vehicles.partials.count', compact('vehicles'))->render(),
            ]);
        }

        return view('management.vehicles.index', compact('vehicles'));
    }

    /**
     * Show vehicle creation form
     */
    public function create()
    {
        return view('management.vehicles.create', [
            'operator' => auth('web')->user(),
        ]);
    }

    /**
     * Store new vehicle
     */
    public function store(Request $request)
    {
        $operatorId = auth('web')->id();

        $validated = $request->validate([
            'plate_number'      => 'required|string|max:20|unique:driver_vehicles,plate_number',
            'vehicle_type'      => 'required|string|in:Modern Jeepney',
            'vehicle_model'     => 'nullable|string|max:255',
            'vehicle_color'     => 'nullable|string|max:100',
            'capacity'          => 'required|integer|min:1|max:50',
            'status'            => 'nullable|string|in:active,inactive,maintenance,available,in_use',
            'registration_date' => 'nullable|date',
            'insurance_expiry'  => 'nullable|date|after:today',
            'notes'             => 'nullable|string|max:1000',
        ]);

        DriverVehicle::create([
            'operator_id'      => $operatorId,
            'driver_id'        => null,
            'plate_number'     => strtoupper($validated['plate_number']),
            'vehicle_type'     => $validated['vehicle_type'],
            'model'            => $validated['vehicle_model'] ?? null,
            'color'            => $validated['vehicle_color'] ?? null,
            'capacity'         => $validated['capacity'],
            'status'           => $validated['status'] ?? 'active',
            'registration_date'=> $validated['registration_date'] ?? null,
            'insurance_expiry' => $validated['insurance_expiry'] ?? null,
            'notes'            => $validated['notes'] ?? null,
        ]);

        // Handle AJAX requests (modal submissions)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Vehicle added successfully.',
                'redirect' => route('operator.vehicles')
            ]);
        }

        return redirect()->route('operator.vehicles')
                         ->with('success', 'Vehicle added successfully.');
    }

    /**
     * Show vehicle details
     */
    public function show($id)
    {
        $vehicle = $this->findOperatorVehicle($id);
        return view('management.vehicles.show', compact('vehicle'));
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $operatorId = auth('web')->id();

        $vehicle = $this->findOperatorVehicle($id);

        $drivers = User::where('user_type', 'driver')
            ->whereHas('driverProfile', fn($q) => $q->where('operator_id', $operatorId))
            ->get(['id', 'name']);

        return view('management.vehicles.edit', compact('vehicle', 'drivers'));
    }

    /**
     * Update vehicle
     */
    public function update(Request $request, $id)
    {
        $vehicle = $this->findOperatorVehicle($id);

        $validated = $request->validate([
            'driver_id'         => 'nullable|exists:users,id',
            'plate_number'      => 'required|string|max:20|unique:driver_vehicles,plate_number,' . $id,
            'vehicle_type'      => 'required|string|in:Modern Jeepney',
            'vehicle_model'     => 'nullable|string|max:255',
            'vehicle_color'     => 'nullable|string|max:100',
            'capacity'          => 'required|integer|min:1|max:50',
            'status'            => 'nullable|string|in:active,inactive,maintenance,available,in_use',
            'registration_date' => 'nullable|date',
            'insurance_expiry'  => 'nullable|date|after:today',
            'notes'             => 'nullable|string|max:1000',
        ]);

        $vehicle->update([
            'driver_id'        => $validated['driver_id'] ?? null,
            'plate_number'     => strtoupper($validated['plate_number']),
            'vehicle_type'     => $validated['vehicle_type'],
            'model'            => $validated['vehicle_model'] ?? null,
            'color'            => $validated['vehicle_color'] ?? null,
            'capacity'         => $validated['capacity'],
            'status'           => $validated['status'] ?? 'active',
            'registration_date'=> $validated['registration_date'] ?? null,
            'insurance_expiry' => $validated['insurance_expiry'] ?? null,
            'notes'            => $validated['notes'] ?? null,
        ]);

        // Handle AJAX requests (modal submissions)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Vehicle updated successfully.',
                'redirect' => route('operator.vehicles')
            ]);
        }

        return redirect()->route('operator.vehicles')
                         ->with('success', 'Vehicle updated successfully.');
    }

    /**
     * Delete vehicle
     */
    public function destroy($id)
    {
        $this->findOperatorVehicle($id)->delete();

        return redirect()->route('operator.vehicles')->with('dialog', [
            'type'          => 'danger',
            'title'         => 'Vehicle Deleted',
            'message'       => 'Vehicle has been permanently removed from your fleet.',
            'autoClose'     => true,
            'autoCloseDelay'=> 4000,
        ]);
    }

    /**
     * Helper: find vehicle for logged-in operator
     */
    private function findOperatorVehicle($id)
    {
        return DriverVehicle::with('driver')
            ->where('operator_id', auth('web')->id())
            ->findOrFail($id);
    }
}
