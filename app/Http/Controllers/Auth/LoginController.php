<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::guard('web')->login($user);

            // Prepare success message based on user type
            $userTypeName = match($user->user_type) {
                'superadmin' => 'Super Administrator',
                'operator' => 'Transport Operator',
                'admin' => 'System Administrator',
                default => 'User'
            };

            if ($user->user_type === 'superadmin') {
                return redirect()->route('superadmin.dashboard')
                    ->with('dialog', [
                        'type' => 'success',
                        'title' => 'Welcome Back!',
                        'message' => "Hello {$user->name}! You have successfully logged in as {$userTypeName}.",
                        'autoClose' => true,
                        'autoCloseDelay' => 3000
                    ]);
            } elseif ($user->user_type === 'operator') {
                return redirect()->route('operator.dashboard')
                    ->with('dialog', [
                        'type' => 'success',
                        'title' => 'Welcome Back!',
                        'message' => "Hello {$user->name}! You have successfully logged in as {$userTypeName}.",
                        'autoClose' => true,
                        'autoCloseDelay' => 3000
                    ]);
            } else {
                Auth::guard('web')->logout();
                return back()->with('dialog', [
                    'type' => 'danger',
                    'title' => 'Access Denied',
                    'message' => 'You do not have permission to access this system. Please contact your administrator.',
                    'autoClose' => true,
                    'autoCloseDelay' => 4000
                ]);
            }
        }

        return back()->with('dialog', [
            'type' => 'danger',
            'title' => 'Login Failed',
            'message' => 'Invalid email or password. Please check your credentials and try again.',
            'autoClose' => true,
            'autoCloseDelay' => 4000
        ]);
    }
}
