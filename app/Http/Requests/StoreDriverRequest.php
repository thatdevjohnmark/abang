<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDriverRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (
            auth()->user()->isSuperadmin() || 
            auth()->user()->isOperator()
        );
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'status' => 'required|in:active,inactive,banned',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'emergency_contact' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'operator_id' => 'nullable|exists:users,id',
            
            // Vehicle information
            'vehicle_type' => 'required|string|in:Modern Jeepney',
            'plate_number' => 'required|string|max:20|unique:driver_vehicles,plate_number',
            'vehicle_model' => 'nullable|string|max:255',
            'vehicle_color' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1|max:50',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Driver name is required.',
            'email.required' => 'Email address is required.',
            'email.unique' => 'This email address is already registered.',
            'phone.required' => 'Phone number is required.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'vehicle_type.required' => 'Vehicle type is required.',
            'vehicle_type.in' => 'Only Modern Jeepney vehicles are allowed.',
            'plate_number.required' => 'License plate number is required.',
            'plate_number.unique' => 'This license plate number is already registered.',
            'capacity.required' => 'Vehicle capacity is required.',
            'capacity.min' => 'Vehicle capacity must be at least 1.',
            'capacity.max' => 'Vehicle capacity cannot exceed 50.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'driver name',
            'email' => 'email address',
            'phone' => 'phone number',
            'password' => 'password',
            'profile_image' => 'profile picture',
            'emergency_contact' => 'emergency contact',
            'address' => 'address',
            'operator_id' => 'operator',
            'vehicle_type' => 'vehicle type',
            'plate_number' => 'license plate number',
            'vehicle_model' => 'vehicle model',
            'vehicle_color' => 'vehicle color',
            'capacity' => 'vehicle capacity',
        ];
    }
}
