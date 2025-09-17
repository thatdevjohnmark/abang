<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use App\Models\UserLocation; // Added this import

class UserAuthController extends Controller
{
    /**
     * Show the user login form
     */
    public function showLoginForm()
    {
        return view('auth.user-login');
    }

    /**
     * Handle user login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // Check if user exists and is active
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Check if user is active
        if ($user->status !== 'active') {
            throw ValidationException::withMessages([
                'email' => ['Your account is not active. Please contact support.'],
            ]);
        }

        // Attempt to authenticate using the user guard
        if (Auth::guard('user')->attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect based on user type
            if ($user->user_type === 'driver') {
                return redirect()->route('user.driver.dashboard');
            } else {
                return redirect()->route('user.passenger.dashboard');
            }
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request)
    {
        Auth::guard('user')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('user.login');
    }

    /**
     * Show driver dashboard
     */
    public function driverDashboard()
    {
        $user = Auth::guard('user')->user();
        
        if ($user->user_type !== 'driver') {
            return redirect()->route('user.login');
        }

        // Get driver's active reservations
        $activeReservations = $user->driverReservations()
            ->where('status', 'accepted')
            ->with(['passenger', 'route'])
            ->get();

        // Get driver's vehicles
        $vehicles = $user->vehicles;

        // Get recent ride history
        $recentRides = $user->driverRideHistory()
            ->with(['reservation.passenger'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('user.driver.dashboard', compact('user', 'activeReservations', 'vehicles', 'recentRides'));
    }

    /**
     * Show passenger dashboard
     */
    public function passengerDashboard()
    {
        $user = Auth::guard('user')->user();
        
        if ($user->user_type !== 'passenger') {
            return redirect()->route('user.login');
        }

        // Get passenger's active reservations
        $activeReservations = $user->passengerReservations()
            ->whereIn('status', ['pending', 'accepted'])
            ->with(['driver', 'route'])
            ->get();

        // Get saved locations
        $savedLocations = $user->savedLocations;

        // Get recent ride history
        $recentRides = $user->passengerRideHistory()
            ->with(['reservation.driver'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get all active drivers with their locations and vehicles (like the working map)
        $drivers = User::where('user_type', 'driver')
            ->where('status', 'active')
            ->with(['location', 'vehicles'])
            ->get();

        return view('user.passenger.dashboard', compact('user', 'activeReservations', 'savedLocations', 'recentRides', 'drivers'));
    }

    /**
     * Show user profile
     */
    public function profile()
    {
        $user = Auth::guard('user')->user();
        return view('user.profile', compact('user'));
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('user')->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:2048',
        ]);

        // Update basic fields
        $user->fill($request->only(['name', 'phone', 'address', 'emergency_contact']));

        // Handle profile photo upload
        if ($request->hasFile('photo')) {
            // Delete old image if present
            if (!empty($user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $path = $request->file('photo')->store('profile_images', 'public');
            $user->profile_image = $path;
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        return view('user.change-password');
    }

    /**
     * Change user password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::guard('user')->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully!');
    }

    /**
     * Get nearby drivers for passenger
     */
    public function getNearbyDrivers(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'nullable|numeric|min:0.1|max:50', // km
        ]);

        $userLat = $request->latitude;
        $userLng = $request->longitude;
        $radius = $request->radius ?? 5; // Default 5km radius

        // Get active drivers with their vehicles
        $drivers = User::where('user_type', 'driver')
            ->where('status', 'active')
            ->with(['vehicles' => function($query) {
                $query->where('status', 'active');
            }])
            ->get()
            ->filter(function($driver) {
                return $driver->vehicles->isNotEmpty();
            });

        $nearbyDrivers = [];

        foreach ($drivers as $driver) {
            // Get driver's current location from UserLocation table
            $driverLocation = UserLocation::where('user_id', $driver->id)
                ->latest()
                ->first();

            if ($driverLocation) {
                $distance = $this->calculateDistance(
                    $userLat, $userLng,
                    $driverLocation->latitude, $driverLocation->longitude
                );

                // Only include drivers within the specified radius
                if ($distance <= $radius) {
                    $nearbyDrivers[] = [
                        'id' => $driver->id,
                        'name' => $driver->name,
                        'latitude' => $driverLocation->latitude,
                        'longitude' => $driverLocation->longitude,
                        'distance' => round($distance, 1),
                        'rating' => $driver->rating ?? 0,
                        'vehicle' => $driver->vehicles->first()->vehicle_model ?? 'Vehicle not specified',
                        'status' => 'available',
                        'last_updated' => $driverLocation->updated_at ? $driverLocation->updated_at->diffForHumans() : 'Never updated',
                    ];
                }
            }
        }

        // Sort by distance
        usort($nearbyDrivers, function($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        return response()->json([
            'success' => true,
            'drivers' => $nearbyDrivers,
            'count' => count($nearbyDrivers),
        ]);
    }

    /**
     * Fetch all online drivers with latest location and active vehicles
     */
    public function getOnlineDrivers()
    {
        $drivers = User::where('user_type', 'driver')
            ->where('status', 'active')
            ->where('is_online', true)
            ->with(['location', 'vehicles' => function ($q) {
                $q->where('status', 'active');
            }])
            ->get();

        return response()->json([
            'success' => true,
            'count' => $drivers->count(),
            'drivers' => $drivers,
        ]);
    }

    /**
     * Calculate distance between two points using Haversine formula
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371; // Earth's radius in kilometers
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $R * $c;
    }
}
