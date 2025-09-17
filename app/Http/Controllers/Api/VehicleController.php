<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DriverVehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VehicleController extends Controller
{
    /**
     * Get vehicles (for operators to manage their fleet)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Check if user is operator or superadmin
        if (!in_array($user->user_type, ['operator', 'superadmin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only operators can manage vehicles.'
            ], 403);
        }

        $query = DriverVehicle::with(['driver', 'operator']);

        // If user is operator (not superadmin), only show their vehicles
        if ($user->user_type === 'operator') {
            $query->where('operator_id', $user->id);
        }

        $vehicles = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Vehicles retrieved successfully',
            'data' => $vehicles
        ]);
    }

    /**
     * Get specific vehicle
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        
        $query = DriverVehicle::with(['driver', 'operator']);

        // If user is operator (not superadmin), only show their vehicles
        if ($user->user_type === 'operator') {
            $query->where('operator_id', $user->id);
        }

        $vehicle = $query->find($id);

        if (!$vehicle) {
            return response()->json([
                'success' => false,
                'message' => 'Vehicle not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Vehicle retrieved successfully',
            'data' => $vehicle
        ]);
    }

    /**
     * Create new vehicle
     */
    public function store(Request $request)
    {
        $user = $request->user();
        
        // Check if user is operator or superadmin
        if (!in_array($user->user_type, ['operator', 'superadmin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only operators can create vehicles.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'driver_id' => 'nullable|exists:users,id',
            'vehicle_type' => 'required|in:Modern Jeepney,Bus,Van',
            'plate_number' => 'required|string|max:255|unique:driver_vehicles,plate_number',
            'model' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'capacity' => 'required|integer|min:1|max:50',
            'features' => 'nullable|array',
            'registration_date' => 'nullable|date',
            'insurance_expiry' => 'nullable|date|after:today',
            'notes' => 'nullable|string|max:1000',
            'body_number' => 'nullable|string|max:191',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // If driver_id is provided, verify the driver exists and is assigned to this operator
        if ($request->driver_id) {
            $driver = User::where('id', $request->driver_id)
                ->where('user_type', 'driver')
                ->first();

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found or invalid'
                ], 400);
            }

            // If user is operator, verify the driver belongs to them
            if ($user->user_type === 'operator') {
                $driverProfile = $driver->driverProfile;
                if (!$driverProfile || $driverProfile->operator_id !== $user->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Driver is not assigned to your operator account'
                    ], 400);
                }
            }
        }

        $vehicleData = $request->all();
        $vehicleData['operator_id'] = $user->id;

        $vehicle = DriverVehicle::create($vehicleData);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle created successfully',
            'data' => $vehicle->load(['driver', 'operator'])
        ], 201);
    }

    /**
     * Update vehicle
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();
        
        $query = DriverVehicle::query();

        // If user is operator (not superadmin), only allow updating their vehicles
        if ($user->user_type === 'operator') {
            $query->where('operator_id', $user->id);
        }

        $vehicle = $query->find($id);

        if (!$vehicle) {
            return response()->json([
                'success' => false,
                'message' => 'Vehicle not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'driver_id' => 'nullable|exists:users,id',
            'vehicle_type' => 'sometimes|in:Modern Jeepney,Bus,Van',
            'plate_number' => 'sometimes|string|max:255|unique:driver_vehicles,plate_number,' . $id,
            'model' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'capacity' => 'sometimes|integer|min:1|max:50',
            'status' => 'sometimes|in:active,inactive,maintenance,available,in_use',
            'features' => 'nullable|array',
            'registration_date' => 'nullable|date',
            'insurance_expiry' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
            'body_number' => 'nullable|string|max:191',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // If driver_id is provided, verify the driver exists and is assigned to this operator
        if ($request->has('driver_id') && $request->driver_id) {
            $driver = User::where('id', $request->driver_id)
                ->where('user_type', 'driver')
                ->first();

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found or invalid'
                ], 400);
            }

            // If user is operator, verify the driver belongs to them
            if ($user->user_type === 'operator') {
                $driverProfile = $driver->driverProfile;
                if (!$driverProfile || $driverProfile->operator_id !== $user->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Driver is not assigned to your operator account'
                    ], 400);
                }
            }
        }

        $vehicle->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle updated successfully',
            'data' => $vehicle->load(['driver', 'operator'])
        ]);
    }

    /**
     * Delete vehicle
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        
        $query = DriverVehicle::query();

        // If user is operator (not superadmin), only allow deleting their vehicles
        if ($user->user_type === 'operator') {
            $query->where('operator_id', $user->id);
        }

        $vehicle = $query->find($id);

        if (!$vehicle) {
            return response()->json([
                'success' => false,
                'message' => 'Vehicle not found'
            ], 404);
        }

        // Check if vehicle has active reservations
        $activeReservations = $vehicle->reservations()
            ->whereIn('status', ['pending', 'accepted', 'in_progress'])
            ->count();

        if ($activeReservations > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete vehicle with active reservations'
            ], 400);
        }

        $vehicle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vehicle deleted successfully'
        ]);
    }

    /**
     * Get vehicles by status
     */
    public function getByStatus(Request $request, $status)
    {
        $user = $request->user();
        
        // Check if user is operator or superadmin
        if (!in_array($user->user_type, ['operator', 'superadmin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only operators can view vehicles.'
            ], 403);
        }

        $query = DriverVehicle::with(['driver', 'operator'])
            ->where('status', $status);

        // If user is operator (not superadmin), only show their vehicles
        if ($user->user_type === 'operator') {
            $query->where('operator_id', $user->id);
        }

        $vehicles = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => "Vehicles with status '{$status}' retrieved successfully",
            'data' => $vehicles
        ]);
    }

    /**
     * Get available vehicles (for assignment)
     */
    public function getAvailable(Request $request)
    {
        $user = $request->user();
        
        // Check if user is operator or superadmin
        if (!in_array($user->user_type, ['operator', 'superadmin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only operators can view vehicles.'
            ], 403);
        }

        $query = DriverVehicle::with(['driver', 'operator'])
            ->where('status', 'available');

        // If user is operator (not superadmin), only show their vehicles
        if ($user->user_type === 'operator') {
            $query->where('operator_id', $user->id);
        }

        $vehicles = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Available vehicles retrieved successfully',
            'data' => $vehicles
        ]);
    }
}
