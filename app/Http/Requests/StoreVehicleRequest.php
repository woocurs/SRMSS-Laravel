<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehicleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole(['admin', 'supervisor']) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $vehicle = $this->route('vehicle');

        return [
            'fleet_no' => ['required', 'string', 'max:40', Rule::unique('vehicles')->ignore($vehicle)],
            'registration_no' => ['required', 'string', 'max:40', Rule::unique('vehicles')->ignore($vehicle)],
            'make' => ['required', 'string', 'max:80'],
            'model' => ['required', 'string', 'max:80'],
            'year' => ['required', 'integer', 'between:1990,'.now()->addYear()->year],
            'capacity' => ['required', 'integer', 'min:1', 'max:120'],
            'mileage_km' => ['required', 'integer', 'min:0'],
            'fuel_type' => ['required', Rule::in(['diesel', 'petrol', 'electric', 'hybrid'])],
            'fuel_tank_capacity_liters' => ['nullable', 'numeric', 'min:0'],
            'availability_status' => ['required', Rule::in(['available', 'assigned', 'maintenance', 'inactive'])],
            'last_service_at' => ['nullable', 'date'],
            'next_service_due_at' => ['nullable', 'date', 'after_or_equal:last_service_at'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
