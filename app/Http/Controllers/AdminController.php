<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ----------- Admin Management -----------

    // List all admins
    public function index()
    {
        return view('superadmin.overview', [
            'admins' => Admin::all()
        ]);
    }

    // Show a single admin
    public function show($id)
    {
        $admin = Admin::findOrFail($id);
        return view('superadmin.show', compact('admin'));
    }

    // Show create form
    public function create()
    {
        return view('superadmin.create');
    }

    // Store new admin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:superadmin,operator',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        Admin::create($validated);

        return redirect()->route('admins.index')->with('success', 'Admin created successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('superadmin.edit', compact('admin'));
    }

    // Update admin
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => "required|email|unique:admins,email,{$id},id",
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:superadmin,operator',
            'status' => 'required|in:active,inactive',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $admin->update($validated);

        return redirect()->route('admins.index')->with('success', 'Admin updated successfully.');
    }

    // Delete admin
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect()->route('admins.index')->with('success', 'Admin deleted successfully.');
    }

    // ----------- Super Admin Profile -----------

    // Show the super admin profile edit form
    public function editProfile()
    {
        $admin = auth('web')->user();
        return view('superadmin.update', compact('admin'));
    }

    // Handle the super admin profile update
    public function updateProfile(Request $request)
    {
        $admin = auth('web')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:admins,email,{$admin->id}",
            'password' => 'nullable|string|min:6',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $admin->profile_picture = $path;
        }

        $admin->save();

        return redirect()->back()->with('success', 'Profile updated!');
    }


    //report management
    public function getReports()
{
    return view('superadmin.reports.index');
}

    // ----------- Operator Management -----------

    // Show a specific operator
    public function showOperator($id)
    {
        $operator = Admin::where('role', 'operator')->findOrFail($id);
        return view('operators.show', compact('operator'));
    }


    
    public function getOperators(Request $request)
    {
        $query = Admin::where('role', 'operator');

        // Add search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Add status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $operators = $query->orderBy('updated_at', 'desc')
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);
        
        return view('operators.list', compact('operators'));
    }

    // Show create operator form
    public function createOperators()
    {
        return view('operators.create');
    }

    // Store new operator
    public function storeOperators(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
            'status' => 'required|in:active,inactive',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        $validated['role'] = 'operator';
        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        Admin::create($validated);

        return redirect()->route('operators.list')->with('success', 'Operator created successfully.');
    }

    public function editOperator($id)
    {
        $operator = Admin::findOrFail($id);
        return view('operators.edit', compact('operator'));
    }

    public function updateOperator(Request $request, $id)
    {
        $operator = Admin::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:admins,email,' . $id . ',id',
            'password' => 'nullable|string|min:6',
            'status' => 'required|in:active,inactive',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $operator->update($validated);

        return redirect()->route('operators.list')->with('success', 'Operator updated successfully.');
    }


    public function deleteOperator($id)
    {
        $operator = Admin::findOrFail($id);
        $operator->delete();

        return redirect()->route('operators.list')->with('success', 'Operator deleted successfully.');
    }

    // ----------- Operator Dashboard -----------

    /**
     * Show operator dashboard with assigned drivers
     */
    public function operatorDashboard(Request $request)
    {
        $operator = auth('web')->user();
        
        // Get drivers assigned to this operator
        $query = User::where('user_type', 'driver')
            ->where('operator_id', $operator->id)
            ->with(['location', 'vehicles', 'driverReservations', 'driverRideHistory']);

        // Add search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Add status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $drivers = $query->orderBy('updated_at', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);

        // Get dashboard statistics
        $totalDrivers = User::where('user_type', 'driver')
            ->where('operator_id', $operator->id)
            ->count();

        $activeDrivers = User::where('user_type', 'driver')
            ->where('operator_id', $operator->id)
            ->where('status', 'active')
            ->count();

        $inactiveDrivers = User::where('user_type', 'driver')
            ->where('operator_id', $operator->id)
            ->where('status', 'inactive')
            ->count();

        $onlineDrivers = User::where('user_type', 'driver')
            ->where('operator_id', $operator->id)
            ->whereHas('location')
            ->count();

        return view('operators.dashboard', compact(
            'drivers', 
            'totalDrivers', 
            'activeDrivers', 
            'inactiveDrivers', 
            'onlineDrivers',
            'operator'
        ));
    }

    /**
     * Dedicated page: Operator's My Drivers list
     */
    public function operatorDrivers(Request $request)
    {
        $operator = auth('web')->user();

        $query = User::where('user_type', 'driver')
            ->where('operator_id', $operator->id)
            ->with(['location', 'vehicles']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        $drivers = $query->orderBy('updated_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('operators.my-drivers', compact('drivers', 'operator'));
    }
}