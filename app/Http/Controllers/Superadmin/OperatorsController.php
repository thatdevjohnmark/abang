<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Services\QueryOptimizationService;

class OperatorsController extends Controller
{
    protected QueryOptimizationService $queryOptimizer;

    public function __construct(QueryOptimizationService $queryOptimizer)
    {
        $this->queryOptimizer = $queryOptimizer;
    }

    /**
     * List operators with optimized queries and caching
     */
    public function index(Request $request)
    {
        // Create cache key based on request parameters
        $cacheKey = 'operators_list_' . md5(serialize($request->only(['search', 'status', 'page'])));
        
        $operators = Cache::remember($cacheKey, 300, function() use ($request) {
            // Use optimized query with selective column loading
            $query = User::where('user_type', 'operator')
                ->select(['id', 'name', 'email', 'phone', 'status', 'created_at', 'updated_at', 'profile_image'])
                ->with([
                    // Load related data efficiently
                    'ownedVehicles:id,operator_id,plate_number,vehicle_type,status',
                    'drivers:id,user_type,status' // Count of drivers
                ]);

            // Apply search filter
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('phone', 'LIKE', "%{$search}%");
                });
            }

            // Apply status filter
            if ($request->filled('status')) {
                $query->where('status', $request->get('status'));
            }

