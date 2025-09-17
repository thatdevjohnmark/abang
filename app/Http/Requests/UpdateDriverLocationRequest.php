<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDriverLocationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isDriver();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0|max:200',
            'accuracy' => 'nullable|numeric|min:0|max:100',
            'heading' => 'nullable|numeric|between:0,360',
            'altitude' => 'nullable|numeric',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'latitude.required' => 'Latitude is required.',
            'latitude.between' => 'Latitude must be between -90 and 90 degrees.',
            'longitude.required' => 'Longitude is required.',
            'longitude.between' => 'Longitude must be between -180 and 180 degrees.',
            'speed.min' => 'Speed cannot be negative.',
            'speed.max' => 'Speed cannot exceed 200 km/h.',
            'accuracy.min' => 'Accuracy cannot be negative.',
            'accuracy.max' => 'Accuracy cannot exceed 100 meters.',
            'heading.between' => 'Heading must be between 0 and 360 degrees.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'latitude' => 'latitude',
            'longitude' => 'longitude',
            'speed' => 'speed',
            'accuracy' => 'accuracy',
            'heading' => 'heading',
            'altitude' => 'altitude',
        ];
    }
}
