<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaintenanceRecordRequest extends FormRequest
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
        return [
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'type' => ['required', Rule::in(['preventive', 'repair', 'inspection'])],
            'title' => ['required', 'string', 'max:160'],
            'service_date' => ['required', 'date'],
            'next_due_date' => ['nullable', 'date', 'after_or_equal:service_date'],
            'odometer_km' => ['nullable', 'integer', 'min:0'],
            'cost' => ['required', 'numeric', 'min:0'],
            'vendor' => ['nullable', 'string', 'max:160'],
            'status' => ['required', Rule::in(['scheduled', 'completed', 'cancelled'])],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