            // Optimized ordering and pagination
            return $query->orderBy('updated_at', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        });

        // Add additional statistics for each operator
        $operators->getCollection()->transform(function ($operator) {
            // Add driver count and vehicle count
            $operator->driver_count = $operator->drivers->count();
            $operator->vehicle_count = $operator->ownedVehicles->count();
            $operator->active_vehicles = $operator->ownedVehicles->where('status', 'active')->count();
            
            return $operator;
        });

        // Debug information (remove in production)
        if (config('app.debug')) {
            \Log::info('Operators Query Debug', [
                'total_operators' => $operators->total(),
                'current_page' => $operators->currentPage(),
                'per_page' => $operators->perPage(),
                'request_params' => $request->all()
            ]);
        }

        // Handle AJAX requests with JSON response
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'operators' => $operators->items(),
                    'pagination' => [
                        'current_page' => $operators->currentPage(),
                        'last_page' => $operators->lastPage(),
                        'per_page' => $operators->perPage(),
                        'total' => $operators->total(),
                        'from' => $operators->firstItem(),
                        'to' => $operators->lastItem(),
                        'has_more_pages' => $operators->hasMorePages(),
                        'links' => $operators->links()->render()
                    ],
                    'filters' => [
                        'search' => $request->get('search'),
                        'status' => $request->get('status')
                    ]
                ]
            ]);
        }
        
        return view('management.users.operators.index', compact('operators'));
    }

    /**
     * Debug method to check operators in database
     */
    public function debugOperators()
    {
        $totalOperators = User::where('user_type', 'operator')->count();
        $activeOperators = User::where('user_type', 'operator')->where('status', 'active')->count();
        $inactiveOperators = User::where('user_type', 'operator')->where('status', 'inactive')->count();
        
        $operators = User::where('user_type', 'operator')
            ->select(['id', 'name', 'email', 'status', 'created_at'])
            ->get();

        return response()->json([
            'total_operators' => $totalOperators,
            'active_operators' => $activeOperators,
            'inactive_operators' => $inactiveOperators,
            'operators' => $operators,
            'debug_info' => [
                'database_connection' => DB::connection()->getDatabaseName(),
                'table_exists' => \Schema::hasTable('users'),
                'user_types_in_db' => User::select('user_type')->distinct()->pluck('user_type')
            ]
        ]);
    }

    /** Show create form */
    public function create()
    {
        return view('management.users.operators.create');
    }

    /** Show operator details */
    public function show($id)
    {
        $operator = User::where('id', $id)
            ->where('user_type', 'operator')
            ->with([
                'drivers.driverProfile',
                'ownedVehicles.driver'
            ])
            ->firstOrFail();

        // Split emergency_contact into name and phone for display
        $contactName = '';
        $contactPhone = '';
        if (!empty($operator->emergency_contact)) {
            [$contactName, $contactPhone] = array_pad(explode(' - ', $operator->emergency_contact, 2), 2, '');
        }
        
        return view('management.users.operators.show', compact('operator', 'contactName', 'contactPhone'));
    }

    /** Store a new operator */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'status' => 'required|in:active,inactive,suspended',
            'address' => 'required|string|max:500',
            'contact_person_name' => 'required|string|max:255',
            'contact_person_phone' => 'required|string|max:20',
        ]);

        $operatorRoleId = Role::where('name', 'operator')->value('id');

        // Generate a default password (you might want to send this via email)
        $defaultPassword = 'operator123'; // You can make this more secure

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($defaultPassword),
            'status' => $validated['status'],
            'address' => $validated['address'],
            'emergency_contact' => $validated['contact_person_name'] . ' - ' . $validated['contact_person_phone'],
            'user_type' => 'operator',
            'role_id' => $operatorRoleId,
            'admin_role' => 'operator',
        ];

        User::create($data);

        return redirect()->route('management.users.operators.index')->with('success', 'Operator created successfully. Default password: ' . $defaultPassword);
    }

    /** Show edit form */
    public function edit($id)
    {
        $operator = User::findOrFail($id);
        // Split stored emergency_contact into name and phone (format: "Name - Phone")
        $contactName = '';
        $contactPhone = '';
        if (!empty($operator->emergency_contact)) {
            $parts = explode(' - ', $operator->emergency_contact, 2);
            $contactName = $parts[0] ?? '';
            $contactPhone = $parts[1] ?? '';
        }
        return view('management.users.operators.edit', compact('operator', 'contactName', 'contactPhone'));
    }

    /** Update operator */
    public function update(Request $request, $id)
    {
        $operator = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'status' => 'required|in:active,inactive,suspended',
            'profile_picture' => 'nullable|image|max:2048',
            'address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:50',
            'contact_person_name' => 'nullable|string|max:255',
            'contact_person_phone' => 'nullable|string|max:20',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'status' => $validated['status'],
            'address' => $validated['address'] ?? null,
            'user_type' => 'operator',
        ];

        // Prefer the split contact fields when provided
        $contactName = $validated['contact_person_name'] ?? null;
        $contactPhone = $validated['contact_person_phone'] ?? null;
        if ($contactName !== null || $contactPhone !== null) {
            $namePart = $contactName ?? '';
            $phonePart = $contactPhone ?? '';
            $data['emergency_contact'] = trim($namePart . ' - ' . $phonePart, ' -');
        } elseif (array_key_exists('emergency_contact', $validated)) {
            $data['emergency_contact'] = $validated['emergency_contact'];
        }

        // Only update password if provided
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_images', 'public');
            $data['profile_image'] = $path;
        }

        // Update the operator
        $operator->update($data);

        // Clear cache after update
        Cache::forget('operators_list_*');

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Operator updated successfully.'
            ]);
        }

        return redirect()->route('management.users.operators.index')->with('success', 'Operator updated successfully.');
    }

    /** Delete operator */
    public function destroy($id)
    {
        \Log::info('Delete operator request received', ['operator_id' => $id]);
        
        $operator = User::where('id', $id)
            ->where('user_type', 'operator')
            ->with(['drivers', 'ownedVehicles'])
            ->firstOrFail();
            
        \Log::info('Operator found for deletion', [
            'operator_id' => $operator->id,
            'operator_name' => $operator->name,
            'drivers_count' => $operator->drivers->count(),
            'vehicles_count' => $operator->ownedVehicles->count()
        ]);

        // Check if operator has assigned drivers
        if ($operator->drivers->count() > 0) {
            $message = 'Cannot delete operator. Please reassign or remove all assigned drivers first.';
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return redirect()->route('management.users.operators.index')->with('error', $message);
        }

        // Check if operator has owned vehicles
        if ($operator->ownedVehicles->count() > 0) {
            $message = 'Cannot delete operator. Please reassign or remove all owned vehicles first.';
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return redirect()->route('management.users.operators.index')->with('error', $message);
        }

        $operator->delete();
        
        $message = 'Operator deleted successfully.';
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }
        
        return redirect()->route('management.users.operators.index')->with('success', $message);
    }

}
